<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\EmployeeGoal;
use App\Services\PerformanceDataService;
use App\Services\ChartDataProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class EmployeeAnalytics extends Component
{
    // Component properties for employee selection and filtering
    public $employeeId;
    public $selectedEmployee;
    public $selectedQuarters = [];
    public $chartType = 'line';
    public $showComparison = true;
    
    // Data properties
    public $performanceData = [];
    public $chartData = [];
    public $developmentData = [];
    public $developmentCharts = [];
    public $summaryStats = [];
    public $availableQuarters = [];
    public $employees = [];
    public $performanceInsights = [];
    public $trendIndicators = [];
    public $correlationAnalysis = [];
    
    // UI state
    public $loading = false;
    public $error = null;

    protected $listeners = ['refreshAnalytics' => 'loadAnalyticsData'];

    public function mount($employeeId = null)
    {
        // Verify HR access
        if (!Auth::user() || Auth::user()->role !== 'hr') {
            abort(403, 'Access denied. HR role required.');
        }

        $this->loadEmployees();
        
        if ($employeeId) {
            $this->employeeId = $employeeId;
            $this->loadSelectedEmployee();
            $this->initializeQuarters();
            $this->loadAnalyticsData();
        }
    }

    public function hydrate()
    {
        // Ensure data is reloaded after Livewire hydration
        if ($this->employeeId && empty($this->performanceData) && !$this->loading) {
            $this->loadSelectedEmployee();
            $this->initializeQuarters();
            $this->loadAnalyticsData();
        }
    }

    public function dehydrate()
    {
        // Log the component state before dehydration for debugging
        \Log::info('EmployeeAnalytics dehydrating', [
            'employee_id' => $this->employeeId,
            'has_performance_data' => !empty($this->performanceData),
            'has_trend_indicators' => !empty($this->trendIndicators),
            'selected_quarters_count' => count($this->selectedQuarters),
        ]);
    }

    public function loadEmployees()
    {
        $this->employees = User::where('role', '!=', 'hr')
            ->select('id', 'name', 'email', 'department', 'role')
            ->orderBy('name')
            ->get()
            ->toArray();
    }

    public function loadEmployeeData()
    {
        if ($this->employeeId) {
            $this->loadSelectedEmployee();
            $this->initializeQuarters();
            $this->loadAnalyticsData();
        } else {
            $this->resetAnalyticsData();
        }
    }

    public function updatedEmployeeId($value)
    {
        // This method is kept for backward compatibility but we use loadEmployeeData instead
        $this->loadEmployeeData();
    }

    public function loadSelectedEmployee()
    {
        $this->selectedEmployee = User::find($this->employeeId);
        
        if (!$this->selectedEmployee) {
            $this->error = 'Employee not found.';
            return;
        }
        
        $this->error = null;
    }

    public function initializeQuarters()
    {
        if (!$this->selectedEmployee) {
            return;
        }

        // Get available quarters from appraisals using the period field
        $appraisalQuarters = Appraisal::where('user_id', $this->employeeId)
            ->whereNotNull('period')
            ->distinct()
            ->pluck('period')
            ->toArray();

        // Get available quarters from OKRs using goal template periods
        $okrQuarters = EmployeeGoal::where('user_id', $this->employeeId)
            ->whereNotNull('submitted_at')
            ->with('goalTemplate')
            ->get()
            ->pluck('goalTemplate.period')
            ->filter()
            ->unique()
            ->toArray();

        $this->availableQuarters = collect(array_merge($appraisalQuarters, $okrQuarters))
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        // Default to all available quarters
        $this->selectedQuarters = $this->availableQuarters;
    }

    public function updateQuarterSelection($quarters)
    {
        $this->selectedQuarters = $quarters;
        $this->loadAnalyticsData();
    }

    public function toggleChartType()
    {
        $this->chartType = $this->chartType === 'line' ? 'bar' : 'line';
        $this->generateChartData();
        
        // Dispatch event to update charts on frontend
        $this->dispatch('chartTypeChanged', [
            'chartType' => $this->chartType,
            'chartData' => $this->chartData
        ]);
    }

    public function toggleComparison()
    {
        $this->showComparison = !$this->showComparison;
        $this->generateChartData();
        
        // Dispatch event to update charts on frontend
        $this->dispatch('comparisonToggled', [
            'showComparison' => $this->showComparison,
            'chartData' => $this->chartData
        ]);
    }

    public function updatedSelectedQuarters()
    {
        $this->loadAnalyticsData();
        
        // Dispatch event to update charts on frontend
        $this->dispatch('quartersUpdated', [
            'selectedQuarters' => $this->selectedQuarters,
            'chartData' => $this->chartData
        ]);
    }

    public function loadAnalyticsData()
    {
        if (!$this->selectedEmployee || empty($this->selectedQuarters)) {
            // Don't reset data if we're just missing quarters temporarily
            if (!$this->selectedEmployee) {
                $this->resetAnalyticsData();
            }
            return;
        }

        $this->loading = true;
        
        try {
            // Load performance trends using the service
            $this->performanceData = PerformanceDataService::getEmployeePerformanceTrends(
                $this->employeeId, 
                $this->selectedQuarters
            );

            // Load development needs progression data
            $this->developmentData = PerformanceDataService::getDevelopmentNeedsProgression(
                $this->employeeId,
                $this->selectedQuarters
            );

            // Generate summary statistics
            $this->generateSummaryStats();
            
            // Generate chart data
            $this->generateChartData();
            
            // Generate development charts
            $this->generateDevelopmentCharts();
            
            // Generate performance insights and correlation analysis
            $this->generatePerformanceInsights();
            
            // Generate trend indicators
            $this->generateTrendIndicators();
            
            $this->error = null;
            
            // Log successful data load for debugging
            \Log::info('Analytics data loaded successfully', [
                'employee_id' => $this->employeeId,
                'quarters' => count($this->selectedQuarters),
                'performance_data' => count($this->performanceData),
                'trend_indicators' => !empty($this->trendIndicators),
            ]);
            
        } catch (\Exception $e) {
            $this->error = 'Failed to load analytics data: ' . $e->getMessage();
            \Log::error('Analytics data load failed', [
                'employee_id' => $this->employeeId,
                'error' => $e->getMessage(),
            ]);
            $this->resetAnalyticsData();
        } finally {
            $this->loading = false;
        }
    }

    private function generateSummaryStats()
    {
        if (empty($this->performanceData)) {
            $this->summaryStats = [];
            return;
        }

        $appraisalScores = array_filter(array_column($this->performanceData, 'appraisal_score'));
        $okrRates = array_filter(array_column($this->performanceData, 'okr_achievement_rate'));
        $developmentCounts = array_column($this->performanceData, 'development_needs_count');

        // Development-specific stats
        $developmentROI = $this->developmentData['development_roi'] ?? [];
        $competencyTrend = $this->developmentData['competency_trend'] ?? [];
        $recurringThemes = $this->developmentData['recurring_themes'] ?? [];

        $this->summaryStats = [
            'overall_score' => !empty($appraisalScores) ? round(array_sum($appraisalScores) / count($appraisalScores), 1) : 0,
            'okr_achievement' => !empty($okrRates) ? round(array_sum($okrRates) / count($okrRates), 1) : 0,
            'development_needs' => !empty($developmentCounts) ? array_sum($developmentCounts) : 0,
            'quarters_analyzed' => count($this->performanceData),
            'training_completion_rate' => $developmentROI['completion_rate'] ?? 0,
            'competency_trend_direction' => $competencyTrend['direction'] ?? 'insufficient_data',
            'competency_change' => $competencyTrend['percent_change'] ?? 0,
            'recurring_themes_count' => count($recurringThemes),
            'top_recurring_theme' => !empty($recurringThemes) ? $recurringThemes[0] : null,
        ];
    }

    private function generateChartData()
    {
        if (empty($this->performanceData)) {
            $this->chartData = [];
            return;
        }

        $this->chartData = ChartDataProvider::formatPerformanceTrendData(
            $this->performanceData,
            $this->chartType,
            $this->showComparison
        );
    }

    private function generateDevelopmentCharts()
    {
        if (empty($this->developmentData)) {
            $this->developmentCharts = [];
            return;
        }

        $this->developmentCharts = [
            'progression' => ChartDataProvider::formatDevelopmentProgressionChart($this->developmentData),
            'completion' => ChartDataProvider::formatTrainingCompletionChart($this->developmentData),
        ];

        // Add competency progression chart if data is available
        if (!empty($this->developmentData['competency_progression'])) {
            $this->developmentCharts['competency'] = ChartDataProvider::formatCompetencyProgressionChart(
                $this->developmentData['competency_progression']
            );
        }

        // Add ROI chart if data is available
        if (!empty($this->developmentData['development_roi']) && !empty($this->developmentData['competency_trend'])) {
            $this->developmentCharts['roi'] = ChartDataProvider::formatDevelopmentROIChart(
                $this->developmentData['development_roi'],
                $this->developmentData['competency_trend']
            );
        }
    }

    private function resetAnalyticsData()
    {
        $this->performanceData = [];
        $this->chartData = [];
        $this->developmentData = [];
        $this->developmentCharts = [];
        $this->summaryStats = [];
        $this->selectedQuarters = [];
        $this->availableQuarters = [];
        $this->performanceInsights = [];
        $this->trendIndicators = [];
        $this->correlationAnalysis = [];
    }

    private function generatePerformanceInsights()
    {
        if (empty($this->performanceData)) {
            $this->performanceInsights = [];
            return;
        }

        // Get appraisal and OKR data for insights generation
        $appraisalData = PerformanceDataService::getAppraisalTrendData(
            $this->employeeId, 
            $this->selectedQuarters
        );
        
        $okrData = PerformanceDataService::getOKRTrendData(
            $this->employeeId, 
            $this->selectedQuarters
        );

        // Generate comprehensive insights
        $this->performanceInsights = PerformanceDataService::generatePerformanceInsights(
            $appraisalData,
            $okrData,
            $this->selectedQuarters
        );

        // Generate correlation analysis
        $this->correlationAnalysis = PerformanceDataService::calculatePerformanceCorrelation(
            $appraisalData,
            $okrData
        );
    }

    private function generateTrendIndicators()
    {
        if (empty($this->performanceData)) {
            $this->trendIndicators = [];
            return;
        }

        try {
            $this->trendIndicators = PerformanceDataService::getPerformanceTrendIndicators(
                $this->performanceData
            );
            
            // Ensure we have at least basic trend indicators
            if (empty($this->trendIndicators) && count($this->performanceData) >= 2) {
                // Generate basic trend indicators manually if service fails
                $appraisalScores = array_filter(array_column($this->performanceData, 'appraisal_score'));
                $okrRates = array_filter(array_column($this->performanceData, 'okr_achievement_rate'));
                
                if (count($appraisalScores) >= 2) {
                    $first = reset($appraisalScores);
                    $last = end($appraisalScores);
                    $change = $last - $first;
                    
                    $this->trendIndicators['appraisal_trend'] = [
                        'direction' => $change > 0.1 ? 'improving' : ($change < -0.1 ? 'declining' : 'stable'),
                        'change' => $change,
                        'icon' => $change > 0.1 ? '↗' : ($change < -0.1 ? '↘' : '→'),
                        'color' => $change > 0.1 ? 'green' : ($change < -0.1 ? 'red' : 'blue'),
                    ];
                }
                
                if (count($okrRates) >= 2) {
                    $first = reset($okrRates);
                    $last = end($okrRates);
                    $change = $last - $first;
                    
                    $this->trendIndicators['okr_trend'] = [
                        'direction' => $change > 5 ? 'improving' : ($change < -5 ? 'declining' : 'stable'),
                        'change' => $change,
                        'icon' => $change > 5 ? '↗' : ($change < -5 ? '↘' : '→'),
                        'color' => $change > 5 ? 'green' : ($change < -5 ? 'red' : 'blue'),
                    ];
                }
            }
            
            // Log trend indicators generation for debugging
            \Log::info('Trend indicators generated', [
                'employee_id' => $this->employeeId,
                'indicators_count' => count($this->trendIndicators),
                'has_appraisal_trend' => isset($this->trendIndicators['appraisal_trend']),
                'has_okr_trend' => isset($this->trendIndicators['okr_trend']),
                'performance_data_count' => count($this->performanceData),
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to generate trend indicators', [
                'employee_id' => $this->employeeId,
                'error' => $e->getMessage(),
            ]);
            $this->trendIndicators = [];
        }
    }

    public function refreshData()
    {
        if ($this->employeeId) {
            $this->loadAnalyticsData();
            $this->dispatch('analytics-refreshed');
        }
    }

    public function forceReload()
    {
        // Force a complete reload of all data
        if ($this->employeeId) {
            $this->resetAnalyticsData();
            $this->loadSelectedEmployee();
            $this->initializeQuarters();
            $this->loadAnalyticsData();
            $this->dispatch('analytics-force-reloaded');
        }
    }

    public function exportAnalytics($format = 'pdf')
    {
        if (!$this->selectedEmployee || empty($this->performanceData)) {
            session()->flash('error', 'No data available for export.');
            return;
        }

        // TODO: Implement export functionality in future task
        session()->flash('message', 'Export functionality will be implemented in a future update.');
    }

    public function render()
    {
        // Ensure data is loaded if we have an employee but no data
        if ($this->employeeId && $this->selectedEmployee && empty($this->performanceData) && !$this->loading) {
            $this->loadAnalyticsData();
        }

        return view('livewire.employee-analytics', [
            'hasData' => !empty($this->performanceData),
            'hasEmployee' => !is_null($this->selectedEmployee),
            'hasDevelopmentData' => !empty($this->developmentData),
            'developmentInsights' => $this->developmentData['development_insights'] ?? [],
            'performanceInsights' => $this->performanceInsights,
            'trendIndicators' => $this->trendIndicators,
            'correlationAnalysis' => $this->correlationAnalysis,
        ]);
    }
}