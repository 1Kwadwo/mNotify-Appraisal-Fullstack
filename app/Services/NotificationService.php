<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\EmailLog;
use App\Notifications\AppraisalSubmittedNotification;
use App\Notifications\ManagerReviewRequiredNotification;
use App\Notifications\HRReviewRequiredNotification;
use App\Notifications\CEOReviewRequiredNotification;
use App\Notifications\AppraisalCompletedNotification;
use App\Notifications\AppraisalReminderNotification;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public static function sendAppraisalReminder(Appraisal $appraisal)
    {
        $inAppResult = false;
        $emailResult = false;
        
        // Send in-app notification
        switch ($appraisal->status) {
            case 'draft':
                $inAppResult = static::sendEmployeeReminder($appraisal);
                break;
            case 'submitted':
                $inAppResult = static::sendManagerAwareNotification($appraisal);
                break;
            case 'ceo_review':
                $inAppResult = static::sendCEOReminder($appraisal);
                break;
            case 'ceo_final_review':
                $inAppResult = static::sendCEOReminder($appraisal);
                break;
            case 'hr_review':
                $inAppResult = static::sendHRReminder($appraisal);
                break;
            default:
                return false;
        }
        
        // Send email reminder
        $emailResult = static::queueReminderEmails([$appraisal->id]) > 0;
        
        return $inAppResult || $emailResult;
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
        // Use the employee's assigned manager, not appraisal manager_id
        $manager = $appraisal->user->manager;
        
        if (!$manager) {
            // No assigned manager, escalate to CEO
            return static::sendCEOReminder($appraisal);
        }
        
        return Notification::sendReminder(
            $manager->id,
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
                'title' => $appraisal->user->isManager() || $appraisal->user->isCEO() 
                    ? 'Appraisal Submitted Successfully' 
                    : 'Manager Review Completed',
                'message' => $appraisal->user->isManager() || $appraisal->user->isCEO()
                    ? 'Your performance appraisal has been submitted and is now with the CEO for review.'
                    : 'Your manager has completed their review. Your appraisal is now with the CEO for review.',
                'type' => $appraisal->user->isManager() || $appraisal->user->isCEO() ? 'success' : 'info'
            ],
            'ceo_final_review' => [
                'title' => 'Appraisal Submitted Successfully',
                'message' => 'Your performance appraisal has been submitted and is now with the CEO for final approval.',
                'type' => 'success'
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
            
            // Send in-app notification to the employee
            $result = Notification::createForUser(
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
            
            // Send email notifications based on status change
            $emailEvent = '';
            switch ($newStatus) {
                case 'submitted':
                    $emailEvent = 'submitted';
                    static::sendManagerAwareNotification($appraisal);
                    break;
                case 'ceo_review':
                    $emailEvent = 'ceo_review_required';
                    static::sendCEOReminder($appraisal);
                    break;
                case 'ceo_final_review':
                    $emailEvent = 'ceo_review_required';
                    static::sendCEOReminder($appraisal);
                    break;
                case 'hr_review':
                    $emailEvent = 'manager_completed';
                    static::sendHRReminder($appraisal);
                    break;
                case 'returned':
                    // Send notification back to employee about returned appraisal
                    static::sendEmailNotification($appraisal->user, 'appraisal_returned', ['appraisal' => $appraisal]);
                    break;
                case 'completed':
                    $emailEvent = $appraisal->user->isManager() || $appraisal->user->isCEO() ? 'ceo_completed' : 'hr_completed';
                    break;
            }
            
            // Send email notifications for workflow events
            if ($emailEvent) {
                static::sendAppraisalEmailUpdate($appraisal, $emailEvent);
            }
            
            return $result;
        }
        
        return false;
    }
    
    public static function sendCEOApprovalNotificationToAllEmployees()
    {
        // Get all employees who have submitted appraisals
        $employeesWithAppraisals = User::whereHas('appraisals', function($query) {
            $query->whereIn('status', ['submitted', 'ceo_review', 'ceo_final_review', 'hr_review', 'completed']);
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

    /**
     * Handle notification routing when manager assignments change
     */
    public static function handleManagerAssignmentChange(User $employee, ?User $oldManager, ?User $newManager)
    {
        // Get any pending appraisals for this employee
        $pendingAppraisals = $employee->appraisals()
            ->whereIn('status', ['submitted', 'ceo_review'])
            ->get();

        foreach ($pendingAppraisals as $appraisal) {
            // Don't modify existing in-progress appraisals, but notify about future changes
            if ($newManager && $newManager->id !== $oldManager?->id) {
                Notification::createForUser(
                    $employee->id,
                    'info',
                    'Manager Assignment Updated',
                    "Your reporting manager has been updated to {$newManager->name}. This will affect future appraisal workflows.",
                    [
                        'action_url' => route('dashboard'),
                        'action_text' => 'View Dashboard',
                        'priority' => 'medium'
                    ]
                );
            }
        }

        return count($pendingAppraisals);
    }

    /**
     * Send notification based on employee's assigned manager role
     */
    public static function sendManagerAwareNotification(Appraisal $appraisal)
    {
        $employee = $appraisal->user;
        $manager = $employee->manager;
        $inAppResult = false;
        $emailResult = false;

        // Send in-app notifications
        if (!$manager) {
            $inAppResult = static::sendCEOReminder($appraisal);
        } elseif ($manager->isCEO()) {
            $inAppResult = static::sendCEOReminder($appraisal);
        } elseif ($manager->isManager()) {
            $inAppResult = static::sendManagerReminder($appraisal);
        } else {
            $inAppResult = static::sendCEOReminder($appraisal);
        }

        // Send email notifications
        if (!$manager) {
            // No manager assigned, send to CEO
            $ceoUsers = User::where('role', 'ceo')->get();
            foreach ($ceoUsers as $ceo) {
                if (static::sendEmailNotification($ceo, 'ceo_review_required', ['appraisal' => $appraisal])) {
                    $emailResult = true;
                }
            }
        } elseif ($manager->isCEO()) {
            $emailResult = static::sendEmailNotification($manager, 'ceo_review_required', ['appraisal' => $appraisal]);
        } elseif ($manager->isManager()) {
            $emailResult = static::sendEmailNotification($manager, 'manager_review_required', ['appraisal' => $appraisal]);
        } else {
            // Fallback to CEO
            $ceoUsers = User::where('role', 'ceo')->get();
            foreach ($ceoUsers as $ceo) {
                if (static::sendEmailNotification($ceo, 'ceo_review_required', ['appraisal' => $appraisal])) {
                    $emailResult = true;
                }
            }
        }

        return $inAppResult || $emailResult;
    }

    /**
     * Handle notification routing when manager roles change
     */
    public static function handleManagerRoleChange(User $manager, string $oldRole, string $newRole)
    {
        // Get all employees reporting to this manager
        $directReports = $manager->getManageableEmployees();
        
        foreach ($directReports as $employee) {
            // Get any pending appraisals that might be affected
            $pendingAppraisals = $employee->appraisals()
                ->whereIn('status', ['submitted', 'ceo_review'])
                ->get();

            if ($pendingAppraisals->count() > 0) {
                // Notify employees about potential workflow changes
                Notification::createForUser(
                    $employee->id,
                    'info',
                    'Manager Role Updated',
                    "Your manager {$manager->name}'s role has been updated from {$oldRole} to {$newRole}. This may affect future appraisal workflows.",
                    [
                        'action_url' => route('dashboard'),
                        'action_text' => 'View Dashboard',
                        'priority' => 'medium'
                    ]
                );
            }
        }

        return $directReports->count();
    }

    /**
     * Send email notification to a specific user
     */
    public static function sendEmailNotification(User $user, string $notificationType, array $data)
    {
        try {
            $notification = null;
            
            switch ($notificationType) {
                case 'appraisal_submitted':
                    $notification = new AppraisalSubmittedNotification($data['appraisal']);
                    break;
                case 'manager_review_required':
                    $notification = new ManagerReviewRequiredNotification($data['appraisal']);
                    break;
                case 'hr_review_required':
                    $notification = new HRReviewRequiredNotification($data['appraisal']);
                    break;
                case 'ceo_review_required':
                    $notification = new CEOReviewRequiredNotification($data['appraisal']);
                    break;
                case 'appraisal_completed':
                    $notification = new AppraisalCompletedNotification($data['appraisal']);
                    break;
                case 'appraisal_reminder':
                    $notification = new AppraisalReminderNotification($data['appraisal']);
                    break;
                case 'appraisal_returned':
                    // Use the submitted notification class for returned appraisals with different context
                    $notification = new AppraisalSubmittedNotification($data['appraisal'], 'returned');
                    break;
                default:
                    Log::warning("Unknown email notification type: {$notificationType}");
                    return false;
            }
            
            if ($notification) {
                $user->notify($notification);
                Log::info("Email notification sent", [
                    'user_id' => $user->id,
                    'type' => $notificationType,
                    'appraisal_id' => $data['appraisal']->id ?? null
                ]);
                return true;
            }
            
        } catch (\Exception $e) {
            Log::error("Failed to send email notification", [
                'user_id' => $user->id,
                'type' => $notificationType,
                'error' => $e->getMessage()
            ]);
        }
        
        return false;
    }

    /**
     * Send email notifications for appraisal workflow events
     */
    public static function sendAppraisalEmailUpdate(Appraisal $appraisal, string $event)
    {
        try {
            $emailsSent = 0;
            
            switch ($event) {
                case 'submitted':
                    // Send confirmation to employee
                    if (static::sendEmailNotification($appraisal->user, 'appraisal_submitted', ['appraisal' => $appraisal])) {
                        $emailsSent++;
                    }
                    
                    // Send notification to manager
                    $manager = $appraisal->user->manager;
                    if ($manager) {
                        if ($manager->isCEO()) {
                            if (static::sendEmailNotification($manager, 'ceo_review_required', ['appraisal' => $appraisal])) {
                                $emailsSent++;
                            }
                        } else {
                            if (static::sendEmailNotification($manager, 'manager_review_required', ['appraisal' => $appraisal])) {
                                $emailsSent++;
                            }
                        }
                    } else {
                        // No manager assigned, send to CEO
                        $ceoUsers = User::where('role', 'ceo')->get();
                        foreach ($ceoUsers as $ceo) {
                            if (static::sendEmailNotification($ceo, 'ceo_review_required', ['appraisal' => $appraisal])) {
                                $emailsSent++;
                            }
                        }
                    }
                    break;
                    
                case 'manager_completed':
                    // Send to HR for review
                    $hrUsers = User::where('role', 'hr')->get();
                    foreach ($hrUsers as $hr) {
                        if (static::sendEmailNotification($hr, 'hr_review_required', ['appraisal' => $appraisal])) {
                            $emailsSent++;
                        }
                    }
                    break;
                    
                case 'ceo_review_required':
                    // Send to CEO for review
                    $ceoUsers = User::where('role', 'ceo')->get();
                    foreach ($ceoUsers as $ceo) {
                        if (static::sendEmailNotification($ceo, 'ceo_review_required', ['appraisal' => $appraisal])) {
                            $emailsSent++;
                        }
                    }
                    break;
                    
                case 'ceo_review':
                    // Send to HR for review (when CEO completes review)
                    $hrUsers = User::where('role', 'hr')->get();
                    foreach ($hrUsers as $hr) {
                        if (static::sendEmailNotification($hr, 'hr_review_required', ['appraisal' => $appraisal])) {
                            $emailsSent++;
                        }
                    }
                    break;
                    
                case 'hr_completed':
                case 'ceo_completed':
                    // Send completion notification to employee
                    if (static::sendEmailNotification($appraisal->user, 'appraisal_completed', ['appraisal' => $appraisal])) {
                        $emailsSent++;
                    }
                    
                    // Send completion notification to HR
                    $hrUsers = User::where('role', 'hr')->get();
                    foreach ($hrUsers as $hr) {
                        if (static::sendEmailNotification($hr, 'appraisal_completed', ['appraisal' => $appraisal])) {
                            $emailsSent++;
                        }
                    }
                    break;
                    
                default:
                    Log::warning("Unknown appraisal email event: {$event}");
                    return 0;
            }
            
            Log::info("Appraisal email update sent", [
                'appraisal_id' => $appraisal->id,
                'event' => $event,
                'emails_sent' => $emailsSent
            ]);
            
            return $emailsSent;
            
        } catch (\Exception $e) {
            Log::error("Failed to send appraisal email update", [
                'appraisal_id' => $appraisal->id,
                'event' => $event,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Queue reminder emails for multiple appraisals
     */
    public static function queueReminderEmails(array $appraisalIds)
    {
        try {
            $emailsQueued = 0;
            
            foreach ($appraisalIds as $appraisalId) {
                $appraisal = Appraisal::with('user', 'user.manager')->find($appraisalId);
                
                if (!$appraisal) {
                    Log::warning("Appraisal not found for reminder email", ['appraisal_id' => $appraisalId]);
                    continue;
                }
                
                // Determine who should receive the reminder based on appraisal status
                $recipients = [];
                
                switch ($appraisal->status) {
                    case 'draft':
                        // Send reminder to employee
                        $recipients[] = $appraisal->user;
                        break;
                        
                    case 'submitted':
                        // Send reminder to manager or CEO
                        $manager = $appraisal->user->manager;
                        if ($manager) {
                            $recipients[] = $manager;
                        } else {
                            $recipients = User::where('role', 'ceo')->get()->toArray();
                        }
                        break;
                        
                    case 'ceo_review':
                    case 'ceo_final_review':
                        // Send reminder to CEO
                        $recipients = User::where('role', 'ceo')->get()->toArray();
                        break;
                        
                    case 'hr_review':
                        // Send reminder to HR
                        $recipients = User::where('role', 'hr')->get()->toArray();
                        break;
                        
                    default:
                        Log::info("No reminder needed for appraisal status", [
                            'appraisal_id' => $appraisal->id,
                            'status' => $appraisal->status
                        ]);
                        continue 2;
                }
                
                // Send reminder emails to all recipients
                foreach ($recipients as $recipient) {
                    if ($recipient instanceof User) {
                        if (static::sendEmailNotification($recipient, 'appraisal_reminder', ['appraisal' => $appraisal])) {
                            $emailsQueued++;
                        }
                    }
                }
            }
            
            Log::info("Reminder emails queued", [
                'appraisal_count' => count($appraisalIds),
                'emails_queued' => $emailsQueued
            ]);
            
            return $emailsQueued;
            
        } catch (\Exception $e) {
            Log::error("Failed to queue reminder emails", [
                'appraisal_ids' => $appraisalIds,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Get email delivery statistics
     */
    public static function getEmailDeliveryStats(): array
    {
        return EmailLog::getDeliveryStats();
    }

    /**
     * Get failed emails that can be retried
     */
    public static function getRetryableFailedEmails(): \Illuminate\Database\Eloquent\Collection
    {
        return EmailLog::failed()
            ->where('retry_count', '<', 3)
            ->with(['user', 'appraisal'])
            ->orderBy('failed_at', 'desc')
            ->get();
    }

    /**
     * Retry failed email deliveries
     */
    public static function retryFailedEmails(?array $emailLogIds = null): int
    {
        try {
            $query = EmailLog::failed()->where('retry_count', '<', 3);
            
            if ($emailLogIds) {
                $query->whereIn('id', $emailLogIds);
            }
            
            $failedEmails = $query->with(['user', 'appraisal'])->get();
            $retriedCount = 0;
            
            foreach ($failedEmails as $emailLog) {
                if (!$emailLog->user || !$emailLog->appraisal) {
                    Log::warning('Cannot retry email - missing user or appraisal', [
                        'email_log_id' => $emailLog->id,
                        'user_id' => $emailLog->user_id,
                        'appraisal_id' => $emailLog->appraisal_id
                    ]);
                    continue;
                }
                
                // Reset status to pending for retry
                $emailLog->update([
                    'status' => 'pending',
                    'error_message' => null,
                ]);
                
                // Resend the notification
                if (static::sendEmailNotification($emailLog->user, $emailLog->notification_type, ['appraisal' => $emailLog->appraisal])) {
                    $retriedCount++;
                    
                    Log::info('Email retry successful', [
                        'email_log_id' => $emailLog->id,
                        'notification_type' => $emailLog->notification_type,
                        'retry_count' => $emailLog->retry_count + 1
                    ]);
                }
            }
            
            return $retriedCount;
            
        } catch (\Exception $e) {
            Log::error('Failed to retry emails', [
                'email_log_ids' => $emailLogIds,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Get email logs for a specific appraisal
     */
    public static function getAppraisalEmailLogs(int $appraisalId): \Illuminate\Database\Eloquent\Collection
    {
        return EmailLog::where('appraisal_id', $appraisalId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get email logs for a specific user
     */
    public static function getUserEmailLogs(int $userId, int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        return EmailLog::where('user_id', $userId)
            ->with('appraisal')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Clean up old email logs (older than 90 days)
     */
    public static function cleanupOldEmailLogs(): int
    {
        try {
            $cutoffDate = now()->subDays(90);
            
            $deletedCount = EmailLog::where('created_at', '<', $cutoffDate)->delete();
            
            Log::info('Email logs cleanup completed', [
                'deleted_count' => $deletedCount,
                'cutoff_date' => $cutoffDate->toDateString()
            ]);
            
            return $deletedCount;
            
        } catch (\Exception $e) {
            Log::error('Failed to cleanup email logs', [
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Get email delivery report for administrators
     */
    public static function getEmailDeliveryReport(int $days = 30): array
    {
        try {
            $startDate = now()->subDays($days);
            
            $stats = EmailLog::where('created_at', '>=', $startDate)
                ->selectRaw('
                    notification_type,
                    status,
                    COUNT(*) as count,
                    AVG(retry_count) as avg_retries
                ')
                ->groupBy('notification_type', 'status')
                ->get();
            
            $report = [
                'period_days' => $days,
                'start_date' => $startDate->toDateString(),
                'end_date' => now()->toDateString(),
                'summary' => EmailLog::getDeliveryStats(),
                'by_notification_type' => [],
                'recent_failures' => EmailLog::failed()
                    ->where('created_at', '>=', $startDate)
                    ->with(['user', 'appraisal'])
                    ->orderBy('failed_at', 'desc')
                    ->limit(10)
                    ->get()
            ];
            
            // Group stats by notification type
            foreach ($stats as $stat) {
                $type = $stat->notification_type;
                if (!isset($report['by_notification_type'][$type])) {
                    $report['by_notification_type'][$type] = [
                        'total' => 0,
                        'sent' => 0,
                        'delivered' => 0,
                        'failed' => 0,
                        'pending' => 0,
                        'avg_retries' => 0
                    ];
                }
                
                $report['by_notification_type'][$type]['total'] += $stat->count;
                $report['by_notification_type'][$type][$stat->status] = $stat->count;
                $report['by_notification_type'][$type]['avg_retries'] = round($stat->avg_retries, 2);
            }
            
            return $report;
            
        } catch (\Exception $e) {
            Log::error('Failed to generate email delivery report', [
                'error' => $e->getMessage()
            ]);
            return [
                'error' => 'Failed to generate report',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Send a test email notification
     */
    public static function sendTestEmailNotification(User $user, Appraisal $appraisal)
    {
        try {
            return static::sendEmailNotification($user, 'appraisal_submitted', [
                'appraisal' => $appraisal,
                'is_test' => true
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to send test email notification", [
                'user_id' => $user->id,
                'appraisal_id' => $appraisal->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send template published notifications to all employees with rate limiting
     */
    public static function sendTemplatePublishedNotifications($template, string $templateType = 'appraisal'): int
    {
        try {
            $emailsSent = 0;
            
            // Get all employees, managers, and CEO (exclude only HR)
            $employees = User::where('role', 'employee')
                ->orWhere('role', 'manager') // Managers also fill appraisals
                ->orWhere('role', 'ceo') // CEO should be notified when templates are published
                ->get();
            
            // Rate limiting configuration from config file
            $batchSize = config('email_rate_limiting.batch_size', 5);
            $delayBetweenBatches = config('email_rate_limiting.delay_between_batches', 10);
            $delayBetweenEmails = config('email_rate_limiting.delay_between_emails', 2);
            
            $batches = $employees->chunk($batchSize);
            $batchNumber = 1;
            
            foreach ($batches as $batch) {
                Log::info("Processing email batch {$batchNumber}", [
                    'template_id' => $template->id,
                    'batch_size' => $batch->count(),
                    'template_type' => $templateType
                ]);
                
                foreach ($batch as $employee) {
                    if (static::sendTemplatePublishedNotification($employee, $template, $templateType)) {
                        $emailsSent++;
                    }
                    
                    // Add delay between individual emails to prevent rate limiting
                    if ($batch->count() > 1) {
                        sleep($delayBetweenEmails);
                    }
                }
                
                // Add delay between batches (except for the last batch)
                if ($batchNumber < $batches->count()) {
                    Log::info("Waiting {$delayBetweenBatches} seconds before next batch", [
                        'template_id' => $template->id,
                        'next_batch' => $batchNumber + 1
                    ]);
                    sleep($delayBetweenBatches);
                }
                
                $batchNumber++;
            }
            
            Log::info("Template published notifications completed", [
                'template_id' => $template->id,
                'template_name' => $template->name,
                'template_type' => $templateType,
                'emails_sent' => $emailsSent,
                'total_employees' => $employees->count(),
                'total_batches' => $batches->count()
            ]);
            
            return $emailsSent;
            
        } catch (\Exception $e) {
            Log::error("Failed to send template published notifications", [
                'template_id' => $template->id ?? null,
                'template_type' => $templateType,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Send template published notification to a specific user with retry logic
     */
    public static function sendTemplatePublishedNotification(User $user, $template, string $templateType = 'appraisal'): bool
    {
        $maxRetries = config('email_rate_limiting.max_retries', 3);
        $retryDelay = config('email_rate_limiting.retry_delay', 5);
        
        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            try {
                $notification = new \App\Notifications\TemplatePublishedNotification($template, $templateType);
                $user->notify($notification);
                
                // Also create in-app notification
                \App\Models\Notification::createForUser(
                    $user->id,
                    'info',
                    "New {$templateType} form available",
                    "A new {$templateType} form '{$template->name}' has been published. Please complete it within 7 days.",
                    [
                        'action_url' => $templateType === 'goal' 
                            ? route('goals.form') 
                            : route('appraisals.create', ['template' => $template->id]),
                        'action_text' => $templateType === 'goal' ? 'Set Goals' : 'Complete Appraisal',
                        'priority' => 'high',
                        'template_id' => $template->id,
                        'template_type' => $templateType
                    ]
                );
                
                Log::info("Template published notification sent", [
                    'user_id' => $user->id,
                    'template_id' => $template->id,
                    'template_type' => $templateType,
                    'attempt' => $attempt
                ]);
                
                return true;
                
            } catch (\Exception $e) {
                Log::warning("Template published notification attempt {$attempt} failed", [
                    'user_id' => $user->id,
                    'template_id' => $template->id ?? null,
                    'template_type' => $templateType,
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries,
                    'error' => $e->getMessage()
                ]);
                
                // If this is not the last attempt, wait before retrying
                if ($attempt < $maxRetries) {
                    Log::info("Retrying in {$retryDelay} seconds...", [
                        'user_id' => $user->id,
                        'next_attempt' => $attempt + 1
                    ]);
                    sleep($retryDelay);
                } else {
                    // Final attempt failed
                    Log::error("All attempts failed for template published notification", [
                        'user_id' => $user->id,
                        'template_id' => $template->id ?? null,
                        'template_type' => $templateType,
                        'total_attempts' => $maxRetries,
                        'final_error' => $e->getMessage()
                    ]);
                }
            }
        }
        
        return false;
    }

    /**
     * Send goal form published notifications to all employees
     */
    public static function sendGoalFormPublishedNotifications($goalTemplate): int
    {
        return static::sendTemplatePublishedNotifications($goalTemplate, 'goal');
    }

    /**
     * Send appraisal template published notifications to all employees
     */
    public static function sendAppraisalTemplatePublishedNotifications($appraisalTemplate): int
    {
        return static::sendTemplatePublishedNotifications($appraisalTemplate, 'appraisal');
    }

    /**
     * Send notifications to specific departments only
     */
    public static function sendTemplatePublishedNotificationsToDepartment($template, string $department, string $templateType = 'appraisal'): int
    {
        try {
            $emailsSent = 0;
            
            // Get employees from specific department, plus CEO (CEO should always be notified)
            $employees = User::whereIn('role', ['employee', 'manager'])
                ->where('department', $department)
                ->get();
            
            // Always include CEO in template notifications regardless of department
            $ceo = User::where('role', 'ceo')->first();
            if ($ceo && !$employees->contains('id', $ceo->id)) {
                $employees->push($ceo);
            }
            
            foreach ($employees as $employee) {
                if (static::sendTemplatePublishedNotification($employee, $template, $templateType)) {
                    $emailsSent++;
                }
            }
            
            Log::info("Template published notifications sent to department", [
                'template_id' => $template->id,
                'template_type' => $templateType,
                'department' => $department,
                'emails_sent' => $emailsSent
            ]);
            
            return $emailsSent;
            
        } catch (\Exception $e) {
            Log::error("Failed to send template published notifications to department", [
                'template_id' => $template->id ?? null,
                'template_type' => $templateType,
                'department' => $department,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }
}