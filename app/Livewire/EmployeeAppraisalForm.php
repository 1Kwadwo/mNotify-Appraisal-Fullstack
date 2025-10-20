<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\KPI;
use App\Models\AppraisalTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EmployeeAppraisalForm extends Component
{
    public $period;
    public $kpis = [];
    public $user_id;
    public $manager_id;
    public $hr_id;
    public $comments;

    public function mount()
    {
        // Initialize user data
        $this->user_id = Auth::id();
        $user = Auth::user();
        $this->manager_id = $user->manager_id;
        
        // Get active template
        $activeTemplate = AppraisalTemplate::where('is_active', true)->first();
        if ($activeTemplate) {
            $this->period = $activeTemplate->name . ' - ' . $activeTemplate->period;
        } else {
            $this->period = 'Performance Appraisal - ' . now()->format('Y');
        }
        
        // Start with one empty KPI row
        $this->kpis = [
            ['objective' => '', 'key_results' => '', 'assessment_of_performance' => '', 'weight' => '', 'rating' => '']
        ];
    }

    public function addKpi()
    {
        $this->kpis[] = ['objective' => '', 'key_results' => '', 'assessment_of_performance' => '', 'weight' => '', 'rating' => ''];
    }

    public function removeKpi($index)
    {
        unset($this->kpis[$index]);
        $this->kpis = array_values($this->kpis); // reindex array
    }

    public function saveAppraisal()
    {
        try {
            $this->validate([
                'kpis.*.objective' => 'required|string',
                'kpis.*.key_results' => 'required|string',
                'kpis.*.weight' => 'required|numeric|min:0|max:100',
                'kpis.*.rating' => 'nullable|numeric|min:0|max:5',
            ]);

            // Get active template
            $activeTemplate = AppraisalTemplate::where('is_active', true)->first();
            if (!$activeTemplate) {
                session()->flash('error', 'No active appraisal template found. Please contact HR.');
                return;
            }

            // Check if user already has an appraisal for this template
            $existingAppraisal = Appraisal::where('user_id', $this->user_id)
                ->where('template_id', $activeTemplate->id)
                ->first();

            if ($existingAppraisal) {
                session()->flash('error', 'You already have an appraisal for this period.');
                return redirect()->route('appraisals.show', $existingAppraisal->id);
            }

            $appraisal = Appraisal::create([
                'user_id' => $this->user_id,
                'template_id' => $activeTemplate->id,
                'manager_id' => $this->manager_id,
                'status' => 'draft',
            ]);

            foreach ($this->kpis as $kpi) {
                KPI::create([
                    'appraisal_id' => $appraisal->id,
                    'name' => $kpi['objective'], // For backward compatibility
                    'objective' => $kpi['objective'],
                    'key_results' => $kpi['key_results'],
                    'assessment_of_performance' => $kpi['assessment_of_performance'],
                    'weight' => $kpi['weight'],
                    'weightage' => $kpi['weight'], // For new system
                    'rating' => $kpi['rating'] ?? null,
                ]);
            }

            session()->flash('success', 'Appraisal created successfully!');
            return redirect()->route('appraisals.show', $appraisal->id);

        } catch (\Exception $e) {
            Log::error('Error saving appraisal: ' . $e->getMessage());
            session()->flash('error', 'Something went wrong while saving the appraisal.');
        }
    }

    public function render()
    {
        return view('livewire.employee-appraisal-form');
    }
}