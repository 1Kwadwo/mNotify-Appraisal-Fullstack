<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NotificationCenter extends Component
{
    public $notifications = [];
    public $showNotifications = false;
    public $unreadCount = 0;

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $user = Auth::user();
        
        // Get database notifications first
        $dbNotifications = Notification::forUser($user->id)
            ->unread()
            ->byPriority()
            ->with(['relatedAppraisal', 'sentBy'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Convert database notifications to array format
        $this->notifications = $dbNotifications->map(function($notification) {
            return [
                'id' => $notification->id,
                'type' => $notification->type,
                'icon' => $this->getIconForType($notification->type),
                'title' => $notification->title,
                'message' => $notification->message,
                'action' => $notification->action_text,
                'action_url' => $notification->action_url,
                'priority' => $notification->priority,
                'created_at' => $notification->created_at,
                'sent_by' => $notification->sentBy->name ?? 'System',
                'is_database' => true
            ];
        })->toArray();

        // Add system-generated notifications
        $this->addSystemNotifications($user);

        $this->unreadCount = count($this->notifications);
    }

    private function getIconForType($type)
    {
        $icons = [
            'reminder' => 'clock',
            'alert' => 'exclamation-triangle',
            'info' => 'information-circle',
            'success' => 'check-circle',
            'warning' => 'exclamation-circle',
            'error' => 'x-circle'
        ];

        return $icons[$type] ?? 'bell';
    }

    private function addSystemNotifications($user)
    {
        // Keep existing system notification logic but rename the method
        if ($user->isEmployee()) {
            $this->addEmployeeNotifications($user);
        }

        if ($user->isManager()) {
            $this->addManagerNotifications($user);
        }

        if ($user->isHR()) {
            $this->addHRNotifications($user);
        }

        if ($user->isCEO()) {
            $this->addCEONotifications($user);
        }
    }

    private function addEmployeeNotifications($user)
    {
        // Draft appraisals reminder
        $draftAppraisals = Appraisal::where('user_id', $user->id)
            ->where('status', 'draft')
            ->where('created_at', '<', Carbon::now()->subDays(3))
            ->count();

        if ($draftAppraisals > 0) {
            $this->notifications[] = [
                'type' => 'warning',
                'icon' => 'clock',
                'title' => 'Draft Appraisal Reminder',
                'message' => "You have {$draftAppraisals} draft appraisal(s) pending completion.",
                'action' => 'Complete Now',
                'action_url' => route('dashboard'),
                'priority' => 'high',
                'created_at' => Carbon::now()->subDays(3)
            ];
        }

        // Submitted appraisals status
        $submittedAppraisals = Appraisal::where('user_id', $user->id)
            ->whereIn('status', ['submitted', 'manager_review'])
            ->count();

        if ($submittedAppraisals > 0) {
            $this->notifications[] = [
                'type' => 'info',
                'icon' => 'eye',
                'title' => 'Appraisal Under Review',
                'message' => "Your appraisal is currently being reviewed by your manager.",
                'action' => 'View Status',
                'action_url' => route('dashboard'),
                'priority' => 'medium',
                'created_at' => Carbon::now()->subHours(2)
            ];
        }

        // Completed appraisals
        $completedAppraisals = Appraisal::where('user_id', $user->id)
            ->where('status', 'completed')
            ->where('updated_at', '>', Carbon::now()->subDays(1))
            ->count();

        if ($completedAppraisals > 0) {
            $this->notifications[] = [
                'type' => 'success',
                'icon' => 'check-circle',
                'title' => 'Appraisal Completed!',
                'message' => "Your performance appraisal has been completed and approved.",
                'action' => 'View Results',
                'action_url' => route('dashboard'),
                'priority' => 'high',
                'created_at' => Carbon::now()->subHours(1)
            ];
        }
    }

    private function addManagerNotifications($user)
    {
        // Pending manager reviews
        $pendingReviews = Appraisal::where('manager_id', $user->id)
            ->where('status', 'submitted')
            ->count();

        if ($pendingReviews > 0) {
            $this->notifications[] = [
                'type' => 'urgent',
                'icon' => 'exclamation-triangle',
                'title' => 'Team Reviews Pending',
                'message' => "You have {$pendingReviews} team member appraisal(s) awaiting your review.",
                'action' => 'Review Now',
                'action_url' => route('dashboard'),
                'priority' => 'urgent',
                'created_at' => Carbon::now()->subHours(1)
            ];
        }

        // Overdue reviews (submitted more than 5 days ago)
        $overdueReviews = Appraisal::where('manager_id', $user->id)
            ->where('status', 'submitted')
            ->where('submitted_at', '<', Carbon::now()->subDays(5))
            ->count();

        if ($overdueReviews > 0) {
            $this->notifications[] = [
                'type' => 'error',
                'icon' => 'exclamation-circle',
                'title' => 'Overdue Reviews',
                'message' => "You have {$overdueReviews} overdue review(s). Please complete them urgently.",
                'action' => 'Review Now',
                'action_url' => route('dashboard'),
                'priority' => 'urgent',
                'created_at' => Carbon::now()->subDays(5)
            ];
        }
    }

    private function addHRNotifications($user)
    {
        // Pending HR reviews
        $pendingHRReviews = Appraisal::where('status', 'manager_review')->count();

        if ($pendingHRReviews > 0) {
            $this->notifications[] = [
                'type' => 'warning',
                'icon' => 'clipboard-list',
                'title' => 'HR Reviews Pending',
                'message' => "There are {$pendingHRReviews} appraisal(s) awaiting HR review.",
                'action' => 'Review Now',
                'action_url' => route('dashboard'),
                'priority' => 'high',
                'created_at' => Carbon::now()->subHours(3)
            ];
        }

        // System statistics
        $totalActiveAppraisals = Appraisal::whereIn('status', ['draft', 'submitted', 'manager_review', 'hr_review'])->count();
        
        if ($totalActiveAppraisals > 0) {
            $this->notifications[] = [
                'type' => 'info',
                'icon' => 'chart-bar',
                'title' => 'System Overview',
                'message' => "There are {$totalActiveAppraisals} active appraisals in the system.",
                'action' => 'View Dashboard',
                'action_url' => route('dashboard'),
                'priority' => 'low',
                'created_at' => Carbon::now()->subHours(6)
            ];
        }
    }

    private function addCEONotifications($user)
    {
        // Pending CEO approvals
        $pendingCEOApprovals = Appraisal::where('status', 'hr_review')->count();

        if ($pendingCEOApprovals > 0) {
            $this->notifications[] = [
                'type' => 'urgent',
                'icon' => 'star',
                'title' => 'CEO Approval Required',
                'message' => "There are {$pendingCEOApprovals} appraisal(s) awaiting your final approval.",
                'action' => 'Approve Now',
                'action_url' => route('dashboard'),
                'priority' => 'urgent',
                'created_at' => Carbon::now()->subHours(2)
            ];
        }

        // Company performance overview
        $completedThisMonth = Appraisal::where('status', 'completed')
            ->where('completed_at', '>', Carbon::now()->startOfMonth())
            ->count();

        if ($completedThisMonth > 0) {
            $this->notifications[] = [
                'type' => 'success',
                'icon' => 'trending-up',
                'title' => 'Monthly Performance Update',
                'message' => "{$completedThisMonth} appraisals completed this month.",
                'action' => 'View Analytics',
                'action_url' => route('dashboard'),
                'priority' => 'medium',
                'created_at' => Carbon::now()->subHours(12)
            ];
        }
    }

    public function toggleNotifications()
    {
        $this->showNotifications = !$this->showNotifications;
        if ($this->showNotifications) {
            $this->loadNotifications(); // Refresh when opened
        }
    }

    public function refreshNotifications()
    {
        $this->loadNotifications();
    }

    public function markAsRead($index)
    {
        if (isset($this->notifications[$index])) {
            $notification = $this->notifications[$index];
            
            // If it's a database notification, mark it as read in the database
            if (isset($notification['is_database']) && $notification['is_database']) {
                $dbNotification = Notification::find($notification['id']);
                if ($dbNotification) {
                    $dbNotification->markAsRead();
                }
            }
            
            unset($this->notifications[$index]);
            $this->notifications = array_values($this->notifications); // Re-index array
            $this->unreadCount = count($this->notifications);
        }
    }

    public function clearAll()
    {
        // Mark all database notifications as read
        $user = Auth::user();
        Notification::forUser($user->id)->unread()->update([
            'is_read' => true,
            'read_at' => now()
        ]);
        
        $this->notifications = [];
        $this->unreadCount = 0;
        $this->showNotifications = false;
    }

    public function render()
    {
        return view('livewire.notification-center');
    }
}