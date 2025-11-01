<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Appraisal;

class NotificationService
{
    public static function sendAppraisalReminder(Appraisal $appraisal)
    {
        switch ($appraisal->status) {
            case 'draft':
                return static::sendEmployeeReminder($appraisal);
            case 'submitted':
                return static::sendManagerReminder($appraisal);
            case 'ceo_review':
                return static::sendCEOReminder($appraisal);
            case 'hr_review':
                return static::sendHRReminder($appraisal);
            default:
                return false;
        }
    }

    public static function sendEmployeeReminder(Appraisal $appraisal)
    {
        return Notification::sendReminder(
            $appraisal->user_id,
            'Complete Your Performance Appraisal',
            'Your performance appraisal is still pending. Please complete and submit it to stay on track with the review process.',
            route('appraisals.show', $appraisal->id)
        );
    }

    public static function sendManagerReminder(Appraisal $appraisal)
    {
        if (!$appraisal->manager_id) return false;
        
        return Notification::sendReminder(
            $appraisal->manager_id,
            'Team Member Review Required',
            "Please review {$appraisal->user->name}'s performance appraisal. They are waiting for your evaluation to proceed.",
            route('appraisals.show', $appraisal->id)
        );
    }

    public static function sendCEOReminder(Appraisal $appraisal)
    {
        $ceoUsers = User::where('role', 'ceo')->get();
        $count = 0;
        
        foreach ($ceoUsers as $ceoUser) {
            Notification::sendReminder(
                $ceoUser->id,
                'CEO Review Required',
                "Please review {$appraisal->user->name}'s appraisal from {$appraisal->user->department}. Manager review has been completed.",
                route('appraisals.show', $appraisal->id)
            );
            $count++;
        }
        
        return $count;
    }

    public static function sendHRReminder(Appraisal $appraisal)
    {
        $hrUsers = User::where('role', 'hr')->get();
        $count = 0;
        
        foreach ($hrUsers as $hrUser) {
            Notification::sendReminder(
                $hrUser->id,
                'HR Review Required',
                "Please review {$appraisal->user->name}'s appraisal from {$appraisal->user->department}. Manager review has been completed.",
                route('appraisals.show', $appraisal->id)
            );
            $count++;
        }
        
        return $count;
    }

    public static function sendAppraisalStatusUpdate(Appraisal $appraisal, $newStatus)
    {
        $messages = [
            'submitted' => [
                'title' => 'Appraisal Submitted Successfully',
                'message' => 'Your performance appraisal has been submitted and is now under manager review.',
                'type' => 'success'
            ],
            'ceo_review' => [
                'title' => 'Manager Review Completed',
                'message' => 'Your manager has completed their review. Your appraisal is now with the CEO for review.',
                'type' => 'info'
            ],
            'hr_review' => [
                'title' => 'CEO Review Completed',
                'message' => 'The CEO has completed their review. Your appraisal is now with HR for final evaluation.',
                'type' => 'info'
            ],
            'completed' => [
                'title' => 'Appraisal Completed!',
                'message' => $appraisal->user->isManager() || $appraisal->user->isCEO() 
                    ? 'Your performance appraisal has been finalized by the CEO. Final score: ' . number_format($appraisal->total_score ?? 0, 1) . '/5.0. You can now view your complete results and feedback.'
                    : 'Your performance appraisal has been finalized by HR. Final score: ' . number_format($appraisal->total_score ?? 0, 1) . '/5.0. You can now view your complete results and feedback.',
                'type' => 'success'
            ]
        ];

        if (isset($messages[$newStatus])) {
            $msg = $messages[$newStatus];
            return Notification::createForUser(
                $appraisal->user_id,
                $msg['type'],
                $msg['title'],
                $msg['message'],
                [
                    'action_url' => route('appraisals.show', $appraisal->id),
                    'action_text' => 'View Appraisal',
                    'priority' => $newStatus === 'completed' ? 'high' : 'medium'
                ]
            );
        }
        
        return false;
    }
    
    public static function sendCEOApprovalNotificationToAllEmployees()
    {
        // Get all employees who have submitted appraisals
        $employeesWithAppraisals = User::whereHas('appraisals', function($query) {
            $query->whereIn('status', ['submitted', 'hr_review', 'completed']);
        })->get();
        
        $count = 0;
        foreach ($employeesWithAppraisals as $employee) {
            Notification::createForUser(
                $employee->id,
                'info',
                'HR Appraisal Review Update',
                'HR has completed reviewing performance appraisals. Your appraisal process is progressing as scheduled.',
                [
                    'action_url' => route('dashboard'),
                    'action_text' => 'View Dashboard',
                    'priority' => 'medium'
                ]
            );
            $count++;
        }
        
        return $count;
    }

    public static function sendBulkReminders(array $appraisalIds)
    {
        $count = 0;
        
        foreach ($appraisalIds as $appraisalId) {
            $appraisal = Appraisal::with('user')->find($appraisalId);
            if ($appraisal && static::sendAppraisalReminder($appraisal)) {
                $count++;
            }
        }
        
        return $count;
    }

    public static function sendDeadlineAlert($userId, $daysLeft)
    {
        $priority = $daysLeft <= 1 ? 'urgent' : ($daysLeft <= 3 ? 'high' : 'medium');
        
        return Notification::createForUser(
            $userId,
            'alert',
            'Appraisal Deadline Approaching',
            "You have {$daysLeft} day(s) left to complete your performance appraisal. Please submit it before the deadline.",
            [
                'action_url' => route('dashboard'),
                'action_text' => 'Complete Now',
                'priority' => $priority
            ]
        );
    }

    public static function markAllAsRead($userId)
    {
        return Notification::forUser($userId)->unread()->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }
}