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
    
    protected $rules = [
        'ceoComments' => 'nullable|string|max:1000',
    ];

    public function mount($appraisalId)
    {
        $this->appraisal = Appraisal::with(['kpis', 'competencies', 'trainingNeeds', 'user', 'manager', 'template'])
            ->findOrFail($appraisalId);
        
        // Check if user is CEO
        if (!Auth::user()->isCEO()) {
            abort(403, 'You are not authorized to perform CEO review.');
        }
        
        // Check if appraisal is ready for CEO review (comes from HR)
        if ($this->appraisal->status !== 'ceo_review') {
            abort(403, 'This appraisal is not ready for CEO review.');
        }
        
        // Load existing CEO comments if any
        $this->ceoComments = $this->appraisal->ceo_comments ?? '';
    }

    public function approveAppraisal()
    {
        $this->validate();
        
        // Calculate final total score
        $this->calculateFinalScore();
        
        // Update appraisal with CEO approval
        $this->appraisal->update([
            'ceo_comments' => $this->ceoComments,
            'status' => 'completed',
            'completed_at' => now(),
            'approved_by_ceo_at' => now(),
        ]);
        
        // Send notifications (you can implement email notifications here)
        $this->sendApprovalNotifications();
        
        session()->flash('message', 'Appraisal approved successfully! All parties have been notified.');
        return redirect()->route('dashboard');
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
        $submittedAppraisals = Appraisal::whereIn('status', ['submitted', 'manager_review', 'hr_review', 'ceo_review', 'completed'])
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