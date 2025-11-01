<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Services\AppraisalSectionConfigService;
use App\Services\AppraisalValidationService;
use App\Services\AppraisalDataService;
use Illuminate\Support\Facades\Auth;

class AppraisalForm extends Component
{
    public $appraisal;
    public $currentSection = 'part-a';
    public $isManager = false;
    public $isReadOnly = false;

    // Section data
    public $kpiData = [];
    public $competencyData = [];
    public $trainingData = [];
    public $managerialData = [];
    public $goalsData = [];

    // UI state
    public $sectionErrors = [];
    public $showValidationSummary = false;
    public $autoSaveStatus = 'saved';
    public $isProcessing = false;

    protected $listeners = [
        'sectionUpdated' => 'handleSectionUpdate',
        'addRowToSection' => 'handleAddRow',
        'removeRowFromSection' => 'handleRemoveRow',
        'triggerParentAutoSave' => 'autoSave'
    ];

    // Auto-save when data changes
    public function updated($propertyName)
    {
        // Don't auto-save if form is read-only
        if ($this->isReadOnly) {
            return;
        }
        
        // Auto-save when any data property is updated
        if (str_starts_with($propertyName, 'kpiData') || 
            str_starts_with($propertyName, 'competencyData') || 
            str_starts_with($propertyName, 'trainingData') || 
            str_starts_with($propertyName, 'managerialData') ||
            str_starts_with($propertyName, 'goalsData')) {
            
            $this->autoSave();
        }
    }

    public function mount($appraisalId)
    {
        $this->appraisal = Appraisal::with(['kpis', 'competencies', 'trainingNeeds', 'managerialSkills', 'user', 'returnedByManager'])->findOrFail($appraisalId);
        
        // Check permissions
        if ($this->appraisal->user_id !== Auth::id() && !Auth::user()->isManager() && !Auth::user()->isHR() && !Auth::user()->isCEO()) {
            abort(403, 'Unauthorized access to this appraisal.');
        }
        
        $this->isManager = $this->appraisal->user->isManager() || $this->appraisal->user->isCEO();
        
        // Determine if form should be read-only
        $this->isReadOnly = !$this->appraisal->isEditableByEmployee() || 
                           ($this->appraisal->user_id === Auth::id() && !$this->appraisal->isEditableByEmployee());
        
        $this->loadData();
    }

    public function loadData()
    {
        // Refresh the appraisal to get latest data
        $this->appraisal->refresh();
        $this->appraisal->load(['kpis', 'competencies', 'trainingNeeds', 'managerialSkills']);
        
        $data = AppraisalDataService::loadAppraisalData($this->appraisal);
        $this->kpiData = $data['kpiData'];
        $this->competencyData = $data['competencyData'];
        $this->trainingData = $data['trainingData'];
        $this->managerialData = $data['managerialData'];
        
        // Load employee goals for this appraisal period
        $this->loadEmployeeGoals();
        
        // Debug logging
        \Log::info('Loaded appraisal data', [
            'appraisal_id' => $this->appraisal->id,
            'kpi_count' => count($this->kpiData),
            'competency_count' => count($this->competencyData),
            'training_count' => count($this->trainingData),
            'managerial_count' => count($this->managerialData),
            'kpi_sample' => $this->kpiData[0] ?? null,
        ]);
    }

    // Section management
    public function switchSection($section)
    {
        $this->currentSection = $section;
    }

    // Row management
    public function addKpiRow()
    {
        $this->kpiData[] = ['objective' => '', 'key_results' => '', 'assessment_of_performance' => '', 'weightage' => '', 'rating' => ''];
    }

    public function removeKpiRow($index)
    {
        if (count($this->kpiData) > 1) {
            unset($this->kpiData[$index]);
            $this->kpiData = array_values($this->kpiData);
        }
    }

    public function addCompetencyRow()
    {
        $this->competencyData[] = ['competency_name' => '', 'description' => '', 'self_assessment' => '', 'weightage' => '', 'rating' => ''];
    }

