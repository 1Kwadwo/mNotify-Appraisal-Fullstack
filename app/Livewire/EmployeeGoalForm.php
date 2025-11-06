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
        'goalItems.*.weightage' => 'nullable|numeric|min:0|max:100',
    ];

    public function mount($templateId)
    {
        $this->goalTemplate = GoalTemplate::findOrFail($templateId);
        
        // Check if template is available for submission
        if (!$this->goalTemplate->isAvailableForSubmission()) {
            if ($this->goalTemplate->isExpired()) {
                session()->flash('error', 'OKR (Objectives and Key Results) submission deadline has passed.');
            } else {
                session()->flash('error', 'OKR (Objectives and Key Results) template is not currently active.');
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
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'description' => $item->description,
                    'success_criteria' => $item->success_criteria,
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
        
        session()->flash('message', 'OKR (Objectives and Key Results) saved as draft successfully!');
    }

    public function submitGoals()
    {
        if ($this->isReadOnly) return;
        
        // Validate for final submission
        $this->validate($this->getSubmissionRules());
        
        // Weightage is optional - no longer required to total 100%
        
        // Save all items first
        $this->saveDraft();
        
        // OKR workflow: All users submit directly to HR (different from appraisal workflow)
        $user = Auth::user();
        $status = 'submitted';
        $message = 'OKR (Objectives and Key Results) submitted successfully! HR will review your OKR.';
        
        // All roles (employee, manager, CEO, HR) submit OKRs directly to HR
        // OKRs don't follow the same approval chain as appraisals
        
        $this->employeeGoal->update([
            'status' => $status,
            'submitted_at' => now(),
        ]);
        
        session()->flash('message', $message);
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
            'goalItems.*.weightage' => 'nullable|numeric|min:0|max:100',
        ];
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