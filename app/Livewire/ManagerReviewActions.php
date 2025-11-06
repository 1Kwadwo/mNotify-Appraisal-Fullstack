<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use Illuminate\Support\Facades\Auth;

class ManagerReviewActions extends Component
{
    public $appraisal;
    public $showReturnModal = false;
    public $returnReason = '';

    public function mount(Appraisal $appraisal)
    {
        $this->appraisal = $appraisal;
        
        // Check if user is authorized to manage this appraisal
        if (!Auth::user()->isManager() && !Auth::user()->isHR() && !Auth::user()->isCEO()) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function openReturnModal()
    {
        $this->showReturnModal = true;
        $this->returnReason = '';
    }

    public function closeReturnModal()
    {
        $this->showReturnModal = false;
        $this->returnReason = '';
    }

    public function returnToEmployee()
    {
        $this->validate([
            'returnReason' => 'required|string|min:10|max:1000'
        ], [
            'returnReason.required' => 'Please provide a reason for returning this appraisal.',
            'returnReason.min' => 'Please provide a more detailed reason (at least 10 characters).',
            'returnReason.max' => 'Reason is too long (maximum 1000 characters).'
        ]);

        try {
            $this->appraisal->update([
                'status' => 'returned',
                'is_editable_by_employee' => true,
                'returned_to_employee_at' => now(),
                'return_reason' => $this->returnReason,
                'returned_by_manager_id' => Auth::id()
            ]);

            // Send notification to employee
            \App\Services\NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'returned');

            session()->flash('message', 'Appraisal has been returned to the employee for revision.');
            $this->closeReturnModal();
            
            // Emit event to refresh parent component
            $this->dispatch('appraisalStatusUpdated');
            
        } catch (\Exception $e) {
            \Log::error('Failed to return appraisal: ' . $e->getMessage(), [
                'appraisal_id' => $this->appraisal->id,
                'manager_id' => Auth::id(),
                'exception' => $e
            ]);
            
            session()->flash('error', 'Failed to return appraisal. Please try again.');
        }
    }

    public function approveAppraisal()
    {
        try {
            $this->appraisal->update([
                'status' => 'under_review',
                'is_editable_by_employee' => false
            ]);

            // Send notification
            \App\Services\NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'approved_by_manager');

            session()->flash('message', 'Appraisal has been approved and moved to the next review stage.');
            
            // Emit event to refresh parent component
            $this->dispatch('appraisalStatusUpdated');
            
        } catch (\Exception $e) {
            \Log::error('Failed to approve appraisal: ' . $e->getMessage(), [
                'appraisal_id' => $this->appraisal->id,
                'manager_id' => Auth::id(),
                'exception' => $e
            ]);
            
            session()->flash('error', 'Failed to approve appraisal. Please try again.');
        }
    }

    public function canReturnAppraisal()
    {
        // Check if appraisal can be returned and user has manager/HR/CEO role
        $hasPermission = $this->appraisal->canBeReturned() && 
                        (Auth::user()->isManager() || Auth::user()->isHR() || Auth::user()->isCEO());
        
        // Prevent managers from returning their own appraisals
        $isOwnAppraisal = $this->appraisal->user_id === Auth::id();
        
        return $hasPermission && !$isOwnAppraisal;
    }

    public function canApproveAppraisal()
    {
        // Check if appraisal is in submitted status and user has manager/HR/CEO role
        $hasPermission = $this->appraisal->status === 'submitted' && 
                        (Auth::user()->isManager() || Auth::user()->isHR() || Auth::user()->isCEO());
        
        // Prevent managers from approving their own appraisals
        $isOwnAppraisal = $this->appraisal->user_id === Auth::id();
        
        return $hasPermission && !$isOwnAppraisal;
    }

    public function render()
    {
        return view('livewire.manager-review-actions');
    }
}