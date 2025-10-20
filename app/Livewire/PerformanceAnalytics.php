<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PerformanceAnalytics extends Component
{
    public $performanceHistory = [];
    public $averageScores = [];
    public $completionRate = 0;
    public $improvementAreas = [];
    public $strengths = [];

    public function mount()
    {
        $this->loadPerformanceData();
    }

    public function loadPerformanceData()
    {
        $user = Auth::user();
        
        // Get completed appraisals for performance history
        $completedAppraisals = Appraisal::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with(['template', 'kpis', 'competencies'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Performance history for chart
        $this->performanceHistory = $completedAppraisals->map(function ($appraisal) {
            return [
                'period' => $appraisal->template->period,
                'total_score' => $appraisal->total_score ?? 0,
                'kpi_score' => $appraisal->kpi_score ?? 0,
                'competency_score' => $appraisal->competency_score ?? 0,
                'date' => $appraisal->created_at->format('M Y'),
            ];
        })->toArray();

        // Calculate average scores
        if ($completedAppraisals->count() > 0) {
            $this->averageScores = [
                'overall' => $completedAppraisals->avg('total_score') ?? 0,
                'kpi' => $completedAppraisals->avg('kpi_score') ?? 0,
                'competency' => $completedAppraisals->avg('competency_score') ?? 0,
            ];
        }

        // Calculate completion rate
        $totalAppraisals = Appraisal::where('user_id', $user->id)->count();
        $this->completionRate = $totalAppraisals > 0 ? 
            ($completedAppraisals->count() / $totalAppraisals) * 100 : 0;

        // Analyze strengths and improvement areas
        $this->analyzePerformanceAreas($completedAppraisals);
    }

    private function analyzePerformanceAreas($appraisals)
    {
        $kpiPerformance = [];
        $competencyPerformance = [];

        foreach ($appraisals as $appraisal) {
            // Analyze KPIs
            foreach ($appraisal->kpis as $kpi) {
                if (!isset($kpiPerformance[$kpi->name])) {
                    $kpiPerformance[$kpi->name] = [];
                }
                $kpiPerformance[$kpi->name][] = $kpi->rating;
            }

            // Analyze Competencies
            foreach ($appraisal->competencies as $competency) {
                if (!isset($competencyPerformance[$competency->name])) {
                    $competencyPerformance[$competency->name] = [];
                }
                $competencyPerformance[$competency->name][] = $competency->rating;
            }
        }

        // Calculate averages and identify strengths/weaknesses
        $allPerformance = array_merge($kpiPerformance, $competencyPerformance);
        
        foreach ($allPerformance as $area => $ratings) {
            $average = array_sum($ratings) / count($ratings);
            
            if ($average >= 4.0) {
                $this->strengths[] = [
                    'area' => $area,
                    'score' => $average,
                    'type' => isset($kpiPerformance[$area]) ? 'KPI' : 'Competency'
                ];
            } elseif ($average <= 2.5) {
                $this->improvementAreas[] = [
                    'area' => $area,
                    'score' => $average,
                    'type' => isset($kpiPerformance[$area]) ? 'KPI' : 'Competency'
                ];
            }
        }

        // Sort by score
        usort($this->strengths, fn($a, $b) => $b['score'] <=> $a['score']);
        usort($this->improvementAreas, fn($a, $b) => $a['score'] <=> $b['score']);
    }

    public function render()
    {
        return view('livewire.performance-analytics');
    }
}