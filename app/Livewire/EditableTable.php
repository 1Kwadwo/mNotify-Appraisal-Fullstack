<?php

namespace App\Livewire;

use Livewire\Component;

class EditableTable extends Component
{
    public $sectionTitle;
    public $columns;
    public $rows = [];
    public $totalWeightage = 0;
    public $validationErrors = [];
    public $sectionType; // 'kpi', 'competency', 'training', 'managerial'
    public $autoSaveStatus = 'saved'; // 'saved', 'saving', 'error'
    public $lastSaved;
    public $isReadOnly = false;
    
    // Performance optimization: Loading states and progress indicators
    public $isLoading = false;
    public $loadingMessage = '';
    public $operationProgress = 0;
    public $showProgressBar = false;
    
    protected $listeners = ['refreshTable' => '$refresh', 'triggerAutoSave' => 'autoSave'];

    public function mount($sectionTitle, $columns, $rows = [], $sectionType = 'kpi', $isReadOnly = false)
    {
        $this->sectionTitle = $sectionTitle;
        $this->columns = $columns;
        $this->rows = $rows ?: [[]]; // Start with one empty row
        $this->sectionType = $sectionType;
        $this->isReadOnly = $isReadOnly;
        $this->calculateTotalWeightage();
        $this->lastSaved = now()->format('H:i:s');
    }

    // Performance optimization: Efficient row operations with loading states
    public function addRow()
    {
        if ($this->isReadOnly) {
            return;
        }
        
        $this->setLoadingState('Adding new row...', true);
        
        try {
            // Simple test - just add a row directly to this component's state
            $newRow = [];
            foreach ($this->columns as $key => $column) {
                $newRow[$key] = '';
            }
            $this->rows[] = $newRow;
            
            // Also dispatch event to parent component
            $this->dispatch('addRowToSection', $this->sectionType);
            
            // Simulate brief loading for better UX
            $this->operationProgress = 100;
            
        } finally {
            $this->clearLoadingState();
        }
    }

    public function removeRow($index)
    {
        if ($this->isReadOnly) {
            return;
        }
        
        if (count($this->rows) > 1) { // Keep at least one row
            $this->setLoadingState('Removing row...', true);
            
            try {
                // Remove from this component's state
                unset($this->rows[$index]);
                $this->rows = array_values($this->rows);
                
                // Recalculate weightage after row removal
                $this->calculateTotalWeightage();
                
                // Also dispatch event to parent component
                $this->dispatch('removeRowFromSection', $this->sectionType, $index);
                
                $this->operationProgress = 100;
                
            } finally {
                $this->clearLoadingState();
            }
        }
    }
    
    // Performance optimization: Loading state management
    private function setLoadingState($message, $showProgress = false)
    {
        $this->isLoading = true;
        $this->loadingMessage = $message;
        $this->showProgressBar = $showProgress;
        $this->operationProgress = 0;
    }
    
    private function clearLoadingState()
    {
        // Use a small delay to show the loading state briefly for better UX
        $this->dispatch('clearLoadingAfterDelay');
    }
    
    public function finishLoading()
    {
        $this->isLoading = false;
        $this->loadingMessage = '';
        $this->showProgressBar = false;
        $this->operationProgress = 0;
    }

    // Performance optimization: Debounced updates with efficient re-rendering
    protected $updatesQueue = [];
    protected $lastUpdateTime = null;
    
    public function updated($propertyName)
    {
        // Performance optimization: Batch updates to prevent excessive re-rendering
        $this->updatesQueue[] = [
            'property' => $propertyName,
            'timestamp' => microtime(true)
        ];
        
        // Handle updates to rows data
        if (str_starts_with($propertyName, 'rows.')) {
            // Extract row index and field from property name (e.g., "rows.0.weightage")
            $parts = explode('.', $propertyName);
            if (count($parts) >= 3) {
                $rowIndex = (int) $parts[1];
                $field = $parts[2];
                
                // Performance optimization: Only recalculate if weightage changed
                if ($field === 'weightage') {
                    $this->calculateTotalWeightage();
                }
                
                // Clear validation error for this field
                unset($this->validationErrors[$rowIndex][$field]);
                
                // Sync data with parent component
                $this->syncWithParent();
                
                // Performance optimization: Debounced auto-save
                $this->debouncedAutoSave();
            }
        }
    }
    
    public function syncWithParent()
    {
        // Dispatch event to parent component with updated data
        $this->dispatch('sectionUpdated', $this->sectionType, $this->rows);
    }
    
    // Performance optimization: Debounced auto-save to prevent excessive database calls
    protected function debouncedAutoSave()
    {
        $this->autoSaveStatus = 'saving';
        $this->lastUpdateTime = microtime(true);
        
        // Use JavaScript debouncing for better performance
        $this->dispatch('scheduleAutoSave');
    }
    


    public function calculateTotalWeightage()
    {
        $total = 0;
        foreach ($this->rows as $row) {
            if (isset($row['weightage']) && is_numeric($row['weightage'])) {
                $total += floatval($row['weightage']);
            }
        }
        $this->totalWeightage = $total;
    }

