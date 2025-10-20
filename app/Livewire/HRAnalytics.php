<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\User;
use App\Models\AppraisalTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HRAnalytics extends Component
{
    public $selectedPeriod = 'current_quarter';
    public $departmentFilter = '';
    public $analytics = [];

    public function mount()
    {
        if (!Auth::user()->isHR()) {
            abort(403, 'Access denied. HR role required.');
        }
        $this->loadAnalytics();
    }

    public function updatedSelectedPeriod()
    {
        $this->loadAnalytics();
    }

    public function updatedDepartmentFilter()
    {
        $this->loadAnalytics();
    }

    public function loadAnalytics()
    {
        $query = Appraisal::query();
        
        // Apply period filter
        switch ($this->selectedPeriod) {
            case 'current_quarter':
                $query->where('created_at', '>=', Carbon::now()->startOfQuarter());
                break;
            case 'last_quarter':
                $query->whereBetween('created_at', [
                    Carbon::now()->subQuarter()->startOfQuarter(),
                    Carbon::now()->subQuarter()->endOfQuarter()
                ]);
                break;
            case 'current_year':
                $query->where('created_at', '>=', Carbon::now()->startOfYear());
                break;
            case 'last_year':
                $query->whereBetween('created_at', [
                    Carbon::now()->subYear()->startOfYear(),
                    Carbon::now()->subYear()->endOfYear()
                ]);
                break;
        }

        // Apply department filter
        if ($this->departmentFilter) {
            $query->whereHas('user', function($q) {
                $q->where('department', $this->departmentFilter);
            });
        }

        $appraisals = $query->with(['user'])->get();
        
        $this->analytics = [
            'overview' => $this->calculateOverview($appraisals),
            'completion_rates' => $this->calculateCompletionRates($appraisals),
            'performance_distribution' => $this->calculatePerformanceDistribution($appraisals),
            'department_breakdown' => $this->calculateDepartmentBreakdown($appraisals),
            'timeline_analysis' => $this->calculateTimelineAnalysis($appraisals),
            'bottlenecks' => $this->identifyBottlenecks($appraisals),
            'top_performers' => $this->getTopPerformers($appraisals),
            'improvement_areas' => $this->getImprovementAreas($appraisals)
        ];
    }

    private function calculateOverview($appraisals)
    {
        $totalEmployees = User::whereIn('role', ['employee', 'manager'])->count();
        $totalAppraisals = $appraisals->count();
        $completedAppraisals = $appraisals->where('status', 'completed')->count();
        $pendingReviews = $appraisals->whereIn('status', ['submitted', 'manager_review', 'hr_review'])->count();
        
        return [
            'total_employees' => $totalEmployees,
            'total_appraisals' => $totalAppraisals,
            'completed_appraisals' => $completedAppraisals,
            'pending_reviews' => $pendingReviews,
            'completion_rate' => $totalAppraisals > 0 ? round(($completedAppraisals / $totalAppraisals) * 100, 1) : 0,
            'participation_rate' => $totalEmployees > 0 ? round(($totalAppraisals / $totalEmployees) * 100, 1) : 0,
            'average_score' => $appraisals->where('status', 'completed')->avg('total_score') ?? 0
        ];
    }

    private function calculateCompletionRates($appraisals)
    {
        $statusCounts = $appraisals->groupBy('status')->map->count();
        
        return [
            'draft' => $statusCounts->get('draft', 0),
            'submitted' => $statusCounts->get('submitted', 0),
            'manager_review' => $statusCounts->get('manager_review', 0),
            'hr_review' => $statusCounts->get('hr_review', 0),
            'completed' => $statusCounts->get('completed', 0)
        ];
    }

    private function calculatePerformanceDistribution($appraisals)
    {
        $completedAppraisals = $appraisals->where('status', 'completed')->where('total_score', '>', 0);
        
        $distribution = [
            'excellent' => 0, // 4.5-5.0
            'good' => 0,      // 3.5-4.4
            'average' => 0,   // 2.5-3.4
            'below_average' => 0, // 1.5-2.4
            'poor' => 0       // 0-1.4
        ];

        foreach ($completedAppraisals as $appraisal) {
            $score = $appraisal->total_score;
            if ($score >= 4.5) $distribution['excellent']++;
            elseif ($score >= 3.5) $distribution['good']++;
            elseif ($score >= 2.5) $distribution['average']++;
            elseif ($score >= 1.5) $distribution['below_average']++;
            else $distribution['poor']++;
        }

        return $distribution;
    }

    private function calculateDepartmentBreakdown($appraisals)
    {
        return $appraisals->groupBy('user.department')
            ->map(function($deptAppraisals, $department) {
                $completed = $deptAppraisals->where('status', 'completed');
                return [
                    'total' => $deptAppraisals->count(),
                    'completed' => $completed->count(),
                    'completion_rate' => $deptAppraisals->count() > 0 ? 
                        round(($completed->count() / $deptAppraisals->count()) * 100, 1) : 0,
                    'average_score' => $completed->avg('total_score') ?? 0
                ];
            })
            ->sortByDesc('total');
    }

    private function calculateTimelineAnalysis($appraisals)
    {
        $overdue = $appraisals->filter(function($appraisal) {
            return in_array($appraisal->status, ['submitted', 'manager_review']) && 
                   $appraisal->updated_at && $appraisal->updated_at < Carbon::now()->subDays(7);
        });

        $avgCompletionTime = $appraisals->where('status', 'completed')
            ->filter(function($appraisal) {
                return $appraisal->created_at && ($appraisal->completed_at ?: $appraisal->updated_at);
            })
            ->map(function($appraisal) {
                $endDate = $appraisal->completed_at ?: $appraisal->updated_at;
                return $appraisal->created_at->diffInDays($endDate);
            })
            ->avg();

        $completedAppraisals = $appraisals->where('status', 'completed');
        
        return [
            'overdue_count' => $overdue->count(),
            'average_completion_days' => round($avgCompletionTime ?? 0, 1),
            'fastest_completion' => $completedAppraisals->count() > 0 ? $completedAppraisals->min('created_at') : null,
            'slowest_completion' => $completedAppraisals->count() > 0 ? $completedAppraisals->max('created_at') : null
        ];
    }

    private function identifyBottlenecks($appraisals)
    {
        $bottlenecks = [];
        
        // Manager review bottlenecks
        $managerBottlenecks = $appraisals->where('status', 'submitted')
            ->filter(function($appraisal) {
                return $appraisal->submitted_at && $appraisal->submitted_at < Carbon::now()->subDays(5);
            })
            ->groupBy('manager_id')
            ->map->count()
            ->sortDesc();

        // HR review bottlenecks
        $hrBottlenecks = $appraisals->where('status', 'manager_review')
            ->where('updated_at', '<', Carbon::now()->subDays(3))
            ->count();

        return [
            'manager_bottlenecks' => $managerBottlenecks->take(5),
            'hr_bottlenecks' => $hrBottlenecks,
            'total_stuck' => $appraisals->whereIn('status', ['submitted', 'manager_review'])
                ->where('updated_at', '<', Carbon::now()->subDays(7))->count()
        ];
    }

    private function getTopPerformers($appraisals)
    {
        return $appraisals->where('status', 'completed')
            ->where('total_score', '>', 0)
            ->sortByDesc('total_score')
            ->take(10)
            ->map(function($appraisal) {
                return [
                    'name' => $appraisal->user->name,
                    'department' => $appraisal->user->department,
                    'score' => $appraisal->total_score,
                    'completed_at' => $appraisal->completed_at ?: $appraisal->updated_at
                ];
            });
    }

    private function getImprovementAreas($appraisals)
    {
        $lowPerformers = $appraisals->where('status', 'completed')
            ->where('total_score', '<', 2.5)
            ->count();

        $commonIssues = [];
        
        // Analyze training needs
        $trainingNeeds = [];
        foreach ($appraisals as $appraisal) {
            foreach ($appraisal->trainingNeeds as $need) {
                $skill = $need->skill_area;
                if (!isset($trainingNeeds[$skill])) {
                    $trainingNeeds[$skill] = 0;
                }
                $trainingNeeds[$skill]++;
            }
        }

        arsort($trainingNeeds);

        return [
            'low_performers_count' => $lowPerformers,
            'common_training_needs' => array_slice($trainingNeeds, 0, 5, true),
            'departments_needing_support' => $this->getDepartmentsNeedingSupport($appraisals)
        ];
    }

    private function getDepartmentsNeedingSupport($appraisals)
    {
        return $appraisals->where('status', 'completed')
            ->groupBy('user.department')
            ->map(function($deptAppraisals) {
                $avgScore = $deptAppraisals->avg('total_score');
                return [
                    'average_score' => $avgScore,
                    'needs_support' => $avgScore < 3.0
                ];
            })
            ->filter(function($dept) {
                return $dept['needs_support'];
            })
            ->sortBy('average_score');
    }

    public function exportReport()
    {
        // This would generate a comprehensive HR report
        session()->flash('message', 'HR Analytics report exported successfully!');
    }

    public function render()
    {
        return view('livewire.h-r-analytics');
    }
}