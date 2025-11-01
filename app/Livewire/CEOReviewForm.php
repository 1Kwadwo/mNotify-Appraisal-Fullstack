<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class CEOReviewForm extends Component
{
    public $appraisal;
    public $ceoComments = '';
    public $strategicNotes = '';
    public $ceoOverallRating = '';
    public $performanceRecommendation = '';
    
    // CEO ratings for each section
    public $ceoKpiRatings = [];
    public $ceoCompetencyRatings = [];
    public $ceoManagerialRatings = [];
    
    protected $rules = [
        'ceoComments' => 'required|string|max:2000',
        'strategicNotes' => 'nullable|string|max:1000',
        'ceoOverallRating' => 'required|integer|between:1,5',
        'performanceRecommendation' => 'required|string',
        'ceoKpiRatings.*' => 'nullable|integer|between:1,5',
        'ceoCompetencyRatings.*' => 'nullable|integer|between:1,5',
        'ceoManagerialRatings.*' => 'nullable|integer|between:1,5',
    ];

    public function mount($appraisalId)
    {
        $this->appraisal = Appraisal::with(['kpis', 'competencies', 'trainingNeeds', 'managerialSkills', 'user', 'manager', 'template'])
            ->findOrFail($appraisalId);
        
        // Check if user is CEO
        if (!Auth::user()->isCEO()) {
            abort(403, 'You are not authorized to perform CEO review.');
        }
        
        // Check if appraisal is ready for CEO review (comes from Manager)
        if ($this->appraisal->status !== 'ceo_review') {
            abort(403, 'This appraisal is not ready for CEO review.');
        }
        
        // Load existing CEO data if any
        $this->ceoComments = $this->appraisal->ceo_comments ?? '';
        $this->strategicNotes = $this->appraisal->strategic_notes ?? '';
        $this->ceoOverallRating = $this->appraisal->ceo_overall_rating ?? '';
        $this->performanceRecommendation = $this->appraisal->performance_recommendation ?? '';
        
        // Initialize CEO ratings arrays
        foreach ($this->appraisal->kpis as $kpi) {
            $this->ceoKpiRatings[$kpi->id] = $kpi->ceo_rating ?? '';
        }
        
        foreach ($this->appraisal->competencies as $competency) {
            $this->ceoCompetencyRatings[$competency->id] = $competency->ceo_rating ?? '';
        }
        
        foreach ($this->appraisal->managerialSkills as $skill) {
            $this->ceoManagerialRatings[$skill->id] = $skill->ceo_rating ?? '';
        }
    }

    public function saveDraft()
    {
        try {
            // Save CEO ratings and comments without validation
            $this->saveCEORatings();
            
            $this->appraisal->update([
                'ceo_comments' => $this->ceoComments,
                'strategic_notes' => $this->strategicNotes,
                'ceo_overall_rating' => $this->ceoOverallRating ?: null,
                'performance_recommendation' => $this->performanceRecommendation ?: null,
            ]);
            
            session()->flash('message', 'CEO review draft saved successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to save draft. Please try again.');
            \Log::error('CEO review draft save failed: ' . $e->getMessage());
        }
    }

    public function approveAndForward()
    {
        $this->validate();
        
        // Save all CEO ratings
        $this->saveCEORatings();
        
        // Calculate final total score
        $this->calculateFinalScore();
        
        // Check if this is a manager's own appraisal
        $isManagerAppraisal = $this->appraisal->user->isManager() || $this->appraisal->user->isCEO();
        
        if ($isManagerAppraisal) {
            // For managers: CEO approval is final
            $this->appraisal->update([
                'ceo_comments' => $this->ceoComments,
                'strategic_notes' => $this->strategicNotes,
                'ceo_overall_rating' => $this->ceoOverallRating,
                'performance_recommendation' => $this->performanceRecommendation,
                'status' => 'completed', // Final approval for managers
                'approved_by_ceo_at' => now(),
                'completed_at' => now(),
            ]);
            
            // Send completion notifications
            $this->sendApprovalNotifications();
            
            session()->flash('message', 'Manager appraisal approved and completed by CEO.');
        } else {
            // For regular employees: Send to HR for final review
            $this->appraisal->update([
                'ceo_comments' => $this->ceoComments,
                'strategic_notes' => $this->strategicNotes,
                'ceo_overall_rating' => $this->ceoOverallRating,
                'performance_recommendation' => $this->performanceRecommendation,
                'status' => 'hr_review', // Send to HR for final review
                'approved_by_ceo_at' => now(),
            ]);
            
            session()->flash('message', 'Employee appraisal reviewed and forwarded to HR for final approval.');
        }
        
        return redirect()->route('dashboard');
    }

    private function saveCEORatings()
    {
        // Save CEO ratings for KPIs
        foreach ($this->ceoKpiRatings as $kpiId => $rating) {
            if (!empty($rating)) {
                $this->appraisal->kpis()->where('id', $kpiId)->update(['ceo_rating' => $rating]);
            }
        }
        
        // Save CEO ratings for Competencies
        foreach ($this->ceoCompetencyRatings as $competencyId => $rating) {
            if (!empty($rating)) {
                $this->appraisal->competencies()->where('id', $competencyId)->update(['ceo_rating' => $rating]);
            }
        }
        
        // Save CEO ratings for Managerial Skills
        foreach ($this->ceoManagerialRatings as $skillId => $rating) {
            if (!empty($rating)) {
                $this->appraisal->managerialSkills()->where('id', $skillId)->update(['ceo_rating' => $rating]);
            }
        }
    }

    private function calculateFinalScore()
    {
        $kpiScore = 0;
        $competencyScore = 0;
        $totalKpiWeight = 0;
        $totalCompetencyWeight = 0;

        // Calculate KPI weighted average
        foreach ($this->appraisal->kpis as $kpi) {
            if ($kpi->manager_rating && $kpi->weight) {
                $kpiScore += ($kpi->manager_rating * $kpi->weight);
                $totalKpiWeight += $kpi->weight;
            }
        }

        // Calculate Competency weighted average
        foreach ($this->appraisal->competencies as $competency) {
            if ($competency->manager_rating && $competency->weight) {
                $competencyScore += ($competency->manager_rating * $competency->weight);
                $totalCompetencyWeight += $competency->weight;
            }
        }

        // Calculate final weighted score
        $kpiAverage = $totalKpiWeight > 0 ? $kpiScore / $totalKpiWeight : 0;
        $competencyAverage = $totalCompetencyWeight > 0 ? $competencyScore / $totalCompetencyWeight : 0;
        
        // Use template weights (default: KPI 60%, Competency 40%)
        $kpiWeight = $this->appraisal->template->kpi_weight ?? 60;
        $competencyWeight = $this->appraisal->template->competency_weight ?? 40;
        
        $finalScore = (($kpiAverage * $kpiWeight) + ($competencyAverage * $competencyWeight)) / 100;
        
        $this->appraisal->update(['total_score' => $finalScore]);
    }

    private function sendApprovalNotifications()
    {
        // Send notification to the specific employee whose appraisal was approved
        NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'completed');
        
        // Send notification to all employees who have submitted appraisals that CEO has approved appraisals
        $this->sendBulkCEOApprovalNotifications();
        
        // Send notification to the manager
        if ($this->appraisal->manager_id) {
            \App\Models\Notification::createForUser(
                $this->appraisal->manager_id,
                'info',
                'Appraisal Approved by CEO',
                "The performance appraisal for {$this->appraisal->user->name} has been approved by CEO.",
                [
                    'action_url' => route('appraisals.show', $this->appraisal->id),
                    'action_text' => 'View Appraisal',
                    'priority' => 'medium'
                ]
            );
        }
    }
    
    private function sendBulkCEOApprovalNotifications()
    {
        // Get all employees who have submitted appraisals (excluding the current one being approved)
        $submittedAppraisals = Appraisal::whereIn('status', ['submitted', 'hr_review', 'completed'])
            ->where('id', '!=', $this->appraisal->id)
            ->with('user')
            ->get();
        
        foreach ($submittedAppraisals as $appraisal) {
            \App\Models\Notification::createForUser(
                $appraisal->user_id,
                'success',
                'CEO Appraisal Review Update',
                'The CEO has completed reviewing performance appraisals. Your appraisal process is progressing as scheduled.',
                [
                    'action_url' => route('dashboard'),
                    'action_text' => 'View Dashboard',
                    'priority' => 'medium'
                ]
            );
        }
    }

    public function render()
    {
        return view('livewire.c-e-o-review-form');
    }
}