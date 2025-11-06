<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use App\Models\ManagerialSkill;
use Illuminate\Support\Facades\Auth;

class ManagerReviewForm extends Component
{
    public $appraisal;
    public $managerComments = '';
    public $overallRating = '';
    public $kpiRatings = [];
    public $competencyRatings = [];
    public $managerialSkillRatings = [];
    public $recommendForPromotion = false;
    public $developmentRecommendations = '';
    
    protected $rules = [
        'managerComments' => 'required|string|min:20',
        'overallRating' => 'required|integer|min:1|max:5',
        'developmentRecommendations' => 'nullable|string',
    ];

    public function mount($appraisalId)
    {
        $this->appraisal = Appraisal::with(['kpis', 'competencies', 'trainingNeeds', 'managerialSkills', 'user', 'template'])
            ->findOrFail($appraisalId);
        
        // Debug information
        \Log::info('ManagerReviewForm Debug', [
            'appraisal_id' => $appraisalId,
            'appraisal_manager_id' => $this->appraisal->manager_id,
            'current_user_id' => Auth::id(),
            'current_user_name' => Auth::user()->name ?? 'Not logged in',
            'appraisal_status' => $this->appraisal->status,
            'employee_name' => $this->appraisal->user->name
        ]);
        
        // Check if user is the manager for this appraisal
        if ($this->appraisal->manager_id !== Auth::id()) {
            abort(403, 'You are not authorized to review this appraisal. Expected manager ID: ' . $this->appraisal->manager_id . ', Your ID: ' . Auth::id());
        }
        
        // Check if appraisal is in the right status
        if ($this->appraisal->status !== 'submitted') {
            abort(403, 'This appraisal is not ready for manager review. Current status: ' . $this->appraisal->status);
        }
        
        // Load existing manager data if any
        $this->managerComments = $this->appraisal->manager_comments ?? '';
        $this->overallRating = $this->appraisal->manager_overall_rating ?? '';
        $this->developmentRecommendations = $this->appraisal->development_recommendations ?? '';
        
        // Initialize ratings arrays
        foreach ($this->appraisal->kpis as $kpi) {
            $this->kpiRatings[$kpi->id] = $kpi->manager_rating ?? '';
        }
        
        foreach ($this->appraisal->competencies as $competency) {
            $this->competencyRatings[$competency->id] = $competency->manager_rating ?? '';
        }
        
        foreach ($this->appraisal->managerialSkills as $skill) {
            $this->managerialSkillRatings[$skill->id] = $skill->manager_rating ?? '';
        }
    }

    public function approveAppraisal()
    {
        $this->validate();
        
        // Update KPI manager ratings
        foreach ($this->kpiRatings as $kpiId => $rating) {
            if ($rating) {
                KPI::where('id', $kpiId)->update(['manager_rating' => $rating]);
            }
        }
        
        // Update Competency manager ratings
        foreach ($this->competencyRatings as $competencyId => $rating) {
            if ($rating) {
                Competency::where('id', $competencyId)->update(['manager_rating' => $rating]);
            }
        }
        
        // Update Managerial Skills manager ratings
        foreach ($this->managerialSkillRatings as $skillId => $rating) {
            if ($rating) {
                ManagerialSkill::where('id', $skillId)->update(['manager_rating' => $rating]);
            }
        }
        
        // Calculate weighted scores for manager review
        $managerScores = $this->calculateManagerWeightedScores();
        
        // Prepare review data
        $reviewData = [
            'manager_comments' => $this->managerComments,
            'manager_overall_rating' => $this->overallRating,
            'development_recommendations' => $this->developmentRecommendations,
            'recommend_for_promotion' => $this->recommendForPromotion,
            'manager_score' => $managerScores['overall_score'],
        ];
        
        // Use the new workflow service to handle manager review completion with email notifications
        $result = \App\Services\AppraisalWorkflowService::handleManagerReviewCompletion($this->appraisal, $reviewData);
        
        if ($result['success']) {
            session()->flash('message', $result['message']);
        } else {
            session()->flash('error', $result['message']);
        }
        
        return redirect()->route('dashboard');
    }

    public function sendBackToEmployee()
    {
        $this->validate([
            'managerComments' => 'required|string|min:10'
        ]);
        
        // Update appraisal status and send notifications
        $updateData = [
            'manager_comments' => $this->managerComments,
            'is_editable_by_employee' => true, // Allow employee to edit again
            'returned_by_manager_id' => Auth::id(),
            'returned_at' => now()
        ];
        
        $success = \App\Services\AppraisalWorkflowService::updateAppraisalStatus($this->appraisal, 'returned', $updateData);
        
        if ($success) {
            session()->flash('message', 'Appraisal sent back to employee for revision.');
        } else {
            session()->flash('error', 'Failed to send appraisal back to employee. Please try again.');
        }
        
        return redirect()->route('dashboard');
    }

    public function calculateManagerScore($items, $ratings)
    {
        $totalWeightedScore = 0;
        $totalWeight = 0;

        foreach ($items as $item) {
            $managerRating = $ratings[$item->id] ?? null;
            $weight = $item->weightage ?? $item->weight ?? 0;
            if ($managerRating && $weight) {
                $totalWeightedScore += ($managerRating * $weight);
                $totalWeight += $weight;
            }
        }

        return $totalWeight > 0 ? $totalWeightedScore / $totalWeight : 0;
    }

    public function calculateManagerWeightedScores()
    {
        $kpiScore = $this->calculateManagerScore($this->appraisal->kpis, $this->kpiRatings);
        $competencyScore = $this->calculateManagerScore($this->appraisal->competencies, $this->competencyRatings);
        $managerialScore = $this->calculateManagerScore($this->appraisal->managerialSkills, $this->managerialSkillRatings);
        
        // Calculate overall weighted average (assuming equal weight for each section)
        $sections = [];
        if ($kpiScore > 0) $sections[] = $kpiScore;
        if ($competencyScore > 0) $sections[] = $competencyScore;
        if ($managerialScore > 0) $sections[] = $managerialScore;
        
        $overallScore = count($sections) > 0 ? array_sum($sections) / count($sections) : 0;
        
        return [
            'kpi_score' => round($kpiScore, 2),
            'competency_score' => round($competencyScore, 2),
            'managerial_score' => round($managerialScore, 2),
            'overall_score' => round($overallScore, 2)
        ];
    }

    public function getKpiWeightageTotal()
    {
        return $this->appraisal->kpis->sum(function($kpi) {
            return $kpi->weightage ?? $kpi->weight ?? 0;
        });
    }

    public function getCompetencyWeightageTotal()
    {
        return $this->appraisal->competencies->sum(function($competency) {
            return $competency->weightage ?? $competency->weight ?? 0;
        });
    }

    public function getManagerialSkillWeightageTotal()
    {
        return $this->appraisal->managerialSkills->sum(function($skill) {
            return $skill->weightage ?? $skill->weight ?? 0;
        });
    }

    public function render()
    {
        return view('livewire.manager-review-form');
    }
}