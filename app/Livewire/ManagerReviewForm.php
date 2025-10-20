<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use Illuminate\Support\Facades\Auth;

class ManagerReviewForm extends Component
{
    public $appraisal;
    public $managerComments = '';
    public $overallRating = '';
    public $kpiRatings = [];
    public $competencyRatings = [];
    public $recommendForPromotion = false;
    public $developmentRecommendations = '';
    
    protected $rules = [
        'managerComments' => 'required|string|min:20',
        'overallRating' => 'required|integer|min:1|max:5',
        'developmentRecommendations' => 'nullable|string',
    ];

    public function mount($appraisalId)
    {
        $this->appraisal = Appraisal::with(['kpis', 'competencies', 'trainingNeeds', 'user', 'template'])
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
        
        // Update appraisal with manager feedback
        $this->appraisal->update([
            'manager_comments' => $this->managerComments,
            'manager_overall_rating' => $this->overallRating,
            'development_recommendations' => $this->developmentRecommendations,
            'recommend_for_promotion' => $this->recommendForPromotion,
            'status' => 'manager_review' // Send to HR for review
        ]);
        
        session()->flash('message', 'Appraisal approved and sent to HR for review.');
        return redirect()->route('dashboard');
    }

    public function sendBackToEmployee()
    {
        $this->validate([
            'managerComments' => 'required|string|min:10'
        ]);
        
        $this->appraisal->update([
            'manager_comments' => $this->managerComments,
            'status' => 'draft'
        ]);
        
        session()->flash('message', 'Appraisal sent back to employee for revision.');
        return redirect()->route('dashboard');
    }

    public function calculateManagerScore($items, $ratings)
    {
        $totalWeightedScore = 0;
        $totalWeight = 0;

        foreach ($items as $item) {
            $managerRating = $ratings[$item->id] ?? null;
            if ($managerRating && $item->weight) {
                $totalWeightedScore += ($managerRating * $item->weight);
                $totalWeight += $item->weight;
            }
        }

        return $totalWeight > 0 ? $totalWeightedScore / $totalWeight : 0;
    }

    public function render()
    {
        return view('livewire.manager-review-form');
    }
}