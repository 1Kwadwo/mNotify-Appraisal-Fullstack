<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\GoalTemplate;
use Illuminate\Support\Facades\Auth;

class HRGoalManager extends Component
{
    public $showCreateForm = false;
    public $name = '';
    public $period = '';
    public $description = '';
    public $instructions = '';
    public $start_date = '';
    public $deadline = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'period' => 'required|string|max:100',
        'description' => 'nullable|string|max:1000',
        'instructions' => 'nullable|string|max:2000',
        'start_date' => 'required|date|after_or_equal:today',
        'deadline' => 'required|date|after:start_date',
    ];

    public function mount()
    {
        if (!Auth::user()->isHR()) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function createGoalTemplate()
    {
        $this->validate();

        GoalTemplate::create([
            'name' => $this->name,
            'period' => $this->period,
            'description' => $this->description,
            'instructions' => $this->instructions,
            'start_date' => $this->start_date,
            'deadline' => $this->deadline,
            'is_active' => false,
            'is_published' => false,
        ]);

        $this->reset(['name', 'period', 'description', 'instructions', 'start_date', 'deadline']);
        $this->showCreateForm = false;
        
        session()->flash('message', 'OKR template created successfully!');
    }

    public function publishTemplate($templateId)
    {
        try {
            $template = GoalTemplate::find($templateId);
            if (!$template) {
                session()->flash('error', 'Template not found.');
                return;
            }
            
            // Deactivate other templates first
            GoalTemplate::where('id', '!=', $templateId)->update([
                'is_active' => false,
                'is_published' => false
            ]);
            
            $template->update([
                'is_active' => true,
                'is_published' => true,
            ]);

            session()->flash('message', "OKR template '{$template->name}' published and activated!");
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error publishing template: ' . $e->getMessage());
        }
    }

    public function deactivateTemplate($templateId)
    {
        $template = GoalTemplate::findOrFail($templateId);
        $template->update([
            'is_active' => false,
            'is_published' => false,
        ]);

        session()->flash('message', "OKR template '{$template->name}' deactivated!");
    }

    public function deleteTemplate($templateId)
    {
        $template = GoalTemplate::findOrFail($templateId);
        $template->delete();

        session()->flash('message', 'OKR template deleted successfully!');
    }
    


    public function render()
    {
        $templates = GoalTemplate::orderBy('created_at', 'desc')->get();
        
        return view('livewire.h-r-goal-manager', [
            'templates' => $templates
        ]);
    }
}