    public function validateSection()
    {
        $this->validationErrors = [];
        $isValid = true;

        foreach ($this->rows as $index => $row) {
            foreach ($this->columns as $key => $column) {
                if (($column['required'] ?? false) && empty($row[$key])) {
                    $this->validationErrors[$index][$key] = $column['label'] . ' is required';
                    $isValid = false;
                }

                // Validate weightage range
                if ($key === 'weightage' && !empty($row[$key])) {
                    $value = floatval($row[$key]);
                    if ($value < 0 || $value > 100) {
                        $this->validationErrors[$index][$key] = 'Weightage must be between 0 and 100';
                        $isValid = false;
                    }
                }

                // Validate rating range
                if ($key === 'rating' && !empty($row[$key])) {
                    $value = intval($row[$key]);
                    if ($value < 1 || $value > 5) {
                        $this->validationErrors[$index][$key] = 'Rating must be between 1 and 5';
                        $isValid = false;
                    }
                }
            }
        }

        return $isValid;
    }

    public function getWeightageStatus()
    {
        if ($this->sectionType === 'training') {
            return ['status' => 'success', 'message' => 'No weightage required'];
        }

        if ($this->totalWeightage == 100) {
            return ['status' => 'success', 'message' => 'Perfect! Total: 100%'];
        } elseif ($this->totalWeightage > 100) {
            return ['status' => 'error', 'message' => 'Over limit! Total: ' . $this->totalWeightage . '%'];
        } else {
            return ['status' => 'warning', 'message' => 'Under target. Total: ' . $this->totalWeightage . '%'];
        }
    }

    public function scheduleAutoSave()
    {
        // Use JavaScript to schedule auto-save after 2 seconds of inactivity
        $this->dispatch('scheduleAutoSave');
    }

    // Performance optimization: Efficient auto-save with minimal database calls
    public function autoSave()
    {
        try {
            // Performance optimization: Skip auto-save if no changes detected
            if ($this->lastUpdateTime && (microtime(true) - $this->lastUpdateTime) < 1.0) {
                return; // Skip if last update was less than 1 second ago
            }
            
            // Performance optimization: Light validation for auto-save
            $hasValidData = $this->hasValidDataForAutoSave();
            
            if ($hasValidData) {
                // Dispatch to parent component to save data
                $this->dispatch('autoSaveSection', $this->sectionType, $this->rows);
                
                $this->autoSaveStatus = 'saved';
                $this->lastSaved = now()->format('H:i:s');
                
                // Clear any previous error messages
                session()->forget('auto_save_error');
            } else {
                // Don't save empty or invalid data
                $this->autoSaveStatus = 'saved'; // Still show as saved to avoid confusion
            }
            
        } catch (\Exception $e) {
            $this->autoSaveStatus = 'error';
            session()->flash('auto_save_error', 'Auto-save failed. Please save manually.');
            \Log::error('EditableTable auto-save failed: ' . $e->getMessage());
        }
    }
    
    // Performance optimization: Quick validation check for auto-save
    private function hasValidDataForAutoSave()
    {
        foreach ($this->rows as $row) {
            foreach ($this->columns as $key => $column) {
                if (!empty($row[$key] ?? '')) {
                    return true; // Found at least one non-empty field
                }
            }
        }
        return false;
    }

    public function manualSave()
    {
        $this->autoSave();
        
        if ($this->autoSaveStatus === 'saved') {
            session()->flash('message', 'Section saved successfully!');
        }
    }

    public function getAutoSaveStatusMessage()
    {
        switch ($this->autoSaveStatus) {
            case 'saved':
                return "Last saved at {$this->lastSaved}";
            case 'saving':
                return 'Saving...';
            case 'error':
                return 'Save failed - please try again';
            default:
                return '';
        }
    }

    public function getAddRowMethod()
    {
        switch ($this->sectionType) {
            case 'kpi':
                return 'addKpiRow';
            case 'competency':
                return 'addCompetencyRow';
            case 'training':
                return 'addTrainingRow';
            case 'managerial':
                return 'addManagerialRow';
            default:
                return 'addKpiRow';
        }
    }

    public function getRemoveRowMethod()
    {
        switch ($this->sectionType) {
            case 'kpi':
                return 'removeKpiRow';
            case 'competency':
                return 'removeCompetencyRow';
            case 'training':
                return 'removeTrainingRow';
            case 'managerial':
                return 'removeManagerialRow';
            default:
                return 'removeKpiRow';
        }
    }

    public function addRowToParent()
    {
        // Dispatch event to parent component
        $this->dispatch('addRowToSection', $this->sectionType);
    }

    public function removeRowFromParent($index)
    {
        // Dispatch event to parent component
        $this->dispatch('removeRowFromSection', $this->sectionType, $index);
    }

    public function testMethod()
    {
        session()->flash('message', 'Test method called successfully!');
    }

    public function render()
    {
        return view('livewire.editable-table');
    }
}
