<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\AppraisalTemplate;
use App\Models\GoalTemplate;
use App\Models\EmployeeGoal;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ManagerDashboard extends Component
{
    public $activeTemplate;
    public $activeGoalTemplate;
    public $myAppraisals;
    public $myGoals;
    public $teamAppraisals;
    public $pendingReviews;
    public $teamStats;

    public function mount()
    {
        $this->activeTemplate = AppraisalTemplate::where('is_active', true)->first();
        $this->activeGoalTemplate = GoalTemplate::where('is_active', true)
            ->where('is_published', true)
            ->first();
        $this->loadManagerData();
    }

    public function loadManagerData()
    {
        $user = Auth::user();
        
        \Log::info('Manager Dashboard Loading Data', [
            'manager_id' => $user->id,
            'manager_name' => $user->name,
            'manager_email' => $user->email
        ]);
        
        // Get manager's own appraisals
        $this->myAppraisals = Appraisal::where('user_id', $user->id)
            ->with(['template'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get manager's own goals
        $this->myGoals = EmployeeGoal::where('user_id', $user->id)
            ->with(['goalTemplate'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get team members' appraisals that need manager review
        $this->pendingReviews = Appraisal::where('manager_id', $user->id)
            ->where('status', 'submitted')
            ->with(['user', 'template'])
            ->orderBy('updated_at', 'desc')
            ->get();

        \Log::info('Manager Dashboard Pending Reviews', [
            'manager_id' => $user->id,
            'pending_count' => $this->pendingReviews->count(),
            'pending_reviews' => $this->pendingReviews->map(function($review) {
                return [
                    'id' => $review->id,
                    'employee' => $review->user->name,
                    'status' => $review->status
                ];
            })
        ]);

        // Get all team appraisals (for overview)
        $this->teamAppraisals = Appraisal::where('manager_id', $user->id)
            ->with(['user', 'template'])
            ->orderBy('updated_at', 'desc')
            ->get();

        // Calculate team statistics
        $this->calculateTeamStats();
    }

    private function calculateTeamStats()
    {
        $user = Auth::user();
        
        // Get direct reports
        $teamMembers = User::where('manager_id', $user->id)->get();
        
        $this->teamStats = [
            'total_team_members' => $teamMembers->count(),
            'pending_reviews' => $this->pendingReviews->count(),
            'completed_appraisals' => $this->teamAppraisals->where('status', 'completed')->count(),
            'average_team_score' => $this->teamAppraisals->where('status', 'completed')->avg('total_score') ?? 0,
            'team_members' => $teamMembers->map(function($member) use ($user) {
                $latestAppraisal = $member->appraisals()->latest()->first();
                return [
                    'name' => $member->name,
                    'department' => $member->department,
                    'latest_score' => $latestAppraisal->total_score ?? null,
                    'latest_status' => $latestAppraisal->status ?? 'No appraisal',
                    'appraisal_id' => $latestAppraisal->id ?? null,
                    'needs_manager_review' => $latestAppraisal && $latestAppraisal->status === 'submitted' && $latestAppraisal->manager_id === $user->id,
                ];
            })
        ];
    }

    public function refreshData()
    {
        $this->loadManagerData();
        session()->flash('message', 'Dashboard refreshed successfully!');
    
    }

    public function createAppraisal()
    {
        if (!$this->activeTemplate) {
            session()->flash('error', 'No active appraisal template available.');
            return;
        }

        $user = Auth::user();
        
        // Check if manager already has an appraisal for this template
        $existingAppraisal = Appraisal::where('user_id', $user->id)
            ->where('template_id', $this->activeTemplate->id)
            ->first();

        if ($existingAppraisal) {
            return redirect()->route('appraisals.show', $existingAppraisal->id);
        }

        // Create new appraisal for manager
        $appraisal = Appraisal::create([
            'user_id' => $user->id,
            'template_id' => $this->activeTemplate->id,
            'manager_id' => $user->manager_id, // Manager's manager (could be CEO)
            'status' => 'draft',
        ]);

        return redirect()->route('appraisals.show', $appraisal->id);
    }

    public function createGoal()
    {
        if (!$this->activeGoalTemplate) {
            session()->flash('error', 'No active goal template available.');
            return;
        }

        $user = Auth::user();
        
        // Check if manager already has a goal for this template
        $existingGoal = EmployeeGoal::where('user_id', $user->id)
            ->where('goal_template_id', $this->activeGoalTemplate->id)
            ->first();

        if ($existingGoal) {
            return redirect()->route('goals.form', $this->activeGoalTemplate->id);
        }

        // Create new goal for manager
        $goal = EmployeeGoal::create([
            'user_id' => $user->id,
            'goal_template_id' => $this->activeGoalTemplate->id,
            'status' => 'draft',
        ]);

        return redirect()->route('goals.form', $this->activeGoalTemplate->id);
    }

    public function render()
    {
        return view('livewire.manager-dashboard');
    }
}