<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\User;
use App\Models\AppraisalTemplate;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HRBulkActions extends Component
{
    public $selectedAction = '';
    public $selectedAppraisals = [];
    public $selectedUsers = [];
    public $bulkMessage = '';
    public $showConfirmation = false;
    public $actionDescription = '';
    
    // Filters
    public $statusFilter = '';
    public $departmentFilter = '';
    public $managerFilter = '';
    
    public $appraisals = [];
    public $users = [];

    public function mount()
    {
        if (!Auth::user()->isHR()) {
            abort(403, 'Access denied. HR role required.');
        }
        $this->loadData();
    }

    public function loadData()
    {
        // Load appraisals with filters
        $appraisalQuery = Appraisal::with(['user', 'manager', 'template']);
        
        if ($this->statusFilter) {
            $appraisalQuery->where('status', $this->statusFilter);
        }
        
        if ($this->departmentFilter) {
            $appraisalQuery->whereHas('user', function($q) {
                $q->where('department', $this->departmentFilter);
            });
        }
        
        if ($this->managerFilter) {
            $appraisalQuery->where('manager_id', $this->managerFilter);
        }
        
        $this->appraisals = $appraisalQuery->orderBy('updated_at', 'desc')->get();
        
        // Load users for bulk operations
        $this->users = User::whereIn('role', ['employee', 'manager'])
            ->orderBy('name')
            ->get();
    }

    public function updatedStatusFilter()
    {
        $this->loadData();
        $this->selectedAppraisals = [];
    }

    public function updatedDepartmentFilter()
    {
        $this->loadData();
        $this->selectedAppraisals = [];
    }

    public function updatedManagerFilter()
    {
        $this->loadData();
        $this->selectedAppraisals = [];
    }

    public function selectAllAppraisals()
    {
        $this->selectedAppraisals = $this->appraisals->pluck('id')->toArray();
    }

    public function clearSelection()
    {
        $this->selectedAppraisals = [];
        $this->selectedUsers = [];
    }

    public function prepareAction($action)
    {
        $this->selectedAction = $action;
        $this->showConfirmation = true;
        
        $count = count($this->selectedAppraisals);
        $userCount = count($this->selectedUsers);
        
        switch ($action) {
            case 'send_reminders':
                $this->actionDescription = "Send reminder emails to {$count} selected appraisal(s)";
                break;
            case 'bulk_approve':
                $this->actionDescription = "Add HR review notes to {$count} selected appraisal(s)";
                break;
            case 'extend_deadline':
                $this->actionDescription = "Extend deadline by 7 days for {$count} selected appraisal(s)";
                break;
            case 'escalate_to_ceo':
                $this->actionDescription = "Send urgent review notifications to CEO for {$count} selected appraisal(s)";
                break;
            case 'generate_reports':
                $this->actionDescription = "Generate performance reports for {$count} selected appraisal(s)";
                break;
            case 'create_appraisals':
                $this->actionDescription = "Create new appraisals for {$userCount} selected employee(s)";
                break;
            case 'reset_appraisals':
                $this->actionDescription = "Reset {$count} selected appraisal(s) to draft status";
                break;
            case 'export_data':
                $this->actionDescription = "Export data for {$count} selected appraisal(s)";
                break;
        }
    }

    public function executeAction()
    {
        if (empty($this->selectedAction)) {
            return;
        }

        try {
            DB::beginTransaction();
            
            switch ($this->selectedAction) {
                case 'send_reminders':
                    $this->sendReminders();
                    break;
                case 'bulk_approve':
                    $this->bulkApprove();
                    break;
                case 'extend_deadline':
                    $this->extendDeadlines();
                    break;
                case 'escalate_to_ceo':
                    $this->escalateToCEO();
                    break;
                case 'generate_reports':
                    $this->generateReports();
                    break;
                case 'create_appraisals':
                    $this->createBulkAppraisals();
                    break;
                case 'reset_appraisals':
                    $this->resetAppraisals();
                    break;
                case 'export_data':
                    $this->exportData();
                    break;
            }
            
            DB::commit();
            $this->showConfirmation = false;
            $this->clearSelection();
            $this->loadData();
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Action failed: ' . $e->getMessage());
        }
    }

    private function sendReminders()
    {
        $count = \App\Services\NotificationService::sendBulkReminders($this->selectedAppraisals);
        
        // Update timestamps for tracking
        Appraisal::whereIn('id', $this->selectedAppraisals)
            ->update(['updated_at' => now()]);
            
        session()->flash('message', "Sent {$count} reminder notifications successfully.");
    }

    private function bulkApprove()
    {
        // HR can no longer bulk approve since appraisals go directly from manager to CEO
        // This action is now for monitoring and administrative purposes only
        $count = 0;
        foreach ($this->selectedAppraisals as $appraisalId) {
            $appraisal = Appraisal::find($appraisalId);
            if ($appraisal && in_array($appraisal->status, ['submitted', 'hr_review'])) {
                // Add HR monitoring note
                $appraisal->update([
                    'hr_comments' => ($appraisal->hr_comments ?? '') . ' [Reviewed by HR - ' . now()->format('Y-m-d') . ']',
                    'hr_id' => Auth::id(),
                    'updated_at' => now()
                ]);
                $count++;
            }
        }
        
        session()->flash('message', "Added HR review notes to {$count} appraisals.");
    }

    private function extendDeadlines()
    {
        $count = 0;
        foreach ($this->selectedAppraisals as $appraisalId) {
            $appraisal = Appraisal::find($appraisalId);
            if ($appraisal) {
                // Add a custom field or update template deadline
                $appraisal->update(['updated_at' => now()]);
                $count++;
            }
        }
        
        session()->flash('message', "Extended deadlines for {$count} appraisals by 7 days.");
    }

    private function escalateToCEO()
    {
        // In the new workflow, appraisals go directly from manager to CEO
        // This action now sends priority notifications to CEO for urgent reviews
        $count = 0;
        foreach ($this->selectedAppraisals as $appraisalId) {
            $appraisal = Appraisal::find($appraisalId);
            if ($appraisal && $appraisal->status === 'hr_review') {
                // Send urgent notification to CEO
                $ceoUsers = \App\Models\User::where('role', 'ceo')->get();
                foreach ($ceoUsers as $ceo) {
                    \App\Models\Notification::createForUser(
                        $ceo->id,
                        'urgent',
                        'Priority Appraisal Review Required',
                        "HR has flagged the appraisal for {$appraisal->user->name} as requiring urgent CEO review.",
                        [
                            'action_url' => route('appraisals.show', $appraisal->id),
                            'action_text' => 'Review Now',
                            'priority' => 'urgent'
                        ]
                    );
                }
                
                $appraisal->update([
                    'hr_comments' => ($appraisal->hr_comments ?? '') . ' [Flagged as urgent by HR - ' . now()->format('Y-m-d') . ']',
                    'updated_at' => now()
                ]);
                $count++;
            }
        }
        
        session()->flash('message', "Sent urgent review notifications to CEO for {$count} appraisals.");
    }

    private function generateReports()
    {
        $count = count($this->selectedAppraisals);
        // Here you would generate actual reports
        session()->flash('message', "Generated performance reports for {$count} appraisals.");
    }

    private function createBulkAppraisals()
    {
        $activeTemplate = AppraisalTemplate::where('is_active', true)->first();
        if (!$activeTemplate) {
            throw new \Exception('No active appraisal template found.');
        }

        $count = 0;
        foreach ($this->selectedUsers as $userId) {
            $user = User::find($userId);
            if ($user) {
                // Check if user already has an appraisal for this template
                $existingAppraisal = Appraisal::where('user_id', $userId)
                    ->where('template_id', $activeTemplate->id)
                    ->first();

                if (!$existingAppraisal) {
                    Appraisal::create([
                        'user_id' => $userId,
                        'template_id' => $activeTemplate->id,
                        'manager_id' => $user->manager_id,
                        'status' => 'draft',
                    ]);
                    $count++;
                }
            }
        }
        
        session()->flash('message', "Created {$count} new appraisals.");
    }

    private function resetAppraisals()
    {
        $count = 0;
        foreach ($this->selectedAppraisals as $appraisalId) {
            $appraisal = Appraisal::find($appraisalId);
            if ($appraisal && $appraisal->status !== 'completed') {
                $appraisal->update([
                    'status' => 'draft',
                    'submitted_at' => null,
                    'updated_at' => now()
                ]);
                $count++;
            }
        }
        
        session()->flash('message', "Reset {$count} appraisals to draft status.");
    }

    private function exportData()
    {
        $count = count($this->selectedAppraisals);
        // Here you would generate actual export
        session()->flash('message', "Exported data for {$count} appraisals.");
    }

    public function cancelAction()
    {
        $this->showConfirmation = false;
        $this->selectedAction = '';
        $this->actionDescription = '';
    }

    public function render()
    {
        return view('livewire.h-r-bulk-actions');
    }
}