    public function removeCompetencyRow($index)
    {
        if (count($this->competencyData) > 1) {
            unset($this->competencyData[$index]);
            $this->competencyData = array_values($this->competencyData);
        }
    }

    public function addTrainingRow()
    {
        $this->trainingData[] = ['skill_area' => '', 'current_level' => '', 'target_level' => '', 'priority' => 'Medium', 'deadline' => ''];
    }

    public function removeTrainingRow($index)
    {
        if (count($this->trainingData) > 1) {
            unset($this->trainingData[$index]);
            $this->trainingData = array_values($this->trainingData);
        }
    }

    public function addManagerialRow()
    {
        if ($this->isManager) {
            $this->managerialData[] = ['skill' => '', 'description' => '', 'self_assessment' => '', 'weightage' => '', 'rating' => ''];
        }
    }

    public function removeManagerialRow($index)
    {
        if ($this->isManager && count($this->managerialData) > 1) {
            unset($this->managerialData[$index]);
            $this->managerialData = array_values($this->managerialData);
        }
    }

    // Event handlers
    public function handleSectionUpdate($sectionType, $rows)
    {
        switch ($sectionType) {
            case 'kpi':
                $this->kpiData = $rows;
                break;
            case 'competency':
                $this->competencyData = $rows;
                break;
            case 'training':
                $this->trainingData = $rows;
                break;
            case 'managerial':
                $this->managerialData = $rows;
                break;
        }
    }

    public function handleAddRow($sectionType)
    {
        match($sectionType) {
            'kpi' => $this->addKpiRow(),
            'competency' => $this->addCompetencyRow(),
            'training' => $this->addTrainingRow(),
            'managerial' => $this->addManagerialRow(),
        };
    }

    public function handleRemoveRow($sectionType, $index)
    {
        match($sectionType) {
            'kpi' => $this->removeKpiRow($index),
            'competency' => $this->removeCompetencyRow($index),
            'training' => $this->removeTrainingRow($index),
            'managerial' => $this->removeManagerialRow($index),
        };
    }

    // Validation
    public function runValidation()
    {
        $this->showValidationSummary = true;
        $errors = AppraisalValidationService::validateAllSections(
            $this->kpiData,
            $this->competencyData,
            $this->trainingData,
            $this->managerialData,
            $this->isManager
        );
        
        $this->sectionErrors = $errors;
        
        if (empty($errors)) {
            session()->flash('message', 'Validation passed! All sections are complete and properly filled.');
        } else {
            $errorCount = array_sum(array_map('count', $errors));
            session()->flash('error', "Found {$errorCount} validation error(s). Please review the highlighted fields and error messages.");
        }
    }

    public function validateFormForSubmission()
    {
        $this->showValidationSummary = true;
        $allErrors = AppraisalValidationService::validateAllSections(
            $this->kpiData,
            $this->competencyData,
            $this->trainingData,
            $this->managerialData,
            $this->isManager
        );
        
        if (!empty($allErrors)) {
            $errorMessages = [];
            foreach ($allErrors as $sectionTitle => $sectionErrors) {
                $errorMessages[] = "<strong>{$sectionTitle}:</strong><br>• " . implode('<br>• ', $sectionErrors);
            }
            
            session()->flash('error', 'Please fix the following validation errors before submitting:<br><br>' . implode('<br><br>', $errorMessages));
            return false;
        }
        
        return true;
    }

    // Save operations
    public function autoSave()
    {
        // Don't auto-save if form is read-only
        if ($this->isReadOnly || $this->isProcessing || $this->autoSaveStatus === 'saving') {
            return;
        }
        
        $this->autoSaveStatus = 'saving';
        $this->isProcessing = true;
        
        try {
            AppraisalDataService::saveAllData(
                $this->appraisal,
                $this->kpiData,
                $this->competencyData,
                $this->trainingData,
                $this->managerialData,
                $this->goalsData,
                $this->isManager
            );
            $this->autoSaveStatus = 'saved';
        } catch (\Exception $e) {
            $this->autoSaveStatus = 'error';
            \Log::error('Auto-save failed: ' . $e->getMessage(), [
                'exception' => $e,
                'appraisal_id' => $this->appraisal->id
            ]);
        } finally {
            $this->isProcessing = false;
        }
    }

