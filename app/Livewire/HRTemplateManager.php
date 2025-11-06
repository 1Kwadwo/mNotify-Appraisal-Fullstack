<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\AppraisalTemplate;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HRTemplateManager extends Component
{
    public $templates = [];
    public $showCreateForm = false;
    
    // Form fields
    public $name = '';
    public $period = '';
    public $kpi_weight = 60;
    public $competency_weight = 40;
    public $is_active = false;
    
    protected $rules = [
        'name' => 'required|string|max:255',
        'period' => 'required|string|max:50',
        'kpi_weight' => 'required|numeric|min:0|max:100',
        'competency_weight' => 'required|numeric|min:0|max:100',
    ];

    public function mount()
    {
        if (!Auth::user()->isHR()) {
            abort(403, 'Access denied. HR role required.');
        }
        
        $this->loadTemplates();
        $this->generateCurrentQuarterDefaults();
    }

    public function loadTemplates()
    {
        $this->templates = AppraisalTemplate::orderBy('created_at', 'desc')->get();
    }

    public function generateCurrentQuarterDefaults()
    {
        $currentYear = Carbon::now()->year;
        $currentQuarter = $this->getCurrentQuarter();
        
        $this->name = "{$currentQuarter} {$currentYear} Performance Review";
        $this->period = "{$currentQuarter} {$currentYear}";
    }

    public function getCurrentQuarter()
    {
        $month = Carbon::now()->month;
        
        if ($month >= 1 && $month <= 3) return 'Q1';
        if ($month >= 4 && $month <= 6) return 'Q2';
        if ($month >= 7 && $month <= 9) return 'Q3';
        return 'Q4';
    }

    public function createTemplate()
    {
        $this->validate();
        
        // Ensure weights add up to 100%
        if ($this->kpi_weight + $this->competency_weight != 100) {
            session()->flash('error', 'KPI and Competency weights must add up to 100%');
            return;
        }
        
        // If setting as active, deactivate others
        if ($this->is_active) {
            AppraisalTemplate::where('is_active', true)->update(['is_active' => false]);
        }
        
        AppraisalTemplate::create([
            'name' => $this->name,
            'period' => $this->period,
            'kpi_weight' => $this->kpi_weight,
            'competency_weight' => $this->competency_weight,
            'is_active' => $this->is_active,
        ]);
        
        $this->reset(['name', 'period', 'kpi_weight', 'competency_weight', 'is_active']);
        $this->showCreateForm = false;
        $this->loadTemplates();
        $this->generateCurrentQuarterDefaults();
        
        session()->flash('message', 'Quarterly template created successfully!');
    }

    public function toggleActive($templateId)
    {
        // Deactivate all templates first
        AppraisalTemplate::where('is_active', true)->update(['is_active' => false]);
        
        // Activate the selected template
        AppraisalTemplate::findOrFail($templateId)->update(['is_active' => true]);
        
        $this->loadTemplates();
        session()->flash('message', 'Active template updated successfully!');
    }

    public function deactivateTemplate($templateId)
    {
        $template = AppraisalTemplate::findOrFail($templateId);
        $template->update(['is_active' => false]);
        
        $this->loadTemplates();
        session()->flash('message', "Template '{$template->name}' has been deactivated successfully!");
    }

    public function deleteTemplate($templateId)
    {
        $template = AppraisalTemplate::findOrFail($templateId);
        
        // Check if template has associated appraisals
        $appraisalCount = $template->appraisals()->count();
        if ($appraisalCount > 0) {
            session()->flash('error', "Cannot delete template '{$template->name}' because it has {$appraisalCount} existing appraisal(s). You can deactivate it instead to prevent new appraisals from being created.");
            return;
        }
        
        $templateName = $template->name;
        $template->delete();
        $this->loadTemplates();
        session()->flash('message', "Template '{$templateName}' deleted successfully!");
    }

    public function publishTemplate($templateId)
    {
        try {
            $template = AppraisalTemplate::findOrFail($templateId);
            
            if ($template->isPublished()) {
                session()->flash('error', "Template '{$template->name}' is already published!");
                return;
            }
            
            $message = "New performance appraisal template for {$template->period} is now available. Please complete your appraisal within 7 days.";
            
            if ($template->publish(Auth::user(), $message)) {
                $this->loadTemplates();
                session()->flash('message', "Template '{$template->name}' has been published successfully! All employees have been notified via email.");
            } else {
                session()->flash('error', "Failed to publish template '{$template->name}'. Please try again.");
            }
            
        } catch (\Exception $e) {
            session()->flash('error', "An error occurred while publishing the template: " . $e->getMessage());
        }
    }

    public function unpublishTemplate($templateId)
    {
        try {
            $template = AppraisalTemplate::findOrFail($templateId);
            
            if (!$template->isPublished()) {
                session()->flash('error', "Template '{$template->name}' is not published!");
                return;
            }
            
            if ($template->unpublish()) {
                $this->loadTemplates();
                session()->flash('message', "Template '{$template->name}' has been unpublished successfully!");
            } else {
                session()->flash('error', "Failed to unpublish template '{$template->name}'. Please try again.");
            }
            
        } catch (\Exception $e) {
            session()->flash('error', "An error occurred while unpublishing the template: " . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.h-r-template-manager');
    }
}