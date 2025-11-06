<?php

namespace App\Livewire;

use App\Models\EmailLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EmailAnalytics extends Component
{
    public $dateRange = '7'; // Default to last 7 days
    public $selectedNotificationType = 'all';
    
    public $stats = [];
    public $chartData = [];
    public $notificationTypeStats = [];
    public $recentFailures = [];

    public function mount()
    {
        $this->loadAnalytics();
    }

    public function updatedDateRange()
    {
        $this->loadAnalytics();
    }

    public function updatedSelectedNotificationType()
    {
        $this->loadAnalytics();
    }

    public function loadAnalytics()
    {
        $this->loadOverallStats();
        $this->loadChartData();
        $this->loadNotificationTypeStats();
        $this->loadRecentFailures();
    }

    private function loadOverallStats()
    {
        $query = EmailLog::query();
        
        if ($this->dateRange !== 'all') {
            $query->where('created_at', '>=', Carbon::now()->subDays((int) $this->dateRange));
        }
        
        if ($this->selectedNotificationType !== 'all') {
            $query->where('notification_type', $this->selectedNotificationType);
        }

        $total = $query->count();
        $sent = $query->clone()->where('status', 'sent')->count();
        $delivered = $query->clone()->where('status', 'delivered')->count();
        $failed = $query->clone()->where('status', 'failed')->count();
        $pending = $query->clone()->where('status', 'pending')->count();

        $this->stats = [
            'total' => $total,
            'sent' => $sent,
            'delivered' => $delivered,
            'failed' => $failed,
            'pending' => $pending,
            'success_rate' => $total > 0 ? round((($sent + $delivered) / $total) * 100, 2) : 0,
            'failure_rate' => $total > 0 ? round(($failed / $total) * 100, 2) : 0,
            'delivery_rate' => $total > 0 ? round(($delivered / $total) * 100, 2) : 0,
        ];
    }

    private function loadChartData()
    {
        $days = $this->dateRange === 'all' ? 30 : (int) $this->dateRange;
        $startDate = Carbon::now()->subDays($days);
        
        $query = EmailLog::query()
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "sent" THEN 1 ELSE 0 END) as sent'),
                DB::raw('SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered'),
                DB::raw('SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed'),
                DB::raw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending')
            )
            ->groupBy('date')
            ->orderBy('date');

        if ($this->selectedNotificationType !== 'all') {
            $query->where('notification_type', $this->selectedNotificationType);
        }

        $results = $query->get();
        
        // Fill in missing dates with zero values
        $chartData = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dayData = $results->firstWhere('date', $date);
            
            $chartData[] = [
                'date' => $date,
                'formatted_date' => Carbon::parse($date)->format('M j'),
                'total' => $dayData->total ?? 0,
                'sent' => $dayData->sent ?? 0,
                'delivered' => $dayData->delivered ?? 0,
                'failed' => $dayData->failed ?? 0,
                'pending' => $dayData->pending ?? 0,
            ];
        }
        
        $this->chartData = $chartData;
    }

    private function loadNotificationTypeStats()
    {
        $query = EmailLog::query()
            ->select(
                'notification_type',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "sent" THEN 1 ELSE 0 END) as sent'),
                DB::raw('SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered'),
                DB::raw('SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed'),
                DB::raw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending')
            )
            ->groupBy('notification_type')
            ->orderBy('total', 'desc');

        if ($this->dateRange !== 'all') {
            $query->where('created_at', '>=', Carbon::now()->subDays((int) $this->dateRange));
        }

        $this->notificationTypeStats = $query->get()->map(function ($item) {
            $item->success_rate = $item->total > 0 ? round((($item->sent + $item->delivered) / $item->total) * 100, 2) : 0;
            $item->failure_rate = $item->total > 0 ? round(($item->failed / $item->total) * 100, 2) : 0;
            $item->formatted_type = $this->formatNotificationType($item->notification_type);
            return $item;
        });
    }

    private function loadRecentFailures()
    {
        $query = EmailLog::query()
            ->with(['user', 'appraisal'])
            ->where('status', 'failed')
            ->orderBy('failed_at', 'desc')
            ->limit(10);

        if ($this->dateRange !== 'all') {
            $query->where('created_at', '>=', Carbon::now()->subDays((int) $this->dateRange));
        }

        if ($this->selectedNotificationType !== 'all') {
            $query->where('notification_type', $this->selectedNotificationType);
        }

        $this->recentFailures = $query->get()->map(function ($failure) {
            $failure->formatted_type = $this->formatNotificationType($failure->notification_type);
            return $failure;
        });
    }

    private function formatNotificationType($type)
    {
        return match($type) {
            'AppraisalSubmittedNotification' => 'Appraisal Submitted',
            'ManagerReviewRequiredNotification' => 'Manager Review Required',
            'HRReviewRequiredNotification' => 'HR Review Required',
            'CEOReviewRequiredNotification' => 'CEO Review Required',
            'AppraisalCompletedNotification' => 'Appraisal Completed',
            'AppraisalReminderNotification' => 'Appraisal Reminder',
            default => ucwords(str_replace(['Notification', '_'], ['', ' '], $type))
        };
    }

    public function getNotificationTypes()
    {
        return EmailLog::distinct()
            ->pluck('notification_type')
            ->map(fn($type) => [
                'value' => $type,
                'label' => $this->formatNotificationType($type)
            ])
            ->sortBy('label');
    }

    public function retryFailedEmail($emailLogId)
    {
        $emailLog = EmailLog::find($emailLogId);
        
        if ($emailLog && $emailLog->canRetry()) {
            // Reset status to pending for retry
            $emailLog->update([
                'status' => 'pending',
                'error_message' => null,
            ]);
            
            session()->flash('message', 'Email queued for retry.');
            $this->loadAnalytics();
        } else {
            session()->flash('error', 'Email cannot be retried.');
        }
    }

    public function render()
    {
        return view('livewire.email-analytics', [
            'notificationTypes' => $this->getNotificationTypes(),
        ]);
    }
}