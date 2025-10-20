<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\AppraisalTemplate;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AlertBanner extends Component
{
    public $alerts = [];
    public $dismissedAlerts = [];

    public function mount()
    {
        $this->dismissedAlerts = session('dismissed_alerts', []);
        $this->loadAlerts();
    }

    public function loadAlerts()
    {
        $user = Auth::user();
        $this->alerts = [];

        // Check for active appraisal template
        $activeTemplate = AppraisalTemplate::where('is_active', true)->first();
        
        if (!$activeTemplate) {
            $this->addAlert('warning', 'system', 'No Active Appraisal Period', 'There is currently no active appraisal template. Contact HR to activate a new period.', null, 'high');
        }

        // Role-specific alerts
        if ($user->isEmployee()) {
            $this->addEmployeeAlerts($user, $activeTemplate);
        }

        if ($user->isManager()) {
            $this->addManagerAlerts($user);
        }

        if ($user->isHR()) {
            $this->addHRAlerts($user);
        }

        if ($user->isCEO()) {
            $this->addCEOAlerts($user);
        }

        // Filter out dismissed alerts
        $this->alerts = array_filter($this->alerts, function($alert) {
            return !in_array($alert['id'], $this->dismissedAlerts);
        });
    }

    private function addEmployeeAlerts($user, $activeTemplate)
    {
        if (!$activeTemplate) return;

        // Check for overdue draft appraisals
        $overdueDrafts = Appraisal::where('user_id', $user->id)
            ->where('template_id', $activeTemplate->id)
            ->where('status', 'draft')
            ->where('created_at', '<', Carbon::now()->subDays(7))
            ->count();

        if ($overdueDrafts > 0) {
            $this->addAlert('error', 'draft_overdue', 'Urgent: Complete Your Appraisal', 
                'Your performance appraisal has been pending for over a week. Please complete it immediately to avoid delays.', 
                route('dashboard'), 'urgent');
        }

        // Check if no appraisal started for current template
        $hasAppraisal = Appraisal::where('user_id', $user->id)
            ->where('template_id', $activeTemplate->id)
            ->exists();

        if (!$hasAppraisal && $activeTemplate->created_at < Carbon::now()->subDays(3)) {
            $this->addAlert('warning', 'no_appraisal', 'Start Your Performance Appraisal', 
                'The current appraisal period is active. Start your performance review to stay on track.', 
                route('dashboard'), 'high');
        }
    }

    private function addManagerAlerts($user)
    {
        // Check for overdue manager reviews
        $overdueReviews = Appraisal::where('manager_id', $user->id)
            ->where('status', 'submitted')
            ->where('submitted_at', '<', Carbon::now()->subDays(3))
            ->count();

        if ($overdueReviews > 0) {
            $this->addAlert('error', 'manager_overdue', 'Urgent: Team Reviews Overdue', 
                "You have {$overdueReviews} team member review(s) that are overdue. Please complete them immediately.", 
                route('dashboard'), 'urgent');
        }

        // Check for pending reviews
        $pendingReviews = Appraisal::where('manager_id', $user->id)
            ->where('status', 'submitted')
            ->count();

        if ($pendingReviews > 0 && $overdueReviews == 0) {
            $this->addAlert('info', 'manager_pending', 'Team Reviews Awaiting Your Action', 
                "You have {$pendingReviews} team member review(s) ready for your evaluation.", 
                route('dashboard'), 'medium');
        }
    }

    private function addHRAlerts($user)
    {
        // Check for pending HR reviews
        $pendingHRReviews = Appraisal::where('status', 'manager_review')->count();

        if ($pendingHRReviews > 5) {
            $this->addAlert('warning', 'hr_backlog', 'High Volume of Pending Reviews', 
                "There are {$pendingHRReviews} appraisals awaiting HR review. Consider prioritizing to prevent delays.", 
                route('dashboard'), 'high');
        } elseif ($pendingHRReviews > 0) {
            $this->addAlert('info', 'hr_pending', 'HR Reviews Pending', 
                "There are {$pendingHRReviews} appraisals ready for HR review.", 
                route('dashboard'), 'medium');
        }

        // Check system health and completion rates
        $totalUsers = \App\Models\User::count();
        $activeAppraisals = Appraisal::whereIn('status', ['draft', 'submitted', 'manager_review', 'hr_review', 'ceo_review'])->count();
        $completionRate = $totalUsers > 0 ? (($totalUsers - $activeAppraisals) / $totalUsers) * 100 : 0;

        if ($completionRate < 30) {
            $this->addAlert('warning', 'low_completion', 'Low Appraisal Completion Rate', 
                sprintf('Only %.0f%% of appraisals are completed. Consider sending reminders to increase participation.', $completionRate), 
                route('dashboard'), 'medium');
        }
        
        // Check for appraisals pending CEO approval
        $pendingCEOApprovals = Appraisal::where('status', 'ceo_review')->count();
        if ($pendingCEOApprovals > 3) {
            $this->addAlert('info', 'ceo_backlog', 'Appraisals Awaiting CEO Approval', 
                "There are {$pendingCEOApprovals} appraisals awaiting CEO approval. You may want to follow up.", 
                route('dashboard'), 'medium');
        }
        
        // Check for overdue manager reviews
        $overdueManagerReviews = Appraisal::where('status', 'submitted')
            ->where('submitted_at', '<', Carbon::now()->subDays(5))
            ->count();
            
        if ($overdueManagerReviews > 0) {
            $this->addAlert('warning', 'manager_delays', 'Manager Reviews Overdue', 
                "There are {$overdueManagerReviews} appraisals with overdue manager reviews. Consider sending reminders.", 
                route('dashboard'), 'high');
        }
    }

    private function addCEOAlerts($user)
    {
        // Check for pending CEO approvals
        $pendingCEOApprovals = Appraisal::where('status', 'ceo_review')->count();

        if ($pendingCEOApprovals > 0) {
            $this->addAlert('urgent', 'ceo_approval', 'CEO Approval Required', 
                "There are {$pendingCEOApprovals} appraisal(s) awaiting your final approval.", 
                route('dashboard'), 'urgent');
        }

        // Monthly performance summary
        $completedThisMonth = Appraisal::where('status', 'completed')
            ->where('completed_at', '>', Carbon::now()->startOfMonth())
            ->count();

        if ($completedThisMonth > 10) {
            $this->addAlert('success', 'monthly_summary', 'Strong Performance This Month', 
                "{$completedThisMonth} appraisals completed this month. Great team engagement!", 
                route('dashboard'), 'low');
        }
    }

    private function addAlert($type, $id, $title, $message, $actionUrl = null, $priority = 'medium')
    {
        $this->alerts[] = [
            'id' => $id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'priority' => $priority,
            'created_at' => Carbon::now()
        ];
    }

    public function dismissAlert($alertId)
    {
        $this->dismissedAlerts[] = $alertId;
        session(['dismissed_alerts' => $this->dismissedAlerts]);
        $this->loadAlerts();
    }

    public function render()
    {
        return view('livewire.alert-banner');
    }
}