    public function saveDraft()
    {
        // Check if form is read-only
        if ($this->isReadOnly) {
            session()->flash('error', 'This appraisal cannot be edited at this time.');
            return;
        }
        
        try {
            AppraisalDataService::saveAllData(
                $this->appraisal,
                $this->kpiData,
                $this->competencyData,
                $this->trainingData,
                $this->managerialData,
                $this->goalsData,
                $this->isManager
            );
            $this->appraisal->update(['status' => 'draft']);
            
            // Reload data to ensure consistency
            $this->loadData();
            
            session()->flash('message', 'Draft saved successfully!');
            $this->autoSaveStatus = 'saved';
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to save draft. Please try again.');
            $this->autoSaveStatus = 'error';
            \Log::error('Save draft failed: ' . $e->getMessage(), [
                'exception' => $e,
                'appraisal_id' => $this->appraisal->id
            ]);
        }
    }

    public function submitAppraisal()
    {
        // Check if form is read-only
        if ($this->isReadOnly) {
            session()->flash('error', 'This appraisal cannot be edited or submitted at this time.');
            return;
        }
        
        if (!$this->validateFormForSubmission()) {
            return;
        }

        try {
            AppraisalDataService::saveAllData(
                $this->appraisal,
                $this->kpiData,
                $this->competencyData,
                $this->trainingData,
                $this->managerialData,
                $this->goalsData,
                $this->isManager
            );
            
            AppraisalDataService::calculateScores(
                $this->appraisal,
                $this->kpiData,
                $this->competencyData,
                $this->managerialData,
                $this->isManager
            );
            
            $this->appraisal->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'is_editable_by_employee' => false // Lock the form after submission
            ]);
            
            // Update read-only status
            $this->isReadOnly = true;
            
