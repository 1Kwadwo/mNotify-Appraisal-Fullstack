<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\GoalTemplate;
use App\Models\EmployeeGoal;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HRGoalSubmissions extends Component
{
    public $goalTemplate;
    public $selectedGoal = null;
    public $showGoalDetails = false;
    // Simplified - HR only views goals

    public function mount($templateId)
    {
        if (!Auth::user()->isHR()) {
            abort(403, 'Unauthorized access.');
        }

        $this->goalTemplate = GoalTemplate::with(['employeeGoals.user', 'employeeGoals.goalItems'])
            ->findOrFail($templateId);
    }

    public function viewGoalDetails($goalId)
    {
        $this->selectedGoal = EmployeeGoal::with(['user', 'goalItems'])
            ->findOrFail($goalId);
        $this->showGoalDetails = true;
    }

    public function closeGoalDetails()
    {
        $this->selectedGoal = null;
        $this->showGoalDetails = false;
    }

    // HR can only view goals - no approval/revision needed

    public function render()
    {
        // HR sees all submitted OKRs (OKRs go directly to HR, not through CEO workflow)
        $submittedGoals = $this->goalTemplate->employeeGoals()
            ->with(['user', 'goalItems'])
            ->where('status', 'submitted')
            ->orderBy('submitted_at', 'desc')
            ->get();

        $draftGoals = $this->goalTemplate->employeeGoals()
            ->with(['user', 'goalItems'])
            ->where('status', 'draft')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('livewire.h-r-goal-submissions', [
            'submittedGoals' => $submittedGoals,
            'draftGoals' => $draftGoals,
        ]);
    }
}