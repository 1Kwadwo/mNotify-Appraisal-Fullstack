<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\Competency;
use App\Services\PerformanceDataService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EmployeeCompetencyDetail extends Component
{
    public $employeeId;
    public $quarter;
    public $employee;
    public $competencyData = [];
    public $quarterAppraisals = [];
    public $competencies = [];
    public $competencyStats = [];
    public $loading = false;
    public $error = null;

    public function mount($employeeId, $quarter)
    {
        // Verify HR access
        if (!Auth::user() || Auth::user()->role !== 'hr') {
            abort(403, 'Access denied. HR role required.');
        }

        $this->employeeId = $employeeId;
        $this->quarter = $quarter;
        
        $this->loadEmployee();
        $this->loadCompetencyData();
    }

    public function loadEmployee()
    {
        $this->employee = User::find($this->employeeId);
        
        if (!$this->employee) {
            $this->error = 'Employee not found.';
            return;
        }
    }

    public function loadCompetencyData()
    {
        if (!$this->employee) {
            return;
        }

        $this->loading = true;
        
        try {
            // Parse quarter and get appraisals
            [$year, $quarterNum] = explode('-Q', $this->quarter);
            $quarterNum = (int) $quarterNum;
            
            $startMonth = ($quarterNum - 1) * 3 + 1;
            $endMonth = $quarterNum * 3;
            
            $startDate = Carbon::create($year, $startMonth, 1)->startOfMonth();
            $endDate = Carbon::create($year, $endMonth, 1)->endOfMonth();

            // Load appraisals for this quarter
            $this->quarterAppraisals = Appraisal::where('user_id', $this->employeeId)
                ->whereBetween('submitted_at', [$startDate, $endDate])
                ->with(['competencies'])
                ->get();

            // Load competencies from appraisals
            $this->loadCompetencies();
            
            // Calculate competency statistics
            $this->calculateCompetencyStats();
            
            // Load detailed competency data
            $this->competencyData = PerformanceDataService::getEmployeeCompetencyDetails(
                $this->employeeId, 
                $this->quarter
            );

            $this->error = null;
        } catch (\Exception $e) {
            $this->error = 'Failed to load competency data: ' . $e->getMessage();
            $this->resetData();
        } finally {
            $this->loading = false;
        }
    }    p
rivate function loadCompetencies()
    {
        $competencyIds = [];
        
        foreach ($this->quarterAppraisals as $appraisal) {
            if ($appraisal->competencies) {
                foreach ($appraisal->competencies as $competency) {
                    $competencyIds[] = $competency->id;
                }
            }
        }

        $this->competencies = Competency::whereIn('id', array_unique($competencyIds))
            ->orderBy('created_at')
            ->get()
            ->groupBy('appraisal_id');
    }

    private function calculateCompetencyStats()
    {
        $totalCompetencies = 0;
        $totalScore = 0;
        $competencyScores = [];
        $competencyNames = [];

        foreach ($this->quarterAppraisals as $appraisal) {
            if ($appraisal->competencies) {
                foreach ($appraisal->competencies as $competency) {
                    $totalCompetencies++;
                    $score = $competency->score ?? 0;
                    $totalScore += $score;
                    
                    $competencyScores[] = $score;
                    $competencyNames[] = $competency->name;
                }
            }
        }

        $averageScore = $totalCompetencies > 0 ? round($totalScore / $totalCompetencies, 2) : 0;
        
        // Calculate score distribution
        $scoreDistribution = [
            'excellent' => count(array_filter($competencyScores, fn($s) => $s >= 4.5)),
            'good' => count(array_filter($competencyScores, fn($s) => $s >= 3.5 && $s < 4.5)),
            'satisfactory' => count(array_filter($competencyScores, fn($s) => $s >= 2.5 && $s < 3.5)),
            'needs_improvement' => count(array_filter($competencyScores, fn($s) => $s < 2.5)),
        ];

        $this->competencyStats = [
            'total_competencies' => $totalCompetencies,
            'average_score' => $averageScore,
            'highest_score' => !empty($competencyScores) ? max($competencyScores) : 0,
            'lowest_score' => !empty($competencyScores) ? min($competencyScores) : 0,
            'score_distribution' => $scoreDistribution,
            'competency_names' => array_unique($competencyNames),
        ];
    }

    private function resetData()
    {
        $this->competencyData = [];
        $this->quarterAppraisals = [];
        $this->competencies = [];
        $this->competencyStats = [];
    }

    public function getScoreColor($score)
    {
        if ($score >= 4.5) return 'text-green-600 bg-green-100';
        if ($score >= 3.5) return 'text-blue-600 bg-blue-100';
        if ($score >= 2.5) return 'text-yellow-600 bg-yellow-100';
        return 'text-red-600 bg-red-100';
    }

    public function getScoreLabel($score)
    {
        if ($score >= 4.5) return 'Excellent';
        if ($score >= 3.5) return 'Good';
        if ($score >= 2.5) return 'Satisfactory';
        return 'Needs Improvement';
    }

    public function render()
    {
        return view('livewire.employee-competency-detail', [
            'hasData' => !empty($this->quarterAppraisals),
            'hasEmployee' => !is_null($this->employee),
        ]);
    }
}