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
    public $chartError = null;
    public $showFallbackTable = false;
    public $exportLoading = false;
    public $exportError = null;

    protected $listeners = [
        'refreshAnalytics' => 'loadAnalyticsData',
        'chart-error' => 'handleChartError',
    ];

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
        // Don't reload data on every hydration - this causes charts to flicker
        // Data will be loaded explicitly when needed (mount, employee selection, etc.)
    }

    public function dehydrate()
    {
        // Component state management - no logging needed in production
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
        // Only reload if we actually have quarters selected and an employee
        if (!empty($this->selectedQuarters) && $this->employeeId) {
            $this->loadAnalyticsData();
            
            // Dispatch event to update charts on frontend
            $this->dispatch('quartersUpdated', [
                'selectedQuarters' => $this->selectedQuarters,
                'chartData' => $this->chartData
            ]);
        }
    }

    public function loadAnalyticsData()
    {
        // Verify employeeId is set before calling loadAnalyticsData()
        if (!$this->employeeId) {
            $this->error = 'No employee selected. Please select an employee to view analytics.';
            $this->resetAnalyticsData();
            $this->loading = false;
            \Log::warning('loadAnalyticsData called without employeeId', [
                'component' => 'EmployeeAnalytics',
                'method' => 'loadAnalyticsData'
            ]);
            return;
        }

        if (!$this->selectedEmployee || empty($this->selectedQuarters)) {
            // Don't reset data if we're just missing quarters temporarily
            if (!$this->selectedEmployee) {
                $this->error = 'Employee data not found. Please try selecting the employee again.';
                $this->resetAnalyticsData();
                \Log::warning('loadAnalyticsData called without selectedEmployee', [
                    'component' => 'EmployeeAnalytics',
                    'employeeId' => $this->employeeId,
                    'method' => 'loadAnalyticsData'
                ]);
            }
            $this->loading = false;
            return;
        }

        $this->loading = true;
        
        try {
            // Load performance trends using the service
            $this->performanceData = PerformanceDataService::getEmployeePerformanceTrends(
                $this->employeeId, 
                $this->selectedQuarters
            );

            // Check that performance data array is not empty before generating charts
            if (empty($this->performanceData)) {
                // No data found - stop loading and show no data message
                $this->loading = false;
                $this->error = null;
                \Log::info('No performance data found for employee', [
                    'component' => 'EmployeeAnalytics',
                    'employeeId' => $this->employeeId,
                    'selectedQuarters' => $this->selectedQuarters,
                    'method' => 'loadAnalyticsData'
                ]);
                return;
            }

            // Validate data structure integrity before proceeding
            $validationResult = $this->validatePerformanceData();
            if (!$validationResult['valid']) {
                throw new \Exception($validationResult['error']);
            }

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
            
        } catch (\Exception $e) {
            $this->error = 'Failed to load analytics data: ' . $e->getMessage();
            $this->resetAnalyticsData();
            \Log::error('Failed to load analytics data', [
                'component' => 'EmployeeAnalytics',
                'employeeId' => $this->employeeId,
                'selectedQuarters' => $this->selectedQuarters,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'method' => 'loadAnalyticsData'
            ]);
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

    /**
     * Validate performance data structure and integrity
     * 
     * @return array ['valid' => bool, 'error' => string|null]
     */
    private function validatePerformanceData(): array
    {
        // Check that performance data array is not empty
        if (empty($this->performanceData)) {
            $error = 'Performance data is empty';
            \Log::error('Performance data validation failed: empty data', [
                'component' => 'EmployeeAnalytics',
                'employeeId' => $this->employeeId,
                'method' => 'validatePerformanceData'
            ]);
            return ['valid' => false, 'error' => $error];
        }

        // Validate that quarter labels match the number of data points
        $dataPointCount = count($this->performanceData);
        $selectedQuarterCount = count($this->selectedQuarters);
        
        // Extract quarters from performance data
        $dataQuarters = array_column($this->performanceData, 'quarter');
        
        // Check if we have mismatched counts (allowing for missing data)
        if ($dataPointCount > $selectedQuarterCount) {
            $error = "Data point count ({$dataPointCount}) exceeds selected quarters ({$selectedQuarterCount})";
            \Log::error('Performance data validation failed: mismatched counts', [
                'component' => 'EmployeeAnalytics',
                'employeeId' => $this->employeeId,
                'dataPointCount' => $dataPointCount,
                'selectedQuarterCount' => $selectedQuarterCount,
                'dataQuarters' => $dataQuarters,
                'selectedQuarters' => $this->selectedQuarters,
                'method' => 'validatePerformanceData'
            ]);
            return ['valid' => false, 'error' => $error];
        }

        // Validate data structure integrity (required fields present)
        foreach ($this->performanceData as $index => $data) {
            // Check for required quarter field
            if (!isset($data['quarter']) || empty($data['quarter'])) {
                $error = "Missing or empty 'quarter' field at index {$index}";
                \Log::error('Performance data validation failed: missing quarter', [
                    'component' => 'EmployeeAnalytics',
                    'employeeId' => $this->employeeId,
                    'index' => $index,
                    'data' => $data,
                    'method' => 'validatePerformanceData'
                ]);
                return ['valid' => false, 'error' => $error];
            }
            
            // Verify employee context is present
            if (!isset($data['employee_id'])) {
                $error = "Missing 'employee_id' field at index {$index} for quarter {$data['quarter']}";
                \Log::error('Performance data validation failed: missing employee_id', [
                    'component' => 'EmployeeAnalytics',
                    'employeeId' => $this->employeeId,
                    'index' => $index,
                    'quarter' => $data['quarter'],
                    'data' => $data,
                    'method' => 'validatePerformanceData'
                ]);
                return ['valid' => false, 'error' => $error];
            }

            if (!isset($data['employee_name'])) {
                $error = "Missing 'employee_name' field at index {$index} for quarter {$data['quarter']}";
                \Log::error('Performance data validation failed: missing employee_name', [
                    'component' => 'EmployeeAnalytics',
                    'employeeId' => $this->employeeId,
                    'index' => $index,
                    'quarter' => $data['quarter'],
                    'data' => $data,
                    'method' => 'validatePerformanceData'
                ]);
                return ['valid' => false, 'error' => $error];
            }
            
            // Verify employee_id matches the selected employee
            if ($data['employee_id'] != $this->employeeId) {
                $error = "Employee ID mismatch at index {$index}: expected {$this->employeeId}, got {$data['employee_id']}";
                \Log::error('Performance data validation failed: employee_id mismatch', [
                    'component' => 'EmployeeAnalytics',
                    'expectedEmployeeId' => $this->employeeId,
                    'actualEmployeeId' => $data['employee_id'],
                    'index' => $index,
                    'quarter' => $data['quarter'],
                    'method' => 'validatePerformanceData'
                ]);
                return ['valid' => false, 'error' => $error];
            }

            // Verify quarter is in the selected quarters list
            if (!in_array($data['quarter'], $this->selectedQuarters)) {
                $error = "Quarter '{$data['quarter']}' at index {$index} is not in selected quarters";
                \Log::warning('Performance data validation warning: unexpected quarter', [
                    'component' => 'EmployeeAnalytics',
                    'employeeId' => $this->employeeId,
                    'quarter' => $data['quarter'],
                    'selectedQuarters' => $this->selectedQuarters,
                    'index' => $index,
                    'method' => 'validatePerformanceData'
                ]);
                // This is a warning, not a failure - continue validation
            }
        }

        // All validations passed
        \Log::info('Performance data validation passed', [
            'component' => 'EmployeeAnalytics',
            'employeeId' => $this->employeeId,
            'dataPointCount' => $dataPointCount,
            'selectedQuarterCount' => $selectedQuarterCount,
            'method' => 'validatePerformanceData'
        ]);

        return ['valid' => true, 'error' => null];
    }

    /**
     * Validate chart data before rendering
     * 
     * @return bool
     */
    private function validateChartData(): bool
    {
        // Verify employee ID is set
        if (!$this->employeeId) {
            \Log::error('Chart data validation failed: no employeeId', [
                'component' => 'EmployeeAnalytics',
                'method' => 'validateChartData'
            ]);
            return false;
        }
        
        // Verify performance data exists
        if (empty($this->performanceData)) {
            \Log::error('Chart data validation failed: empty performance data', [
                'component' => 'EmployeeAnalytics',
                'employeeId' => $this->employeeId,
                'method' => 'validateChartData'
            ]);
            return false;
        }
        
        // Verify data structure integrity
        foreach ($this->performanceData as $index => $data) {
            if (!isset($data['quarter'])) {
                \Log::error('Chart data validation failed: missing quarter', [
                    'component' => 'EmployeeAnalytics',
                    'employeeId' => $this->employeeId,
                    'index' => $index,
                    'method' => 'validateChartData'
                ]);
                return false;
            }
            
            // Verify employee context is present
            if (!isset($data['employee_id']) || !isset($data['employee_name'])) {
                \Log::error('Chart data validation failed: missing employee context', [
                    'component' => 'EmployeeAnalytics',
                    'employeeId' => $this->employeeId,
                    'index' => $index,
                    'quarter' => $data['quarter'],
                    'hasEmployeeId' => isset($data['employee_id']),
                    'hasEmployeeName' => isset($data['employee_name']),
                    'method' => 'validateChartData'
                ]);
                return false;
            }
            
            // Verify employee_id matches the selected employee
            if ($data['employee_id'] != $this->employeeId) {
                \Log::error('Chart data validation failed: employee_id mismatch', [
                    'component' => 'EmployeeAnalytics',
                    'expectedEmployeeId' => $this->employeeId,
                    'actualEmployeeId' => $data['employee_id'],
                    'index' => $index,
                    'quarter' => $data['quarter'],
                    'method' => 'validateChartData'
                ]);
                return false;
            }
        }
        
        \Log::debug('Chart data validation passed', [
            'component' => 'EmployeeAnalytics',
            'employeeId' => $this->employeeId,
            'dataPoints' => count($this->performanceData),
            'method' => 'validateChartData'
        ]);
        
        return true;
    }

    private function generateChartData()
    {
        if (empty($this->performanceData)) {
            $this->chartData = [];
            \Log::debug('Chart data generation skipped: no performance data', [
                'component' => 'EmployeeAnalytics',
                'employeeId' => $this->employeeId,
                'method' => 'generateChartData'
            ]);
            return;
        }

        try {
            // Validate chart data before rendering
            if (!$this->validateChartData()) {
                $userFriendlyError = 'Unable to generate charts. The employee data may be incomplete or invalid. Please try refreshing the page or selecting a different employee.';
                throw new \Exception($userFriendlyError);
            }
            
            // Get employee name from performance data
            $employeeName = $this->performanceData[0]['employee_name'] ?? null;
            
            if (!$employeeName) {
                \Log::warning('Employee name not found in performance data', [
                    'component' => 'EmployeeAnalytics',
                    'employeeId' => $this->employeeId,
                    'performanceData' => $this->performanceData,
                    'method' => 'generateChartData'
                ]);
            }
            
            $this->chartData = ChartDataProvider::formatPerformanceTrendData(
                $this->performanceData,
                $this->chartType,
                $this->showComparison,
                $employeeName
            );
            
            // Validate chart data structure
            if (empty($this->chartData)) {
                throw new \Exception('Chart configuration is empty. Please contact support if this issue persists.');
            }
            
            if (empty($this->chartData['data']['datasets'])) {
                throw new \Exception('No chart datasets were generated. This may indicate missing performance metrics.');
            }
            
            // Validate that quarter labels match the number of data points
            $labels = $this->chartData['data']['labels'] ?? [];
            $datasets = $this->chartData['data']['datasets'] ?? [];
            
            foreach ($datasets as $datasetIndex => $dataset) {
                $dataPoints = $dataset['data'] ?? [];
                if (count($labels) !== count($dataPoints)) {
                    \Log::error('Chart data validation failed: label/data mismatch', [
                        'component' => 'EmployeeAnalytics',
                        'employeeId' => $this->employeeId,
                        'datasetIndex' => $datasetIndex,
                        'datasetLabel' => $dataset['label'] ?? 'Unknown',
                        'labelCount' => count($labels),
                        'dataPointCount' => count($dataPoints),
                        'labels' => $labels,
                        'dataPoints' => $dataPoints,
                        'method' => 'generateChartData'
                    ]);
                    throw new \Exception('Chart data mismatch detected. The number of quarters does not match the number of data points. Please try refreshing the page.');
                }
            }
            
            $this->chartError = null;
            
            \Log::info('Chart data generated successfully', [
                'component' => 'EmployeeAnalytics',
                'employeeId' => $this->employeeId,
                'employeeName' => $employeeName,
                'chartType' => $this->chartType,
                'datasetCount' => count($datasets),
                'labelCount' => count($labels),
                'method' => 'generateChartData'
            ]);
            
        } catch (\Exception $e) {
            $this->chartError = $e->getMessage();
            $this->chartData = [];
            
            \Log::error('Failed to generate chart data', [
                'component' => 'EmployeeAnalytics',
                'employeeId' => $this->employeeId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'method' => 'generateChartData'
            ]);
        }
    }

    private function generateDevelopmentCharts()
    {
        if (empty($this->developmentData)) {
            $this->developmentCharts = [];
            return;
        }

        try {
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
            
        } catch (\Exception $e) {
            // Set empty charts on error
            $this->developmentCharts = [];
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
                $quarters = array_column($this->performanceData, 'quarter');
                
                if (count($appraisalScores) >= 2) {
                    $first = reset($appraisalScores);
                    $last = end($appraisalScores);
                    $change = $last - $first;
                    $firstQuarter = reset($quarters);
                    $lastQuarter = end($quarters);
                    $quartersCount = count($appraisalScores);
                    
                    $direction = $change > 0.1 ? 'improving' : ($change < -0.1 ? 'declining' : 'stable');
                    $icon = $change > 0.1 ? '↗' : ($change < -0.1 ? '↘' : '→');
                    $color = $change > 0.1 ? 'green' : ($change < -0.1 ? 'red' : 'blue');
                    
                    $this->trendIndicators['appraisal_trend'] = [
                        'direction' => $direction,
                        'change' => $change,
                        'icon' => $icon,
                        'color' => $color,
                        'first_value' => $first,
                        'last_value' => $last,
                        'first_quarter' => $firstQuarter,
                        'last_quarter' => $lastQuarter,
                        'quarters_count' => $quartersCount,
                        'formatted_change' => ($change > 0 ? '+' : '') . number_format($change, 1) . ' points',
                        'context_text' => "From " . number_format($first, 1) . " to " . number_format($last, 1) . " over {$quartersCount} quarters",
                    ];
                }
                
                if (count($okrRates) >= 2) {
                    $first = reset($okrRates);
                    $last = end($okrRates);
                    $change = $last - $first;
                    $firstQuarter = reset($quarters);
                    $lastQuarter = end($quarters);
                    $quartersCount = count($okrRates);
                    
                    $direction = $change > 5 ? 'improving' : ($change < -5 ? 'declining' : 'stable');
                    $icon = $change > 5 ? '↗' : ($change < -5 ? '↘' : '→');
                    $color = $change > 5 ? 'green' : ($change < -5 ? 'red' : 'blue');
                    
                    $this->trendIndicators['okr_trend'] = [
                        'direction' => $direction,
                        'change' => $change,
                        'icon' => $icon,
                        'color' => $color,
                        'first_value' => $first,
                        'last_value' => $last,
                        'first_quarter' => $firstQuarter,
                        'last_quarter' => $lastQuarter,
                        'quarters_count' => $quartersCount,
                        'formatted_change' => ($change > 0 ? '+' : '') . number_format($change, 1) . '%',
                        'context_text' => "From " . number_format($first, 1) . "% to " . number_format($last, 1) . "% over {$quartersCount} quarters",
                    ];
                }
            }
            
        } catch (\Exception $e) {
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
            $this->exportError = 'No data available for export. Please ensure the employee has performance data.';
            return;
        }

        $this->exportLoading = true;
        $this->exportError = null;

        try {
            // Validate format
            if (!in_array($format, ['pdf', 'excel'])) {
                throw new \InvalidArgumentException('Invalid export format. Supported formats: pdf, excel');
            }

            // Prepare export data
            $exportData = $this->prepareExportData();
            
            if ($format === 'pdf') {
                return $this->exportToPDF($exportData);
            } else {
                return $this->exportToExcel($exportData);
            }
            
        } catch (\Exception $e) {
            $this->exportError = 'Export failed: ' . $e->getMessage();
        } finally {
            $this->exportLoading = false;
        }
    }

    private function prepareExportData(): array
    {
        return [
            'employee' => [
                'name' => $this->selectedEmployee->name,
                'email' => $this->selectedEmployee->email,
                'department' => $this->selectedEmployee->department,
                'role' => $this->selectedEmployee->role,
            ],
            'summary_stats' => $this->summaryStats,
            'performance_data' => $this->performanceData,
            'development_data' => $this->developmentData,
            'performance_insights' => $this->performanceInsights,
            'trend_indicators' => $this->trendIndicators,
            'correlation_analysis' => $this->correlationAnalysis,
            'quarters_analyzed' => $this->selectedQuarters,
            'export_date' => now()->format('Y-m-d H:i:s'),
        ];
    }

    private function exportToPDF(array $data): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        // For now, create a simple HTML-to-PDF export
        // In a production environment, you would use a library like DomPDF or wkhtmltopdf
        
        $html = view('exports.employee-analytics-pdf', $data)->render();
        
        $filename = "employee-analytics-{$this->selectedEmployee->name}-" . now()->format('Y-m-d') . ".pdf";
        
        // Simple HTML response for now - in production, convert to actual PDF
        return response()->streamDownload(function() use ($html) {
            echo $html;
        }, $filename, [
            'Content-Type' => 'text/html',
        ]);
    }

    private function exportToExcel(array $data): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        // Create CSV export for now - in production, use PhpSpreadsheet or similar
        $filename = "employee-analytics-{$this->selectedEmployee->name}-" . now()->format('Y-m-d') . ".csv";
        
        return response()->streamDownload(function() use ($data) {
            $handle = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($handle, ['Employee Analytics Report']);
            fputcsv($handle, ['Employee', $data['employee']['name']]);
            fputcsv($handle, ['Department', $data['employee']['department']]);
            fputcsv($handle, ['Export Date', $data['export_date']]);
            fputcsv($handle, []);
            
            // Summary statistics
            fputcsv($handle, ['Summary Statistics']);
            fputcsv($handle, ['Overall Score', $data['summary_stats']['overall_score'] ?? 'N/A']);
            fputcsv($handle, ['OKR Achievement', ($data['summary_stats']['okr_achievement'] ?? 'N/A') . '%']);
            fputcsv($handle, ['Development Needs', $data['summary_stats']['development_needs'] ?? 'N/A']);
            fputcsv($handle, ['Quarters Analyzed', $data['summary_stats']['quarters_analyzed'] ?? 'N/A']);
            fputcsv($handle, []);
            
            // Performance data
            fputcsv($handle, ['Quarterly Performance Data']);
            fputcsv($handle, ['Quarter', 'Appraisal Score', 'OKR Achievement %', 'KPI Average', 'Competency Average', 'Development Needs', 'Training Completed']);
            
            foreach ($data['performance_data'] as $quarter) {
                fputcsv($handle, [
                    $quarter['quarter'],
                    $quarter['appraisal_score'] ?? 'N/A',
                    $quarter['okr_achievement_rate'] ?? 'N/A',
                    $quarter['kpi_average'] ?? 'N/A',
                    $quarter['competency_average'] ?? 'N/A',
                    $quarter['development_needs_count'] ?? 'N/A',
                    $quarter['training_completed'] ?? 'N/A',
                ]);
            }
            
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function toggleFallbackTable()
    {
        $this->showFallbackTable = !$this->showFallbackTable;
        $this->chartError = null;
    }

    public function retryChartLoad()
    {
        $this->chartError = null;
        $this->showFallbackTable = false;
        $this->generateChartData();
        
        // Dispatch event to retry chart rendering
        $this->dispatch('retry-chart-rendering', [
            'chartData' => $this->chartData,
            'developmentCharts' => $this->developmentCharts,
        ]);
    }

    public function handleChartError($error)
    {
        $this->chartError = 'Chart rendering failed: ' . ($error['error'] ?? 'Unknown error');
    }

    public function render()
    {
        // Don't auto-load data in render - this causes constant re-rendering and chart flickering
        // Data is loaded explicitly in mount() and loadEmployeeData()
        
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