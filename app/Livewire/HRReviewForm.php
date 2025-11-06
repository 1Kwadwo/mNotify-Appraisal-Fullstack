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
        \Log::info('HRReviewForm mount', [
            'appraisal_id' => $this->appraisal->id,
            'current_status' => $this->appraisal->status,
            'user_role' => Auth::user()->role
        ]);
        
        if ($this->appraisal->status !== 'hr_review') {
            \Log::warning('Appraisal not ready for HR review', [
                'appraisal_id' => $this->appraisal->id,
                'current_status' => $this->appraisal->status,
                'expected_status' => 'hr_review'
            ]);
            abort(403, 'This appraisal is not ready for HR review. Current status: ' . $this->appraisal->status);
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
        try {
            \Log::info('HR Approval button clicked', ['user_id' => Auth::id(), 'appraisal_id' => $this->appraisal->id]);
            
            // Validate all required fields for approval
            $this->validate([
                'hrComments' => 'required|string|min:20',
                'hrOverallRating' => 'required|integer|min:1|max:5',
                'finalRecommendation' => 'required|string',
                'salaryIncrease' => 'nullable|numeric|min:0|max:100',
                'trainingBudgetApproved' => 'nullable|numeric|min:0',
            ]);
            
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
            
            // Prepare review data
            $reviewData = [
                'hr_comments' => $this->hrComments,
                'hr_overall_rating' => $this->hrOverallRating,
                'final_recommendation' => $this->finalRecommendation,
                'salary_increase_percentage' => $this->salaryIncrease,
                'promotion_recommendation' => $this->promotionRecommendation,
                'performance_improvement_plan' => $this->performanceImprovement,
                'training_budget_approved' => $this->trainingBudgetApproved,
                'total_score' => $finalScores['hr_final_score'],
                'hr_id' => Auth::id(),
            ];
            
            // Use the new workflow service to handle HR review completion with email notifications
            $result = \App\Services\AppraisalWorkflowService::handleHRReviewCompletion($this->appraisal, $reviewData);
            
            if ($result['success']) {
                \Log::info('HR Approval completed successfully', ['appraisal_id' => $this->appraisal->id]);
                session()->flash('message', $result['message']);
            } else {
                session()->flash('error', $result['message']);
            }
            
            return redirect()->route('dashboard');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('HR Approval validation failed', [
                'errors' => $e->errors(),
                'appraisal_id' => $this->appraisal->id,
                'user_id' => Auth::id()
            ]);
            throw $e; // Re-throw validation exceptions to show errors
            
        } catch (\Exception $e) {
            \Log::error('HR Approval failed', [
                'error' => $e->getMessage(),
                'appraisal_id' => $this->appraisal->id,
                'user_id' => Auth::id()
            ]);
            
            session()->flash('error', 'Failed to approve appraisal: ' . $e->getMessage());
        }
    }

    public function sendBackToManager()
    {
        try {
            \Log::info('Send Back to Manager button clicked', ['user_id' => Auth::id(), 'appraisal_id' => $this->appraisal->id]);
            
            $this->validate([
                'hrComments' => 'required|string|min:10'
            ]);
            
            // Update appraisal status and send notifications
            $updateData = [
                'hr_comments' => $this->hrComments,
                'returned_by_hr_id' => Auth::id(),
                'returned_at' => now()
            ];
            
            $success = \App\Services\AppraisalWorkflowService::updateAppraisalStatus($this->appraisal, 'submitted', $updateData);
            
            if ($success) {
                \Log::info('Send Back to Manager completed successfully', ['appraisal_id' => $this->appraisal->id]);
                session()->flash('message', 'Appraisal sent back to manager for revision.');
            } else {
                session()->flash('error', 'Failed to send back to manager. Please try again.');
            }
            
            return redirect()->route('dashboard');
            
        } catch (\Exception $e) {
            \Log::error('Send Back to Manager failed', [
                'error' => $e->getMessage(),
                'appraisal_id' => $this->appraisal->id,
                'user_id' => Auth::id()
            ]);
            
            session()->flash('error', 'Failed to send back to manager: ' . $e->getMessage());
        }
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
        
        // Don't update scores here, just calculate them
        // The total_score will be updated in the main update call
        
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

    public function testButton()
    {
        \Log::info('Test button clicked successfully', ['user_id' => Auth::id()]);
        session()->flash('message', 'Test button works! Buttons are functional.');
    }

    public function render()
    {
        return view('livewire.h-r-review-form');
    }
}