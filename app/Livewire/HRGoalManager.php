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
            
            if ($template->isPublished()) {
                session()->flash('error', "Template '{$template->name}' is already published!");
                return;
            }
            
            // Deactivate other templates first
            GoalTemplate::where('id', '!=', $templateId)->update([
                'is_active' => false,
                'is_published' => false
            ]);
            
            $message = "New goal/OKR template for {$template->period} is now available. Please set your goals within 7 days.";
            
            if ($template->publish(Auth::user(), $message)) {
                $template->update(['is_active' => true]); // Also activate it
                session()->flash('message', "OKR template '{$template->name}' published and activated! Notifications are being sent to all employees.");
                
                \Illuminate\Support\Facades\Log::info('OKR template published successfully', [
                    'template_id' => $template->id,
                    'template_name' => $template->name,
                    'published_by' => Auth::id()
                ]);
            } else {
                session()->flash('error', "Failed to publish template '{$template->name}'. Please check the logs for details.");
                
                \Illuminate\Support\Facades\Log::error('Failed to publish OKR template', [
                    'template_id' => $template->id,
                    'template_name' => $template->name,
                    'published_by' => Auth::id()
                ]);
            }
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error publishing template: ' . $e->getMessage());
            
            \Illuminate\Support\Facades\Log::error('Exception while publishing OKR template', [
                'template_id' => $templateId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    public function unpublishTemplate($templateId)
    {
        try {
            $template = GoalTemplate::findOrFail($templateId);
            
            if (!$template->isPublished()) {
                session()->flash('error', "Template '{$template->name}' is not published!");
                return;
            }
            
            if ($template->unpublish()) {
                session()->flash('message', "Template '{$template->name}' has been unpublished successfully!");
            } else {
                session()->flash('error', "Failed to unpublish template '{$template->name}'. Please try again.");
            }
            
        } catch (\Exception $e) {
            session()->flash('error', "An error occurred while unpublishing the template: " . $e->getMessage());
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