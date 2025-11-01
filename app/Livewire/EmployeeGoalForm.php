<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\GoalTemplate;
use App\Models\EmployeeGoal;
use App\Models\GoalItem;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EmployeeGoalForm extends Component
{
    public $goalTemplate;
    public $employeeGoal;
    public $goalItems = [];
    public $isReadOnly = false;
    public $validationErrors = [];

    protected $rules = [
        'goalItems.*.title' => 'required|string|max:255',
        'goalItems.*.description' => 'required|string|max:1000',
        'goalItems.*.success_criteria' => 'required|string|max:1000',
        'goalItems.*.priority' => 'required|in:High,Medium,Low',
        'goalItems.*.target_date' => 'nullable|date|after:today',
        'goalItems.*.category' => 'required|in:Performance,Development,Innovation,Leadership,Other',
        'goalItems.*.weightage' => 'nullable|numeric|min:0|max:100',
    ];

    public function mount($templateId)
    {
        $this->goalTemplate = GoalTemplate::findOrFail($templateId);
        
        // Check if template is available for submission
        if (!$this->goalTemplate->isAvailableForSubmission()) {
            if ($this->goalTemplate->isExpired()) {
                session()->flash('error', 'Goal submission deadline has passed.');
            } else {
                session()->flash('error', 'Goal template is not currently active.');
            }
            return redirect()->route('dashboard');
        }

        // Get or create employee goal
        $this->employeeGoal = EmployeeGoal::firstOrCreate([
            'goal_template_id' => $this->goalTemplate->id,
            'user_id' => Auth::id(),
        ]);

        // Check if already submitted (read-only mode)
        if ($this->employeeGoal->status === 'submitted') {
            $this->isReadOnly = true;
        }

        // Load existing goal items
        $this->loadGoalItems();
    }

    public function loadGoalItems()
    {
        $existingItems = $this->employeeGoal->goalItems;
        
        if ($existingItems->count() > 0) {
            $this->goalItems = $existingItems->map(function ($item) {
                // Check if target_date is a default draft date (30 days from creation)
                $targetDate = $item->target_date;
                $displayDate = '';
                
                // If not in read-only mode and this might be a default draft date, show as empty
                if (!$this->isReadOnly && $targetDate) {
                    $createdDate = $item->created_at;
                    $expectedDefaultDate = $createdDate->addDays(30)->format('Y-m-d');
                    
                    // If target_date matches the expected default, show as empty for editing
                    if ($targetDate->format('Y-m-d') !== $expectedDefaultDate) {
                        $displayDate = $targetDate->format('Y-m-d');
                    }
                } else if ($this->isReadOnly && $targetDate) {
                    // In read-only mode, always show the actual date
                    $displayDate = $targetDate->format('Y-m-d');
                }
                
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'description' => $item->description,
                    'success_criteria' => $item->success_criteria,
                    'priority' => $item->priority,
                    'target_date' => $displayDate,
                    'category' => $item->category,
                    'weightage' => $item->weightage,
                ];
            })->toArray();
        } else {
            // Start with one empty goal
            $this->addGoalItem();
        }
    }

    public function addGoalItem()
    {
        if ($this->isReadOnly) return;
        
        $this->goalItems[] = [
            'id' => null,
            'title' => '',
            'description' => '',
            'success_criteria' => '',
            'priority' => 'Medium',
            'target_date' => '',
            'category' => 'Performance',
            'weightage' => 0,
        ];
    }

    public function removeGoalItem($index)
    {
        if ($this->isReadOnly || count($this->goalItems) <= 1) return;
        
        // If item has ID, delete from database
        if (isset($this->goalItems[$index]['id']) && $this->goalItems[$index]['id']) {
            GoalItem::find($this->goalItems[$index]['id'])?->delete();
        }
        
        unset($this->goalItems[$index]);
        $this->goalItems = array_values($this->goalItems);
    }

    public function saveDraft()
    {
        if ($this->isReadOnly) return;
        
        // Skip validation for draft - allow partial completion
        
        // Save goal items and update IDs (allow partial data for drafts)
        foreach ($this->goalItems as $index => $itemData) {
            // Only save if there's at least a title
            if (!empty($itemData['title'])) {
                $data = [
                    'title' => $itemData['title'] ?: '',
                    'description' => $itemData['description'] ?: '',
                    'success_criteria' => $itemData['success_criteria'] ?: '',
                    'priority' => $itemData['priority'] ?: 'Medium',
                    'target_date' => $this->getTargetDateForDraft($itemData['target_date']),
                    'category' => $itemData['category'] ?: 'Performance',
                    'weightage' => is_numeric($itemData['weightage']) ? $itemData['weightage'] : 0,
                ];
                
                if ($itemData['id']) {
                    // Update existing
                    GoalItem::find($itemData['id'])->update($data);
                } else {
                    // Create new and update the array with the new ID
                    $newItem = $this->employeeGoal->goalItems()->create($data);
                    $this->goalItems[$index]['id'] = $newItem->id;
                }
            }
        }
        
        session()->flash('message', 'Goals saved as draft successfully!');
    }

    public function submitGoals()
    {
        if ($this->isReadOnly) return;
        
        // Validate for final submission - check for user-specified target dates
        $this->validationErrors = $this->validateForSubmission();
        if (!empty($this->validationErrors)) {
            $errorMessage = implode(' ', $this->validationErrors);
            session()->flash('error', $errorMessage);
            return;
        }
        
        // Use submission-specific validation rules (but skip target_date since we handle it above)
        $submissionRules = $this->getSubmissionRules();
        unset($submissionRules['goalItems.*.target_date']); // We already validated this above
        $this->validate($submissionRules);
        
        // Weightage is optional - no longer required to total 100%
        
        // Save all items first
        $this->saveDraft();
        
        // Submit to HR
        $this->employeeGoal->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);
        
        session()->flash('message', 'Goals submitted successfully! HR will review your goals.');
        return redirect()->route('dashboard');
    }

    /**
     * Get validation rules for final submission
     * 
     * @return array
     */
    private function getSubmissionRules()
    {
        return [
            'goalItems.*.title' => 'required|string|max:255',
            'goalItems.*.description' => 'required|string|max:1000',
            'goalItems.*.success_criteria' => 'required|string|max:1000',
            'goalItems.*.priority' => 'required|in:High,Medium,Low',
            'goalItems.*.target_date' => 'required|date|after:today',
            'goalItems.*.category' => 'required|in:Performance,Development,Innovation,Leadership,Other',
            'goalItems.*.weightage' => 'nullable|numeric|min:0|max:100',
        ];
    }

    /**
     * Validate goal items for final submission
     * Ensures target_date is not null and is user-specified (not system default)
     * 
     * @return array Array of validation error messages
     */
    private function validateForSubmission()
    {
        $errors = [];
        
        foreach ($this->goalItems as $index => $itemData) {
            $goalNumber = $index + 1;
            
            // Check if target_date is missing, empty, or null
            if (!isset($itemData['target_date']) || 
                is_null($itemData['target_date']) || 
                $itemData['target_date'] === '' || 
                trim($itemData['target_date']) === '') {
                $errors[] = "Goal {$goalNumber}: Target date is required for submission. Please specify when you plan to achieve this goal.";
                continue;
            }
            
            // Validate date format and ensure it's in the future
            try {
                // Use createFromFormat to be strict about date validation
                $date = \Carbon\Carbon::createFromFormat('Y-m-d', $itemData['target_date']);
                if (!$date || $date->format('Y-m-d') !== $itemData['target_date']) {
                    $errors[] = "Goal {$goalNumber}: Invalid date format. Please enter a valid date (YYYY-MM-DD).";
                    continue;
                }
                if ($date->isPast()) {
                    $errors[] = "Goal {$goalNumber}: Target date must be in the future.";
                    continue;
                }
            } catch (\Exception $e) {
                $errors[] = "Goal {$goalNumber}: Invalid date format. Please enter a valid date.";
                continue;
            }
        }
        
        return $errors;
    }

    /**
     * Get target date for draft save, setting default if empty
     * 
     * @param string|null $targetDate
     * @return string
     */
    private function getTargetDateForDraft($targetDate)
    {
        // If target_date is empty during draft save, set default date of 30 days from current date
        if (empty($targetDate)) {
            return now()->addDays(30)->format('Y-m-d');
        }
        
        return $targetDate;
    }

    public function getTotalWeightageProperty()
    {
        $weightages = array_column($this->goalItems, 'weightage');
        // Convert strings to numbers and filter out null/empty values
        $numericWeightages = array_map(function($value) {
            return is_numeric($value) ? (float)$value : 0;
        }, $weightages);
        
        return array_sum($numericWeightages);
    }

    public function render()
    {
        return view('livewire.employee-goal-form');
    }
}