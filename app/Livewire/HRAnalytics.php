<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\User;
use App\Models\AppraisalTemplate;
use App\Models\EmployeeGoal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HRAnalytics extends Component
{
    public $selectedPeriod = 'current_quarter';
    public $departmentFilter = '';
    public $searchEmployee = '';
    public $performanceFilter = '';
    public $showEmployeeCards = true;
    public $analytics = [];
    
    // Employee Details Modal
    public $showEmployeeModal = false;
    public $selectedEmployeeDetails = null;
    public $employeeAppraisals = null;
    public $employeeGoals = null;
    public $employeeStats = [];
    
    // Improvement Areas Toggle States
    public $showLowPerformers = false;
    public $showTrainingDetails = [];
    public $showCompetencyDetails = false;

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

    public function updatedSearchEmployee()
    {
        $this->loadAnalytics();
    }

    public function updatedPerformanceFilter()
    {
        $this->loadAnalytics();
    }

    public function toggleEmployeeView()
    {
        $this->showEmployeeCards = !$this->showEmployeeCards;
    }

    public function refreshData()
    {
        $this->loadAnalytics();
        session()->flash('message', 'Data refreshed successfully!');
    }

    public function toggleTrainingDetails($skillKey)
    {
        $this->showTrainingDetails[$skillKey] = !($this->showTrainingDetails[$skillKey] ?? false);
        
        // Debug: Log the toggle action
        \Log::info('Training details toggled', [
            'skill_key' => $skillKey,
            'show_state' => $this->showTrainingDetails[$skillKey],
            'available_skills' => array_keys($this->analytics['improvement_areas']['training_needs_with_employees'] ?? [])
        ]);
    }

    public function viewEmployeeDetails($employeeId)
    {
        try {
            // Load detailed employee information
            $this->selectedEmployeeDetails = User::with(['manager', 'directReports'])
                ->findOrFail($employeeId);
            
            // Load employee appraisals with all related data
            $this->employeeAppraisals = Appraisal::where('user_id', $employeeId)
                ->with(['template', 'manager', 'kpis', 'competencies', 'trainingNeeds', 'managerialSkills'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Load employee goals/OKRs
            $this->employeeGoals = EmployeeGoal::where('user_id', $employeeId)
                ->with(['goalItems', 'goalTemplate'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Calculate detailed employee statistics
            $this->calculateDetailedEmployeeStats($employeeId);
            
            // Show the modal
            $this->showEmployeeModal = true;
            
        } catch (\Exception $e) {
            \Log::error('Error loading employee details: ' . $e->getMessage());
            session()->flash('error', 'Failed to load employee details. Please try again.');
        }
    }

    public function closeEmployeeModal()
    {
        $this->showEmployeeModal = false;
        $this->selectedEmployeeDetails = null;
        $this->employeeAppraisals = null;
        $this->employeeGoals = null;
        $this->employeeStats = [];
    }

    public function exportEmployeeReport($employeeId)
    {
        try {
            if (!$this->selectedEmployeeDetails || $this->selectedEmployeeDetails->id != $employeeId) {
                $this->viewEmployeeDetails($employeeId);
            }
            
            // Generate individual employee report
            $reportData = $this->generateEmployeeReportData();
            $csvContent = $this->generateEmployeeCSVContent($reportData);
            
            $filename = 'employee_report_' . 
                       str_replace(' ', '_', strtolower($this->selectedEmployeeDetails->name)) . '_' . 
                       Carbon::now()->format('Y-m-d_H-i-s') . '.csv';
            
            return response()->streamDownload(function() use ($csvContent) {
                echo $csvContent;
            }, $filename, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Export employee report failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to export employee report. Please try again.');
        }
    }

    public function loadMoreEmployees()
    {
        // This would load more employees or redirect to full employee list
        return redirect()->route('dashboard', ['tab' => 'employees']);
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
            'improvement_areas' => $this->getImprovementAreas($appraisals),
            'employee_insights' => $this->getEmployeeInsights()
        ];
    }

    private function calculateOverview($appraisals)
    {
        $totalEmployees = User::whereIn('role', ['employee', 'manager'])->count();
        $totalAppraisals = $appraisals->count();
        $completedAppraisals = $appraisals->where('status', 'completed')->count();
        $pendingReviews = $appraisals->whereIn('status', ['submitted', 'ceo_review', 'ceo_final_review', 'hr_review'])->count();
        
        // Calculate overdue reviews (7+ days)
        $overdueReviews = $appraisals->filter(function($appraisal) {
            return in_array($appraisal->status, ['submitted', 'hr_review']) && 
                   $appraisal->updated_at && $appraisal->updated_at < Carbon::now()->subDays(7);
        })->count();

        // Calculate new hires this quarter
        $newHires = User::whereIn('role', ['employee', 'manager'])
            ->where('created_at', '>=', Carbon::now()->startOfQuarter())
            ->count();
        
        return [
            'total_employees' => $totalEmployees,
            'total_appraisals' => $totalAppraisals,
            'completed_appraisals' => $completedAppraisals,
            'pending_reviews' => $pendingReviews,
            'overdue_reviews' => $overdueReviews,
            'new_hires_this_quarter' => $newHires,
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
            return in_array($appraisal->status, ['submitted', 'hr_review']) && 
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
        $hrBottlenecks = $appraisals->where('status', 'hr_review')
            ->where('updated_at', '<', Carbon::now()->subDays(3))
            ->count();

        return [
            'manager_bottlenecks' => $managerBottlenecks->take(5),
            'hr_bottlenecks' => $hrBottlenecks,
            'total_stuck' => $appraisals->whereIn('status', ['submitted', 'ceo_review', 'ceo_final_review', 'hr_review'])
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
            ->where('total_score', '<', 2.5);

        $commonIssues = [];
        
        // Analyze training needs with employee details
        $trainingNeeds = [];
        $trainingNeedsWithEmployees = [];
        
        foreach ($appraisals as $appraisal) {
            foreach ($appraisal->trainingNeeds as $need) {
                $skill = $need->skill_area ?: $need->weaknesses_identified;
                if (!$skill) continue;
                
                if (!isset($trainingNeeds[$skill])) {
                    $trainingNeeds[$skill] = 0;
                    $trainingNeedsWithEmployees[$skill] = [];
                }
                $trainingNeeds[$skill]++;
                
                // Add employee details to this training need
                $trainingNeedsWithEmployees[$skill][] = [
                    'id' => $appraisal->user->id,
                    'name' => $appraisal->user->name,
                    'department' => $appraisal->user->department,
                    'role' => $appraisal->user->role,
                    'current_level' => $need->current_level,
                    'target_level' => $need->target_level,
                    'priority' => $need->priority,
                    'deadline' => $need->deadline,
                    'appraisal_score' => $appraisal->total_score,
                    'appraisal_date' => $appraisal->updated_at
                ];
            }
        }

        arsort($trainingNeeds);

        // Get low performers with details
        $lowPerformersDetails = $lowPerformers->map(function($appraisal) {
            return [
                'id' => $appraisal->user->id,
                'name' => $appraisal->user->name,
                'department' => $appraisal->user->department,
                'role' => $appraisal->user->role,
                'score' => $appraisal->total_score,
                'appraisal_date' => $appraisal->updated_at,
                'competency_score' => $appraisal->competency_score,
                'manager_rating' => $appraisal->manager_overall_rating
            ];
        })->sortBy('score');

        // Get employees with poor competency scores
        $poorCompetencyPerformers = $appraisals->where('status', 'completed')
            ->where('competency_score', '<', 2.5)
            ->map(function($appraisal) {
                return [
                    'id' => $appraisal->user->id,
                    'name' => $appraisal->user->name,
                    'department' => $appraisal->user->department,
                    'role' => $appraisal->user->role,
                    'competency_score' => $appraisal->competency_score,
                    'overall_score' => $appraisal->total_score,
                    'appraisal_date' => $appraisal->updated_at
                ];
            })->sortBy('competency_score');

        return [
            'low_performers_count' => $lowPerformers->count(),
            'low_performers_details' => $lowPerformersDetails,
            'poor_competency_performers' => $poorCompetencyPerformers,
            'common_training_needs' => array_slice($trainingNeeds, 0, 5, true),
            'training_needs_with_employees' => $trainingNeedsWithEmployees,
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

    private function getEmployeeInsights()
    {
        try {
            $query = User::whereIn('role', ['employee', 'manager'])
                ->with(['appraisals' => function($q) {
                    // Apply same period filter as main analytics
                    switch ($this->selectedPeriod) {
                        case 'current_quarter':
                            $q->where('created_at', '>=', Carbon::now()->startOfQuarter());
                            break;
                        case 'last_quarter':
                            $q->whereBetween('created_at', [
                                Carbon::now()->subQuarter()->startOfQuarter(),
                                Carbon::now()->subQuarter()->endOfQuarter()
                            ]);
                            break;
                        case 'current_year':
                            $q->where('created_at', '>=', Carbon::now()->startOfYear());
                            break;
                        case 'last_year':
                            $q->whereBetween('created_at', [
                                Carbon::now()->subYear()->startOfYear(),
                                Carbon::now()->subYear()->endOfYear()
                            ]);
                            break;
                    }
                }]);

        // Apply filters
        if ($this->departmentFilter) {
            $query->where('department', $this->departmentFilter);
        }

        if ($this->searchEmployee) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->searchEmployee . '%')
                  ->orWhere('email', 'like', '%' . $this->searchEmployee . '%');
            });
        }

        $employees = $query->get();

        return $employees->map(function($employee) {
            $appraisals = $employee->appraisals;
            $completedAppraisals = $appraisals->where('status', 'completed');
            $avgScore = $completedAppraisals->avg('total_score') ?? 0;
            
            // Determine completion status
            $latestAppraisal = $appraisals->sortByDesc('created_at')->first();
            $completionStatus = $latestAppraisal ? $latestAppraisal->status : 'not_started';
            
            // Calculate OKR progress (simplified) - temporarily disabled to avoid relationship issues
            $okrProgress = 0; // Will be implemented once EmployeeGoal relationship is confirmed
            
            // Get last activity
            $lastActivity = $latestAppraisal ? 
                $latestAppraisal->updated_at->diffForHumans() : 'No activity';

            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'department' => $employee->department,
                'role' => $employee->role,
                'avg_score' => $avgScore,
                'completion_status' => $completionStatus,
                'okr_progress' => round($okrProgress, 1),
                'last_activity' => $lastActivity,
                'appraisal_count' => $appraisals->count(),
                'completed_appraisals' => $completedAppraisals->count()
            ];
        })->filter(function($employee) {
            // Apply performance filter
            if ($this->performanceFilter) {
                switch ($this->performanceFilter) {
                    case 'excellent':
                        return $employee['avg_score'] >= 4.5;
                    case 'good':
                        return $employee['avg_score'] >= 3.5 && $employee['avg_score'] < 4.5;
                    case 'average':
                        return $employee['avg_score'] >= 2.5 && $employee['avg_score'] < 3.5;
                    case 'needs_improvement':
                        return $employee['avg_score'] < 2.5;
                }
            }
            return true;
        })->sortByDesc('avg_score');
        
        } catch (\Exception $e) {
            \Log::error('Error loading employee insights: ' . $e->getMessage());
            return collect(); // Return empty collection on error
        }
    }

    public function exportReport()
    {
        try {
            // Generate comprehensive HR analytics report
            $reportData = $this->generateReportData();
            
            // Create CSV content
            $csvContent = $this->generateCSVContent($reportData);
            
            // Generate filename with timestamp
            $filename = 'hr_analytics_report_' . Carbon::now()->format('Y-m-d_H-i-s') . '.csv';
            
            // Return download response
            return response()->streamDownload(function() use ($csvContent) {
                echo $csvContent;
            }, $filename, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Export report failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to export report. Please try again.');
        }
    }

    private function generateReportData()
    {
        // Get all analytics data for export
        $reportData = [
            'overview' => $this->analytics['overview'] ?? [],
            'employee_insights' => $this->analytics['employee_insights'] ?? collect(),
            'department_breakdown' => $this->analytics['department_breakdown'] ?? [],
            'performance_distribution' => $this->analytics['performance_distribution'] ?? [],
            'top_performers' => $this->analytics['top_performers'] ?? collect(),
            'improvement_areas' => $this->analytics['improvement_areas'] ?? [],
            'bottlenecks' => $this->analytics['bottlenecks'] ?? [],
            'filters' => [
                'period' => $this->selectedPeriod,
                'department' => $this->departmentFilter ?: 'All Departments',
                'performance_filter' => $this->performanceFilter ?: 'All Performance Levels',
                'generated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'generated_by' => auth()->user()->name
            ]
        ];
        
        return $reportData;
    }

    private function generateCSVContent($reportData)
    {
        $csv = [];
        
        // Report Header
        $csv[] = ['mNotify HR Analytics Report'];
        $csv[] = ['Generated on: ' . $reportData['filters']['generated_at']];
        $csv[] = ['Generated by: ' . $reportData['filters']['generated_by']];
        $csv[] = ['Period: ' . ucfirst(str_replace('_', ' ', $reportData['filters']['period']))];
        $csv[] = ['Department Filter: ' . $reportData['filters']['department']];
        $csv[] = ['Performance Filter: ' . $reportData['filters']['performance_filter']];
        $csv[] = []; // Empty row
        
        // Overview Section
        $csv[] = ['=== OVERVIEW METRICS ==='];
        if (!empty($reportData['overview'])) {
            $csv[] = ['Metric', 'Value'];
            $csv[] = ['Total Employees', $reportData['overview']['total_employees'] ?? 0];
            $csv[] = ['Total Appraisals', $reportData['overview']['total_appraisals'] ?? 0];
            $csv[] = ['Completed Appraisals', $reportData['overview']['completed_appraisals'] ?? 0];
            $csv[] = ['Completion Rate', ($reportData['overview']['completion_rate'] ?? 0) . '%'];
            $csv[] = ['Average Score', number_format($reportData['overview']['average_score'] ?? 0, 2) . '/5.0'];
            $csv[] = ['Pending Reviews', $reportData['overview']['pending_reviews'] ?? 0];
            $csv[] = ['Overdue Reviews', $reportData['overview']['overdue_reviews'] ?? 0];
            $csv[] = ['New Hires This Quarter', $reportData['overview']['new_hires_this_quarter'] ?? 0];
        }
        $csv[] = []; // Empty row
        
        // Employee Performance Section
        $csv[] = ['=== EMPLOYEE PERFORMANCE DETAILS ==='];
        if ($reportData['employee_insights']->count() > 0) {
            $csv[] = ['Employee Name', 'Email', 'Department', 'Role', 'Average Score', 'Completion Status', 'Appraisal Count', 'Last Activity'];
            foreach ($reportData['employee_insights'] as $employee) {
                $csv[] = [
                    $employee['name'],
                    $employee['email'],
                    $employee['department'],
                    ucfirst($employee['role']),
                    number_format($employee['avg_score'], 2),
                    ucfirst(str_replace('_', ' ', $employee['completion_status'])),
                    $employee['appraisal_count'],
                    $employee['last_activity']
                ];
            }
        } else {
            $csv[] = ['No employee data available for the selected filters'];
        }
        $csv[] = []; // Empty row
        
        // Department Breakdown Section
        $csv[] = ['=== DEPARTMENT PERFORMANCE ==='];
        if (!empty($reportData['department_breakdown'])) {
            $csv[] = ['Department', 'Total Employees', 'Completed Appraisals', 'Completion Rate', 'Average Score'];
            foreach ($reportData['department_breakdown'] as $department => $data) {
                $csv[] = [
                    $department ?: 'Unassigned',
                    $data['total'],
                    $data['completed'],
                    $data['completion_rate'] . '%',
                    number_format($data['average_score'], 2)
                ];
            }
        }
        $csv[] = []; // Empty row
        
        // Performance Distribution Section
        $csv[] = ['=== PERFORMANCE DISTRIBUTION ==='];
        if (!empty($reportData['performance_distribution'])) {
            $csv[] = ['Performance Level', 'Count', 'Percentage'];
            $total = array_sum($reportData['performance_distribution']);
            $labels = [
                'excellent' => 'Excellent (4.5-5.0)',
                'good' => 'Good (3.5-4.4)',
                'average' => 'Average (2.5-3.4)',
                'below_average' => 'Below Average (1.5-2.4)',
                'poor' => 'Poor (0-1.4)'
            ];
            foreach ($reportData['performance_distribution'] as $level => $count) {
                $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0;
                $csv[] = [
                    $labels[$level] ?? $level,
                    $count,
                    $percentage . '%'
                ];
            }
        }
        $csv[] = []; // Empty row
        
        // Top Performers Section
        $csv[] = ['=== TOP PERFORMERS ==='];
        if ($reportData['top_performers']->count() > 0) {
            $csv[] = ['Rank', 'Employee Name', 'Department', 'Score', 'Completed Date'];
            $rank = 1;
            foreach ($reportData['top_performers'] as $performer) {
                $csv[] = [
                    $rank++,
                    $performer['name'],
                    $performer['department'],
                    number_format($performer['score'], 2),
                    $performer['completed_at'] ? $performer['completed_at']->format('Y-m-d') : 'N/A'
                ];
            }
        } else {
            $csv[] = ['No top performers data available'];
        }
        $csv[] = []; // Empty row
        
        // Improvement Areas Section
        $csv[] = ['=== AREAS FOR IMPROVEMENT ==='];
        if (!empty($reportData['improvement_areas'])) {
            $csv[] = ['Low Performers Count', $reportData['improvement_areas']['low_performers_count'] ?? 0];
            $csv[] = []; // Empty row
            
            // Low Performers Details
            if (!empty($reportData['improvement_areas']['low_performers_details']) && $reportData['improvement_areas']['low_performers_details']->count() > 0) {
                $csv[] = ['Low Performing Employees (Score < 2.5)'];
                $csv[] = ['Employee Name', 'Department', 'Role', 'Score', 'Competency Score', 'Manager Rating', 'Appraisal Date'];
                foreach ($reportData['improvement_areas']['low_performers_details'] as $performer) {
                    $csv[] = [
                        $performer['name'],
                        $performer['department'],
                        ucfirst($performer['role']),
                        number_format($performer['score'], 2),
                        $performer['competency_score'] ? number_format($performer['competency_score'], 2) : 'N/A',
                        $performer['manager_rating'] ?? 'N/A',
                        $performer['appraisal_date'] ? $performer['appraisal_date']->format('Y-m-d') : 'N/A'
                    ];
                }
                $csv[] = []; // Empty row
            }
            
            // Training Needs with Employee Details
            if (!empty($reportData['improvement_areas']['training_needs_with_employees'])) {
                $csv[] = ['Training Needs by Skill Area'];
                $csv[] = ['Skill Area', 'Employee Name', 'Department', 'Current Level', 'Target Level', 'Priority', 'Deadline', 'Score'];
                foreach ($reportData['improvement_areas']['training_needs_with_employees'] as $skill => $employees) {
                    foreach ($employees as $employee) {
                        $csv[] = [
                            $skill,
                            $employee['name'],
                            $employee['department'],
                            $employee['current_level'] ?? 'N/A',
                            $employee['target_level'] ?? 'N/A',
                            $employee['priority'] ?? 'N/A',
                            $employee['deadline'] ?? 'N/A',
                            $employee['appraisal_score'] ? number_format($employee['appraisal_score'], 2) : 'N/A'
                        ];
                    }
                }
                $csv[] = []; // Empty row
            }
            
            // Poor Competency Performers
            if (!empty($reportData['improvement_areas']['poor_competency_performers']) && $reportData['improvement_areas']['poor_competency_performers']->count() > 0) {
                $csv[] = ['Employees Needing Competency Development'];
                $csv[] = ['Employee Name', 'Department', 'Role', 'Competency Score', 'Overall Score', 'Appraisal Date'];
                foreach ($reportData['improvement_areas']['poor_competency_performers'] as $performer) {
                    $csv[] = [
                        $performer['name'],
                        $performer['department'],
                        ucfirst($performer['role']),
                        number_format($performer['competency_score'], 2),
                        number_format($performer['overall_score'], 2),
                        $performer['appraisal_date'] ? $performer['appraisal_date']->format('Y-m-d') : 'N/A'
                    ];
                }
                $csv[] = []; // Empty row
            }
            
            // Summary of most requested training
            if (!empty($reportData['improvement_areas']['common_training_needs'])) {
                $csv[] = ['Training Summary - Most Requested Skills'];
                $csv[] = ['Training Area', 'Request Count'];
                foreach ($reportData['improvement_areas']['common_training_needs'] as $skill => $count) {
                    $csv[] = [$skill, $count];
                }
            }
        }
        $csv[] = []; // Empty row
        
        // System Health Section
        $csv[] = ['=== SYSTEM HEALTH & BOTTLENECKS ==='];
        if (!empty($reportData['bottlenecks'])) {
            $csv[] = ['Metric', 'Count'];
            $csv[] = ['Total Stuck Reviews (7+ days)', $reportData['bottlenecks']['total_stuck'] ?? 0];
            $csv[] = ['HR Review Bottlenecks', $reportData['bottlenecks']['hr_bottlenecks'] ?? 0];
            $csv[] = ['Managers with Backlogs', count($reportData['bottlenecks']['manager_bottlenecks'] ?? [])];
        }
        
        // Convert array to CSV string
        $output = '';
        foreach ($csv as $row) {
            $output .= '"' . implode('","', $row) . '"' . "\n";
        }
        
        return $output;
    }

    private function calculateDetailedEmployeeStats($employeeId)
    {
        $appraisals = $this->employeeAppraisals;
        $goals = $this->employeeGoals;
        
        $completedAppraisals = $appraisals->where('status', 'completed');
        $submittedAppraisals = $appraisals->whereIn('status', ['submitted', 'ceo_review', 'ceo_final_review', 'hr_review']);
        
        $this->employeeStats = [
            'total_appraisals' => $appraisals->count(),
            'completed_appraisals' => $completedAppraisals->count(),
            'submitted_appraisals' => $submittedAppraisals->count(),
            'draft_appraisals' => $appraisals->where('status', 'draft')->count(),
            'avg_score' => $completedAppraisals->avg('total_score') ?? 0,
            'highest_score' => $completedAppraisals->max('total_score') ?? 0,
            'lowest_score' => $completedAppraisals->min('total_score') ?? 0,
            'total_goals' => $goals->count(),
            'completed_goals' => $goals->where('status', 'completed')->count(),
            'pending_goals' => $goals->where('status', 'draft')->count(),
            'submitted_goals' => $goals->where('status', 'submitted')->count(),
            'avg_competency_score' => $completedAppraisals->avg('competency_score') ?? 0,
            'avg_managerial_score' => $completedAppraisals->avg('managerial_score') ?? 0,
            'total_training_needs' => $appraisals->sum(function($appraisal) {
                return $appraisal->trainingNeeds->count();
            }),
            'last_appraisal_date' => $appraisals->max('updated_at'),
            'first_appraisal_date' => $appraisals->min('created_at'),
        ];
    }

    private function generateEmployeeReportData()
    {
        return [
            'employee' => $this->selectedEmployeeDetails,
            'stats' => $this->employeeStats,
            'appraisals' => $this->employeeAppraisals,
            'goals' => $this->employeeGoals,
            'generated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'generated_by' => auth()->user()->name
        ];
    }

    private function generateEmployeeCSVContent($reportData)
    {
        $csv = [];
        $employee = $reportData['employee'];
        $stats = $reportData['stats'];
        
        // Report Header
        $csv[] = ['mNotify Individual Employee Performance Report'];
        $csv[] = ['Generated on: ' . $reportData['generated_at']];
        $csv[] = ['Generated by: ' . $reportData['generated_by']];
        $csv[] = []; // Empty row
        
        // Employee Information
        $csv[] = ['=== EMPLOYEE INFORMATION ==='];
        $csv[] = ['Name', $employee->name];
        $csv[] = ['Email', $employee->email];
        $csv[] = ['Department', $employee->department];
        $csv[] = ['Role', ucfirst($employee->role)];
        $csv[] = ['Manager', $employee->manager ? $employee->manager->name : 'No Manager'];
        $csv[] = ['Joined Date', $employee->created_at->format('Y-m-d')];
        $csv[] = []; // Empty row
        
        // Performance Statistics
        $csv[] = ['=== PERFORMANCE STATISTICS ==='];
        $csv[] = ['Metric', 'Value'];
        $csv[] = ['Total Appraisals', $stats['total_appraisals']];
        $csv[] = ['Completed Appraisals', $stats['completed_appraisals']];
        $csv[] = ['Submitted Appraisals', $stats['submitted_appraisals']];
        $csv[] = ['Draft Appraisals', $stats['draft_appraisals']];
        $csv[] = ['Average Overall Score', number_format($stats['avg_score'], 2) . '/5.0'];
        $csv[] = ['Highest Score', number_format($stats['highest_score'], 2) . '/5.0'];
        $csv[] = ['Lowest Score', number_format($stats['lowest_score'], 2) . '/5.0'];
        $csv[] = ['Average Competency Score', number_format($stats['avg_competency_score'], 2) . '/5.0'];
        if ($stats['avg_managerial_score'] > 0) {
            $csv[] = ['Average Managerial Score', number_format($stats['avg_managerial_score'], 2) . '/5.0'];
        }
        $csv[] = ['Total OKRs/Goals', $stats['total_goals']];
        $csv[] = ['Completed Goals', $stats['completed_goals']];
        $csv[] = ['Total Training Needs', $stats['total_training_needs']];
        $csv[] = ['First Appraisal', $stats['first_appraisal_date'] ? $stats['first_appraisal_date']->format('Y-m-d') : 'N/A'];
        $csv[] = ['Last Activity', $stats['last_appraisal_date'] ? $stats['last_appraisal_date']->format('Y-m-d') : 'N/A'];
        $csv[] = []; // Empty row
        
        // Appraisal History
        $csv[] = ['=== APPRAISAL HISTORY ==='];
        if ($reportData['appraisals']->count() > 0) {
            $csv[] = ['Date', 'Template', 'Status', 'Overall Score', 'Competency Score', 'Manager Rating', 'Submitted Date'];
            foreach ($reportData['appraisals'] as $appraisal) {
                $csv[] = [
                    $appraisal->created_at->format('Y-m-d'),
                    $appraisal->template->name ?? 'N/A',
                    ucfirst(str_replace('_', ' ', $appraisal->status)),
                    $appraisal->total_score ? number_format($appraisal->total_score, 2) : 'N/A',
                    $appraisal->competency_score ? number_format($appraisal->competency_score, 2) : 'N/A',
                    $appraisal->manager_overall_rating ?? 'N/A',
                    $appraisal->submitted_at ? $appraisal->submitted_at->format('Y-m-d') : 'Not submitted'
                ];
            }
        } else {
            $csv[] = ['No appraisals found'];
        }
        $csv[] = []; // Empty row
        
        // Competency Details (from latest completed appraisal)
        $latestAppraisal = $reportData['appraisals']->where('status', 'completed')->first();
        if ($latestAppraisal && $latestAppraisal->competencies->count() > 0) {
            $csv[] = ['=== LATEST COMPETENCY BREAKDOWN ==='];
            $csv[] = ['Competency', 'Self Rating', 'Manager Rating', 'Weightage', 'Self Assessment'];
            foreach ($latestAppraisal->competencies as $competency) {
                $csv[] = [
                    $competency->competency_name ?: $competency->competency,
                    $competency->rating ?? 'N/A',
                    $competency->manager_rating ?? 'N/A',
                    $competency->weightage ?? 'N/A',
                    $competency->self_assessment ?? 'N/A'
                ];
            }
            $csv[] = []; // Empty row
        }
        
        // Training Needs
        if ($latestAppraisal && $latestAppraisal->trainingNeeds->count() > 0) {
            $csv[] = ['=== TRAINING NEEDS ==='];
            $csv[] = ['Skill Area', 'Current Level', 'Target Level', 'Priority', 'Deadline'];
            foreach ($latestAppraisal->trainingNeeds as $need) {
                $csv[] = [
                    $need->skill_area ?: $need->weaknesses_identified,
                    $need->current_level ?? 'N/A',
                    $need->target_level ?? 'N/A',
                    $need->priority ?? 'N/A',
                    $need->deadline ? Carbon::parse($need->deadline)->format('Y-m-d') : 'N/A'
                ];
            }
            $csv[] = []; // Empty row
        }
        
        // OKRs/Goals
        if ($reportData['goals']->count() > 0) {
            $csv[] = ['=== OKRs/GOALS HISTORY ==='];
            $csv[] = ['Date', 'Template', 'Status', 'Total Items', 'Completion'];
            foreach ($reportData['goals'] as $goal) {
                $csv[] = [
                    $goal->created_at->format('Y-m-d'),
                    $goal->goalTemplate->name ?? 'N/A',
                    ucfirst(str_replace('_', ' ', $goal->status)),
                    $goal->goalItems->count(),
                    $goal->isComplete() ? 'Complete' : 'Incomplete'
                ];
            }
        }
        
        // Convert array to CSV string
        $output = '';
        foreach ($csv as $row) {
            $output .= '"' . implode('","', $row) . '"' . "\n";
        }
        
        return $output;
    }

    public function render()
    {
        return view('livewire.h-r-analytics');
    }
}