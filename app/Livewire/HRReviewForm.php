<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use App\Models\ManagerialSkill;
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
    public $auditTrail = [];
    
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
        if ($this->appraisal->status !== 'hr_review') {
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
        
        // Initialize audit trail
        $this->initializeAuditTrail();
    }

    public function approveAppraisal()
    {
        $this->validate();
        
        // Calculate final total score
        $finalScores = $this->calculateFinalScore();
        
        // Record audit trail for HR approval
        $this->recordAuditTrail('HR_FINAL_APPROVAL', [
            'hr_overall_rating' => $this->hrOverallRating,
            'final_recommendation' => $this->finalRecommendation,
            'salary_increase' => $this->salaryIncrease,
            'promotion_recommendation' => $this->promotionRecommendation,
            'performance_improvement' => $this->performanceImprovement,
            'training_budget_approved' => $this->trainingBudgetApproved,
            'final_scores' => $finalScores
        ]);
        
        // Update appraisal with HR final approval
        $this->appraisal->update([
            'hr_comments' => $this->hrComments,
            'hr_overall_rating' => $this->hrOverallRating,
            'final_recommendation' => $this->finalRecommendation,
            'salary_increase_percentage' => $this->salaryIncrease,
            'promotion_recommendation' => $this->promotionRecommendation,
            'performance_improvement_plan' => $this->performanceImprovement,
            'training_budget_approved' => $this->trainingBudgetApproved,
            'hr_final_score' => $finalScores['hr_final_score'],
            'status' => 'completed', // HR final approval
            'hr_id' => Auth::id(),
            'completed_at' => now()
        ]);
        
        session()->flash('message', 'Appraisal completed and finalized by HR!');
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
        // Calculate weighted scores based on manager ratings
        $kpiScore = $this->calculateSectionScore($this->appraisal->kpis, 'manager_rating');
        $competencyScore = $this->calculateSectionScore($this->appraisal->competencies, 'manager_rating');
        $managerialScore = $this->calculateSectionScore($this->appraisal->managerialSkills, 'manager_rating');
        
        // Check if this is a manager (has managerial skills)
        $isManager = $this->appraisal->managerialSkills->count() > 0;
        
        if ($isManager && $kpiScore > 0 && $competencyScore > 0 && $managerialScore > 0) {
            // Manager scoring: KPI 45%, Competency 30%, Managerial 25%
            $totalScore = ($kpiScore * 0.45) + ($competencyScore * 0.30) + ($managerialScore * 0.25);
        } elseif (!$isManager && $kpiScore > 0 && $competencyScore > 0) {
            // Employee scoring: KPI 60%, Competency 40%
            $totalScore = ($kpiScore * 0.6) + ($competencyScore * 0.4);
        } else {
            $totalScore = 0;
        }
        
        // HR can adjust the final score based on their overall rating
        $hrAdjustmentFactor = $this->hrOverallRating ? ($this->hrOverallRating / 5.0) : 1.0;
        $hrFinalScore = $totalScore * $hrAdjustmentFactor;
        
        $this->appraisal->update([
            'manager_score' => $totalScore,
            'hr_final_score' => $hrFinalScore,
            'total_score' => $hrFinalScore
        ]);
        
        return [
            'kpi_score' => round($kpiScore, 2),
            'competency_score' => round($competencyScore, 2),
            'managerial_score' => round($managerialScore, 2),
            'manager_total_score' => round($totalScore, 2),
            'hr_final_score' => round($hrFinalScore, 2)
        ];
    }

    private function calculateSectionScore($items, $ratingField)
    {
        $totalWeightedScore = 0;
        $totalWeight = 0;

        foreach ($items as $item) {
            $rating = $item->{$ratingField};
            $weight = $item->weightage ?? $item->weight ?? 0;
            
            if ($rating && $weight) {
                $totalWeightedScore += ($rating * $weight);
                $totalWeight += $weight;
            }
        }

        return $totalWeight > 0 ? $totalWeightedScore / $totalWeight : 0;
    }

    public function initializeAuditTrail()
    {
        $this->auditTrail = [
            [
                'timestamp' => $this->appraisal->created_at,
                'action' => 'APPRAISAL_CREATED',
                'user' => $this->appraisal->user->name,
                'details' => 'Employee started appraisal'
            ],
            [
                'timestamp' => $this->appraisal->submitted_at,
                'action' => 'EMPLOYEE_SUBMITTED',
                'user' => $this->appraisal->user->name,
                'details' => 'Employee submitted self-assessment'
            ]
        ];

        if ($this->appraisal->manager_comments) {
            $this->auditTrail[] = [
                'timestamp' => $this->appraisal->updated_at,
                'action' => 'MANAGER_REVIEWED',
                'user' => $this->appraisal->manager->name ?? 'Manager',
                'details' => 'Manager completed review and ratings'
            ];
        }
    }

    public function recordAuditTrail($action, $details = [])
    {
        $this->auditTrail[] = [
            'timestamp' => now(),
            'action' => $action,
            'user' => Auth::user()->name,
            'details' => $details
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