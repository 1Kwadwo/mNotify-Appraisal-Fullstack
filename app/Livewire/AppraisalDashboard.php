<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\AppraisalTemplate;
use App\Models\GoalTemplate;
use App\Models\EmployeeGoal;
use Illuminate\Support\Facades\Auth;

class AppraisalDashboard extends Component
{
    public $activeTemplate;
    public $userAppraisals;
    public $pendingApprovals;
    public $activeGoalTemplate;
    public $userGoals;
    
    public function mount()
    {
        $this->activeTemplate = AppraisalTemplate::where('is_active', true)->first();
        $this->activeGoalTemplate = GoalTemplate::where('is_active', true)
            ->where('is_published', true)
            ->first();
        $this->loadUserData();
    }

    public function loadUserData()
    {
        $user = Auth::user();
        
        // Get user's own appraisals
        $this->userAppraisals = Appraisal::where('user_id', $user->id)
            ->with(['template', 'manager', 'hr', 'ceo'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user's goal submissions
        $this->userGoals = EmployeeGoal::where('user_id', $user->id)
            ->with(['goalTemplate'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get pending approvals based on role
        $this->pendingApprovals = collect();
        
        if ($user->isManager()) {
            $this->pendingApprovals = Appraisal::where('manager_id', $user->id)
                ->where('status', 'submitted')
                ->with(['user', 'template'])
                ->orderBy('updated_at', 'desc')
                ->get();
        } elseif ($user->isCEO()) {
            $this->pendingApprovals = Appraisal::whereIn('status', ['ceo_review', 'ceo_final_review'])
                ->with(['user', 'manager', 'template'])
                ->orderBy('updated_at', 'desc')
                ->get();
        } elseif ($user->isHR()) {
            $this->pendingApprovals = Appraisal::where('status', 'hr_review')
                ->with(['user', 'manager', 'template'])
                ->get();
        }
    }

    public function createAppraisal()
    {
        if (!$this->activeTemplate) {
            session()->flash('error', 'No active appraisal template available.');
            return;
        }

        $user = Auth::user();
        
        // Check if user already has any appraisal for this template
        $existingAppraisal = Appraisal::where('user_id', $user->id)
            ->where('template_id', $this->activeTemplate->id)
            ->first();

        if ($existingAppraisal) {
            // If there's a draft, continue editing it
            if ($existingAppraisal->status === 'draft') {
                return redirect()->route('appraisals.show', $existingAppraisal->id);
            } else {
                // If it's submitted or in any other status, view it in read-only mode
                return redirect()->route('appraisals.view', $existingAppraisal->id);
            }
        }

        // Create a new appraisal only if none exists for this template
        $appraisal = Appraisal::create([
            'user_id' => $user->id,
            'template_id' => $this->activeTemplate->id,
            'manager_id' => $user->manager_id,
            'status' => 'draft',
        ]);

        session()->flash('message', 'New appraisal created successfully!');
        return redirect()->route('appraisals.show', $appraisal->id);
    }

    public function accessGoalForm()
    {
        if (!$this->activeGoalTemplate) {
            session()->flash('error', 'No active OKR template available.');
            return;
        }

        if (!$this->activeGoalTemplate->isAvailableForSubmission()) {
            session()->flash('error', 'OKR submission period has ended.');
            return;
        }

        return redirect()->route('goals.form', $this->activeGoalTemplate->id);
    }

    public function render()
    {
        return view('livewire.appraisal-dashboard');
    }
}