            // Send notifications
            \App\Services\NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'submitted');
            
            session()->flash('message', 'Appraisal submitted successfully! Your manager will be notified for review.');
            return redirect()->route('dashboard');
            
        } catch (\Exception $e) {
            \Log::error('Appraisal submission failed: ' . $e->getMessage(), [
                'appraisal_id' => $this->appraisal->id,
                'exception' => $e
            ]);
            
            session()->flash('error', 'Failed to submit appraisal. Please try again.');
        }
    }

    // Computed properties
    public function getKpiWeightageTotalProperty()
    {
        $filteredData = array_filter($this->kpiData, fn($row) => !empty($row['objective']));
        $weightages = array_column($filteredData, 'weightage');
        return array_sum(array_map(fn($w) => is_numeric($w) ? (float)$w : 0, $weightages));
    }

    public function getCompetencyWeightageTotalProperty()
    {
        $filteredData = array_filter($this->competencyData, fn($row) => !empty($row['competency_name']));
        $weightages = array_column($filteredData, 'weightage');
        return array_sum(array_map(fn($w) => is_numeric($w) ? (float)$w : 0, $weightages));
    }

    public function getManagerialWeightageTotalProperty()
    {
        $filteredData = array_filter($this->managerialData, fn($row) => !empty($row['skill']));
        $weightages = array_column($filteredData, 'weightage');
        return array_sum(array_map(fn($w) => is_numeric($w) ? (float)$w : 0, $weightages));
    }

    // Section configuration helpers
    public function getSectionConfig($sectionType)
    {
        $data = match($sectionType) {
            'kpi', 'part-a' => $this->kpiData,
            'competency', 'part-b' => $this->competencyData,
            'training', 'part-c' => $this->trainingData,
            'managerial', 'part-d' => $this->managerialData,
            default => []
        };

        return AppraisalSectionConfigService::getSectionConfig($sectionType, $data, $this->isManager);
    }

    public function getSectionCompletionStatus($sectionType)
    {
        $config = $this->getSectionConfig($sectionType);
        if (!$config) return ['complete' => false, 'progress' => 0];

        $keyField = AppraisalSectionConfigService::getSectionKeyField($sectionType);
        $data = $config['data'];
        
        $hasData = count(array_filter($data, fn($row) => !empty($row[$keyField]))) > 0;
        
        if (!$hasData) {
            return ['complete' => false, 'progress' => 0];
        }

        // Calculate progress based on filled required fields
        $totalRequiredFields = 0;
        $filledRequiredFields = 0;
        
        foreach ($data as $row) {
            if (!empty($row[$keyField])) {
                foreach ($config['columns'] as $column) {
                    if ($column['required']) {
                        $totalRequiredFields++;
                        if (!empty($row[$column['key']] ?? '')) {
                            $filledRequiredFields++;
                        }
                    }
                }
            }
        }
        
        $progress = $totalRequiredFields > 0 ? round(($filledRequiredFields / $totalRequiredFields) * 100) : 0;
        
        return [
            'complete' => $progress >= 100,
            'progress' => $progress
        ];
    }

    public function getOverallProgress()
    {
        $sections = ['kpi', 'competency', 'training'];
        if ($this->isManager) {
            $sections[] = 'managerial';
        }

        $totalProgress = 0;
        $sectionCount = count($sections);

        foreach ($sections as $sectionType) {
            $status = $this->getSectionCompletionStatus($sectionType);
            $totalProgress += $status['progress'];
        }

        return $sectionCount > 0 ? round($totalProgress / $sectionCount) : 0;
    }

    public function isReadyForSubmission()
    {
        // Check if all required sections have data and proper weightages
        $kpiReady = $this->kpiWeightageTotal == 100 && $this->hasValidKpiData();
        $competencyReady = $this->competencyWeightageTotal == 100 && $this->hasValidCompetencyData();
        
        if ($this->isManager) {
            $managerialReady = $this->managerialWeightageTotal == 100 && $this->hasValidManagerialData();
            return $kpiReady && $competencyReady && $managerialReady;
        }
        
        return $kpiReady && $competencyReady;
    }

    private function hasValidKpiData()
    {
        foreach ($this->kpiData as $row) {
            if (!empty($row['objective']) && empty($row['rating'])) {
                return false;
            }
        }
        return true;
    }

    private function hasValidCompetencyData()
    {
        foreach ($this->competencyData as $row) {
            if (!empty($row['competency_name']) && empty($row['rating'])) {
                return false;
            }
        }
        return true;
    }

    private function hasValidManagerialData()
    {
        foreach ($this->managerialData as $row) {
            if (!empty($row['skill']) && empty($row['rating'])) {
                return false;
            }
        }
        return true;
    }

    public function getValidationErrorsForSection($sectionType)
    {
        return $this->sectionErrors[$sectionType] ?? [];
    }

    public function debugData()
    {
        \Log::info('Debug appraisal data', [
            'appraisal_id' => $this->appraisal->id,
            'status' => $this->appraisal->status,
            'kpis_in_db' => $this->appraisal->kpis->count(),
            'competencies_in_db' => $this->appraisal->competencies->count(),
            'training_in_db' => $this->appraisal->trainingNeeds->count(),
            'managerial_in_db' => $this->appraisal->managerialSkills->count(),
            'kpi_data_loaded' => count($this->kpiData),
            'competency_data_loaded' => count($this->competencyData),
            'training_data_loaded' => count($this->trainingData),
            'managerial_data_loaded' => count($this->managerialData),
            'sample_kpi' => $this->kpiData[0] ?? 'none',
            'sample_competency' => $this->competencyData[0] ?? 'none',
        ]);
        
        session()->flash('message', 'Debug data logged. Check the logs for details.');
    }

    /**
     * Load employee goals for the appraisal period
     */
    private function loadEmployeeGoals()
    {
        // Find the most recent submitted goals for this employee
        $employeeGoal = \App\Models\EmployeeGoal::with('goalItems')
            ->where('user_id', $this->appraisal->user_id)
            ->where('status', 'submitted')
            ->latest('submitted_at')
            ->first();

        if ($employeeGoal) {
            $this->goalsData = $employeeGoal->goalItems->map(function ($goal) {
                return [
                    'id' => $goal->id,
                    'title' => $goal->title,
                    'description' => $goal->description,
                    'success_criteria' => $goal->success_criteria,
                    'category' => $goal->category,
                    'priority' => $goal->priority,
                    'target_date' => $goal->target_date ? $goal->target_date->format('Y-m-d') : null,
                    'weightage' => $goal->weightage,
                    // Achievement tracking fields
                    'achievement_status' => $goal->achievement_status ?? 'pending',
                    'achievement_percentage' => $goal->achievement_percentage ?? 0,
                    'achievement_comments' => $goal->achievement_comments ?? '',
                    'self_rating' => $goal->self_rating ?? 0,
                    'achievement_evidence' => $goal->achievement_evidence ?? '',
                ];
            })->toArray();
        } else {
            $this->goalsData = [];
        }
    }

    /**
     * Get goals section completion status
     */
    public function getGoalsCompletionStatus()
    {
        if (empty($this->goalsData)) {
            return ['progress' => 0, 'completed' => 0, 'total' => 0];
        }

        $total = count($this->goalsData);
        $completed = 0;

        foreach ($this->goalsData as $goal) {
            // Consider a goal complete if it has status, percentage, rating, and comments
            if (!empty($goal['achievement_status']) && 
                $goal['achievement_status'] !== 'pending' &&
                !empty($goal['achievement_comments']) &&
                $goal['self_rating'] > 0) {
                $completed++;
            }
        }

        $progress = $total > 0 ? round(($completed / $total) * 100) : 0;

        return [
            'progress' => $progress,
            'completed' => $completed,
            'total' => $total
        ];
    }

    /**
     * Get the current workflow status message
     */
    public function getWorkflowStatusMessage()
    {
        if ($this->appraisal->status === 'submitted' && !$this->appraisal->is_editable_by_employee) {
            return 'This appraisal has been submitted and is under review by your manager.';
        }
        
        if ($this->appraisal->status === 'returned' && $this->appraisal->is_editable_by_employee) {
            $returnedBy = $this->appraisal->returnedByManager ? $this->appraisal->returnedByManager->name : 'your manager';
            return "This appraisal has been returned by {$returnedBy} for revision. Please review the feedback and resubmit.";
        }
        
        if ($this->appraisal->status === 'under_review') {
            return 'This appraisal is currently under review.';
        }
        
        if ($this->appraisal->status === 'completed') {
            return 'This appraisal has been completed and finalized.';
        }
        
        return null;
    }

    /**
     * Check if the current user can edit this appraisal
     */
    public function canEdit()
    {
        // Only the employee can edit their own appraisal
        if ($this->appraisal->user_id !== Auth::id()) {
            return false;
        }
        
        // Check if it's editable based on workflow status
        return $this->appraisal->isEditableByEmployee();
    }

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClass()
    {
        return match($this->appraisal->status) {
            'draft' => 'bg-gray-100 text-gray-800',
            'submitted' => 'bg-blue-100 text-blue-800',
            'under_review' => 'bg-yellow-100 text-yellow-800',
            'returned' => 'bg-orange-100 text-orange-800',
            'completed' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Get human-readable status text
     */
    public function getStatusText()
    {
        return match($this->appraisal->status) {
            'draft' => 'Draft',
            'submitted' => 'Submitted',
            'under_review' => 'Under Review',
            'returned' => 'Returned for Revision',
            'completed' => 'Completed',
            default => ucfirst($this->appraisal->status)
        };
    }

    public function render()
    {
        return view('livewire.appraisal-form');
    }
}