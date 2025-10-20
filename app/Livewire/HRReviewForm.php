<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use Illuminate\Support\Facades\Auth;

class HRReviewForm extends Component
{
    public $appraisal;
    public $hrComments = '';
    public $hrOverallRating = '';
    public $finalRecommendation = '';
    public $salaryIncrease = '';
    public $promotionRecommendation = false;
    public $performanceImprovement = false;
    public $trainingBudgetApproved = '';
    
    protected $rules = [
        'hrComments' => 'required|string|min:20',
        'hrOverallRating' => 'required|integer|min:1|max:5',
        'finalRecommendation' => 'required|string',
        'salaryIncrease' => 'nullable|numeric|min:0|max:100',
        'trainingBudgetApproved' => 'nullable|numeric|min:0',
    ];

    public function mount($appraisalId)
    {
        $this->appraisal = Appraisal::with([
            'kpis', 'competencies', 'trainingNeeds', 'managerialSkills',
            'user', 'manager', 'template'
        ])->findOrFail($appraisalId);
        
        // Check if user is HR
        if (!Auth::user()->isHR()) {
            abort(403, 'You are not authorized to review this appraisal.');
        }
        
        // Check if appraisal is in the right status
        if ($this->appraisal->status !== 'manager_review') {
            abort(403, 'This appraisal is not ready for HR review.');
        }
        
        // Load existing HR data if any
        $this->hrComments = $this->appraisal->hr_comments ?? '';
        $this->hrOverallRating = $this->appraisal->hr_overall_rating ?? '';
        $this->finalRecommendation = $this->appraisal->final_recommendation ?? '';
        $this->salaryIncrease = $this->appraisal->salary_increase_percentage ?? '';
        $this->promotionRecommendation = $this->appraisal->promotion_recommendation ?? false;
        $this->performanceImprovement = $this->appraisal->performance_improvement_plan ?? false;
        $this->trainingBudgetApproved = $this->appraisal->training_budget_approved ?? '';
    }

    public function approveAppraisal()
    {
        $this->validate();
        
        // Calculate final total score
        $this->calculateFinalScore();
        
        // Update appraisal with HR approval and send to CEO
        $this->appraisal->update([
            'hr_comments' => $this->hrComments,
            'hr_overall_rating' => $this->hrOverallRating,
            'final_recommendation' => $this->finalRecommendation,
            'salary_increase_percentage' => $this->salaryIncrease,
            'promotion_recommendation' => $this->promotionRecommendation,
            'performance_improvement_plan' => $this->performanceImprovement,
            'training_budget_approved' => $this->trainingBudgetApproved,
            'status' => 'ceo_review', // Send to CEO for final approval
            'hr_id' => Auth::id()
        ]);
        
        session()->flash('message', 'Appraisal approved and sent to CEO for final approval!');
        return redirect()->route('dashboard');
    }

    public function sendBackToManager()
    {
        $this->validate([
            'hrComments' => 'required|string|min:10'
        ]);
        
        $this->appraisal->update([
            'hr_comments' => $this->hrComments,
            'status' => 'submitted' // Send back to manager for revision
        ]);
        
        session()->flash('message', 'Appraisal sent back to manager for revision.');
        return redirect()->route('dashboard');
    }

    private function calculateFinalScore()
    {
        $kpiScore = $this->appraisal->kpi_score;
        $competencyScore = $this->appraisal->competency_score;
        $managerialScore = $this->appraisal->managerial_score;
        
        // Check if this is a manager (has managerial skills)
        $isManager = $this->appraisal->user->isManager() || $this->appraisal->user->isCEO();
        
        if ($isManager && $kpiScore && $competencyScore && $managerialScore) {
            // Manager scoring: KPI 45%, Competency 30%, Managerial 25%
            $totalScore = ($kpiScore * 0.45) + ($competencyScore * 0.30) + ($managerialScore * 0.25);
        } elseif (!$isManager && $kpiScore && $competencyScore) {
            // Employee scoring: KPI 60%, Competency 40%
            $totalScore = ($kpiScore * 0.6) + ($competencyScore * 0.4);
        } else {
            $totalScore = 0;
        }
        
        $this->appraisal->update(['total_score' => $totalScore]);
    }

    public function getPerformanceLevel()
    {
        $score = $this->appraisal->total_score ?? 0;
        
        if ($score >= 4.5) return ['level' => 'Outstanding', 'color' => 'green'];
        if ($score >= 4.0) return ['level' => 'Exceeds Expectations', 'color' => 'blue'];
        if ($score >= 3.0) return ['level' => 'Meets Expectations', 'color' => 'yellow'];
        if ($score >= 2.0) return ['level' => 'Below Expectations', 'color' => 'orange'];
        return ['level' => 'Poor Performance', 'color' => 'red'];
    }

    public function render()
    {
        return view('livewire.h-r-review-form');
    }
}