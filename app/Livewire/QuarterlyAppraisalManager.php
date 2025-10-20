<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\AppraisalTemplate;
use App\Models\Appraisal;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class QuarterlyAppraisalManager extends Component
{
    public $currentQuarter;
    public $currentYear;
    
    public function mount()
    {
        try {
            $this->currentQuarter = $this->getCurrentQuarter();
            $this->currentYear = Carbon::now()->year;
        } catch (\Exception $e) {
            Log::error('Error in QuarterlyAppraisalManager mount: ' . $e->getMessage());
            $this->currentQuarter = 'Q1';
            $this->currentYear = Carbon::now()->year;
        }
    }

    public function getAvailableTemplatesProperty()
    {
        try {
            return AppraisalTemplate::orderBy('created_at', 'desc')->get();
        } catch (\Exception $e) {
            Log::error('Error loading available templates: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function getQuarterlyHistoryProperty()
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return collect([]);
            }

            return Appraisal::where('user_id', $user->id)
                ->with(['template'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->filter(function($appraisal) {
                    return $appraisal->template !== null;
                })
                ->groupBy(function($appraisal) {
                    return $appraisal->template->period ?? 'Unknown';
                });
        } catch (\Exception $e) {
            Log::error('Error loading quarterly history: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function getCurrentQuarter()
    {
        $month = Carbon::now()->month;
        
        if ($month >= 1 && $month <= 3) return 'Q1';
        if ($month >= 4 && $month <= 6) return 'Q2';
        if ($month >= 7 && $month <= 9) return 'Q3';
        return 'Q4';
    }

    public function getQuarterStatus($templatePeriod)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return ['status' => 'not_started', 'color' => 'gray', 'text' => 'Not Started'];
            }

            $appraisal = Appraisal::where('user_id', $user->id)
                ->whereHas('template', function($query) use ($templatePeriod) {
                    $query->where('period', $templatePeriod);
                })
                ->first();

            if (!$appraisal) {
                return ['status' => 'not_started', 'color' => 'gray', 'text' => 'Not Started'];
            }

            $statusMap = [
                'draft' => ['status' => 'in_progress', 'color' => 'yellow', 'text' => 'In Progress'],
                'submitted' => ['status' => 'submitted', 'color' => 'blue', 'text' => 'Submitted'],
                'manager_review' => ['status' => 'under_review', 'color' => 'purple', 'text' => 'Manager Review'],
                'hr_review' => ['status' => 'hr_review', 'color' => 'orange', 'text' => 'HR Review'],
                'ceo_review' => ['status' => 'ceo_review', 'color' => 'indigo', 'text' => 'CEO Review'],
                'completed' => ['status' => 'completed', 'color' => 'green', 'text' => 'CEO Approved'],
            ];

            return $statusMap[$appraisal->status] ?? ['status' => 'unknown', 'color' => 'gray', 'text' => 'Unknown'];
        } catch (\Exception $e) {
            \Log::error('Error in getQuarterStatus: ' . $e->getMessage());
            return ['status' => 'error', 'color' => 'red', 'text' => 'Error'];
        }
    }

    public function createQuarterlyAppraisal($templateId)
    {
        $user = Auth::user();
        $template = AppraisalTemplate::findOrFail($templateId);
        
        // Check if user already has an appraisal for this quarter
        $existingAppraisal = Appraisal::where('user_id', $user->id)
            ->where('template_id', $templateId)
            ->first();

        if ($existingAppraisal) {
            return redirect()->route('appraisals.show', $existingAppraisal->id);
        }

        // Create new quarterly appraisal
        $appraisal = Appraisal::create([
            'user_id' => $user->id,
            'template_id' => $templateId,
            'manager_id' => $user->manager_id,
            'status' => 'draft',
        ]);

        session()->flash('message', "Started {$template->period} appraisal successfully!");
        return redirect()->route('appraisals.show', $appraisal->id);
    }

    public function render()
    {
        return view('livewire.quarterly-appraisal-manager', [
            'availableTemplates' => $this->availableTemplates,
            'quarterlyHistory' => $this->quarterlyHistory,
        ]);
    }
}