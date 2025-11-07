<?php

namespace App\Services;

use App\Models\Appraisal;
use App\Models\EmployeeGoal;
use App\Models\GoalItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PerformanceDataService
{
    /**
     * Get comprehensive performance trends for an employee across quarters
     */
    public static function getEmployeePerformanceTrends(int $employeeId, array $quarters = []): array
    {
        if (empty($quarters)) {
            $quarters = self::getLastFourQuarters();
        }

        // Get employee information for context
        $employee = User::find($employeeId);
        $employeeName = $employee ? $employee->name : 'Unknown Employee';

        $appraisalData = self::getAppraisalTrendData($employeeId, $quarters);
        $okrData = self::getOKRTrendData($employeeId, $quarters);
        $developmentData = self::getDevelopmentNeedsProgression($employeeId, $quarters);

        // Format data for the EmployeeAnalytics component
        $performanceData = [];
        foreach ($quarters as $quarter) {
            $appraisal = $appraisalData[$quarter] ?? [];
            $okr = $okrData[$quarter] ?? [];
            $development = $developmentData['quarterly_data'][$quarter] ?? [];

            $performanceData[] = [
                'quarter' => $quarter,
                'employee_id' => $employeeId,
                'employee_name' => $employeeName,
                'appraisal_score' => $appraisal['overall_score'] ?? null,
                'okr_achievement_rate' => $okr['achievement_rate'] ?? null,
                'kpi_average' => $appraisal['kpi_average'] ?? null,
                'competency_average' => $appraisal['competency_average'] ?? null,
                'development_needs_count' => $development['total_needs'] ?? 0,
                'training_completed' => $development['with_certificates'] ?? 0,
                'goals_achieved' => $okr['achieved_goals'] ?? 0,
                'goals_total' => $okr['total_goals'] ?? 0,
            ];
        }

        return $performanceData;
    }

    /**
     * Get appraisal trend data for specific quarters
     */
    public static function getAppraisalTrendData(int $employeeId, array $quarters): array
    {
        // Get appraisals using the stored period field
        $appraisals = Appraisal::where('user_id', $employeeId)
            ->whereNotNull('submitted_at')
            ->whereIn('period', $quarters)
            ->with(['kpis', 'competencies', 'managerialSkills'])
            ->get()
            ->keyBy('period');

        $trendData = [];
        
        foreach ($quarters as $quarter) {
            $appraisal = $appraisals->get($quarter);
            
            if ($appraisal) {
                $trendData[$quarter] = [
                    'quarter' => $quarter,
                    'overall_score' => $appraisal->total_score ?? 0,
                    'competency_score' => $appraisal->competency_score ?? 0,
                    'managerial_score' => $appraisal->managerial_score ?? 0,
                    'kpi_average' => self::calculateKPIAverage($appraisal),
                    'competency_average' => self::calculateCompetencyAverage($appraisal),
                    'manager_rating' => $appraisal->manager_overall_rating ?? 0,
                    'hr_rating' => $appraisal->hr_overall_rating ?? 0,
                    'ceo_rating' => $appraisal->ceo_overall_rating ?? 0,
                    'status' => $appraisal->status,
                    'completed_at' => $appraisal->completed_at?->format('Y-m-d'),
                ];
            } else {
                $trendData[$quarter] = [
                    'quarter' => $quarter,
                    'overall_score' => null,
                    'competency_score' => null,
                    'managerial_score' => null,
                    'kpi_average' => null,
                    'competency_average' => null,
                    'manager_rating' => null,
                    'hr_rating' => null,
                    'ceo_rating' => null,
                    'status' => 'not_available',
                    'completed_at' => null,
                ];
            }
        }

        return $trendData;
    }

    /**
     * Get OKR trend data for specific quarters
     */
    public static function getOKRTrendData(int $employeeId, array $quarters): array
    {
        // Get goal templates for the quarters using the period field
        $goalTemplates = DB::table('goal_templates')
            ->whereIn('period', $quarters)
            ->pluck('id', 'period');

        $employeeGoals = EmployeeGoal::where('user_id', $employeeId)
            ->whereIn('goal_template_id', $goalTemplates->values())
            ->with(['goalItems', 'goalTemplate'])
            ->get();

        $trendData = [];
        
        foreach ($quarters as $quarter) {
            $templateId = $goalTemplates->get($quarter);
            $employeeGoal = $employeeGoals->firstWhere('goal_template_id', $templateId);
            
            if ($employeeGoal && $employeeGoal->goalItems->count() > 0) {
                $goalItems = $employeeGoal->goalItems;
                $totalGoals = $goalItems->count();
                $achievedGoals = $goalItems->where('achievement_status', 'achieved')->count();
                $achievementRate = $totalGoals > 0 ? ($achievedGoals / $totalGoals) * 100 : 0;
                
                $averageAchievementPercentage = $goalItems->avg('achievement_percentage') ?? 0;
                $averageSelfRating = $goalItems->avg('self_rating') ?? 0;
                $totalWeightage = $goalItems->sum('weightage') ?? 0;
                
                $trendData[$quarter] = [
                    'quarter' => $quarter,
                    'total_goals' => $totalGoals,
                    'achieved_goals' => $achievedGoals,
                    'achievement_rate' => round($achievementRate, 1),
                    'average_achievement_percentage' => round($averageAchievementPercentage, 1),
                    'average_self_rating' => round($averageSelfRating, 1),
                    'total_weightage' => $totalWeightage,
                    'status' => $employeeGoal->status,
                    'hr_status' => $employeeGoal->hr_status,
                    'submitted_at' => $employeeGoal->submitted_at?->format('Y-m-d'),
                ];
            } else {
                $trendData[$quarter] = [
                    'quarter' => $quarter,
                    'total_goals' => 0,
                    'achieved_goals' => 0,
                    'achievement_rate' => null,
                    'average_achievement_percentage' => null,
                    'average_self_rating' => null,
                    'total_weightage' => 0,
                    'status' => 'not_available',
                    'hr_status' => null,
                    'submitted_at' => null,
                ];
            }
        }

        return $trendData;
    }

    /**
     * Get development needs progression across quarters
     */
    public static function getDevelopmentNeedsProgression(int $employeeId, array $quarters): array
    {
        // Get appraisals using the stored period field
        $appraisals = Appraisal::where('user_id', $employeeId)
            ->whereNotNull('submitted_at')
            ->whereIn('period', $quarters)
            ->with(['trainingNeeds', 'competencies'])
            ->get()
            ->keyBy('period');

        $progressionData = [];
        $skillAreas = collect();
        $competencyProgression = [];

        foreach ($quarters as $quarter) {
            $appraisal = $appraisals->get($quarter);
            $trainingNeeds = $appraisal ? $appraisal->trainingNeeds : collect();
            $competencies = $appraisal ? $appraisal->competencies : collect();
            
            // Calculate competency averages for progression tracking
            $competencyAverage = $competencies->isNotEmpty() 
                ? round($competencies->avg('final_rating'), 2) 
                : null;
            
            $progressionData[$quarter] = [
                'quarter' => $quarter,
                'total_needs' => $trainingNeeds->count(),
                'high_priority' => $trainingNeeds->where('priority', 'High')->count(),
                'medium_priority' => $trainingNeeds->where('priority', 'Medium')->count(),
                'low_priority' => $trainingNeeds->where('priority', 'Low')->count(),
                'with_certificates' => $trainingNeeds->whereNotNull('certificate_path')->count(),
                'completion_rate' => $trainingNeeds->count() > 0 
                    ? round(($trainingNeeds->whereNotNull('certificate_path')->count() / $trainingNeeds->count()) * 100, 1)
                    : 0,
                'skill_areas' => $trainingNeeds->pluck('skill_area')->filter()->unique()->values()->toArray(),
                'competency_average' => $competencyAverage,
                'training_details' => $trainingNeeds->map(function ($need) {
                    return [
                        'skill_area' => $need->skill_area,
                        'priority' => $need->priority,
                        'completed' => !is_null($need->certificate_path),
                        'training_type' => $need->training_type ?? 'General',
                    ];
                })->toArray(),
            ];

            // Track competency progression
            if ($competencyAverage !== null) {
                $competencyProgression[$quarter] = $competencyAverage;
            }

            // Collect all skill areas for recurring theme analysis
            $skillAreas = $skillAreas->merge($trainingNeeds->pluck('skill_area')->filter());
        }

        // Identify recurring themes (appears in 2+ quarters)
        $recurringThemes = $skillAreas->countBy()->filter(function ($count) {
            return $count >= 2;
        })->sortByDesc(function ($count) {
            return $count;
        })->keys()->toArray();

        // Calculate development ROI and insights
        $developmentROI = self::calculateDevelopmentROI($progressionData, $appraisals->values());
        $competencyTrend = self::calculateCompetencyTrend($competencyProgression);

        return [
            'quarterly_data' => $progressionData,
            'recurring_themes' => $recurringThemes,
            'competency_progression' => $competencyProgression,
            'competency_trend' => $competencyTrend,
            'development_roi' => $developmentROI,
            'development_insights' => self::generateDevelopmentInsights($progressionData, $recurringThemes, $competencyTrend),
        ];
    }

    /**
     * Calculate correlation between OKR performance and appraisal ratings
     */
    public static function calculatePerformanceCorrelation(array $appraisalData, array $okrData): array
    {
        $correlationPairs = [];
        $performanceGaps = [];

        foreach ($appraisalData as $quarter => $appraisal) {
            $okr = $okrData[$quarter] ?? null;
            
            if ($appraisal['overall_score'] && $okr && $okr['achievement_rate']) {
                $correlationPairs[] = [
                    'appraisal_score' => $appraisal['overall_score'],
                    'okr_achievement' => $okr['achievement_rate'],
                ];

                // Identify significant gaps (>20% difference when normalized)
                $normalizedAppraisal = ($appraisal['overall_score'] / 5) * 100; // Convert 5-point scale to percentage
                $gap = abs($normalizedAppraisal - $okr['achievement_rate']);
                
                if ($gap > 20) {
                    $performanceGaps[] = [
                        'quarter' => $quarter,
                        'appraisal_percentage' => round($normalizedAppraisal, 1),
                        'okr_percentage' => $okr['achievement_rate'],
                        'gap' => round($gap, 1),
                        'type' => $normalizedAppraisal > $okr['achievement_rate'] ? 'appraisal_higher' : 'okr_higher',
                    ];
                }
            }
        }

        $correlation = count($correlationPairs) > 1 ? self::calculatePearsonCorrelation($correlationPairs) : null;

        return [
            'correlation_coefficient' => $correlation,
            'correlation_strength' => self::interpretCorrelationStrength($correlation),
            'performance_gaps' => $performanceGaps,
            'data_points' => count($correlationPairs),
        ];
    }

    /**
     * Generate automated performance insights with correlation analysis
     */
    public static function generatePerformanceInsights(array $appraisalData, array $okrData, array $quarters): array
    {
        $insights = [];
        $appraisalScores = array_filter(array_column($appraisalData, 'overall_score'));
        $okrRates = array_filter(array_column($okrData, 'achievement_rate'));

        // Performance correlation analysis
        $correlationAnalysis = self::calculatePerformanceCorrelation($appraisalData, $okrData);
        if ($correlationAnalysis['correlation_coefficient'] !== null) {
            $insights[] = [
                'type' => 'correlation',
                'message' => self::generateCorrelationMessage($correlationAnalysis),
                'correlation' => $correlationAnalysis,
                'priority' => 'high',
            ];
        }

        // Performance gaps analysis
        if (!empty($correlationAnalysis['performance_gaps'])) {
            foreach ($correlationAnalysis['performance_gaps'] as $gap) {
                $insights[] = [
                    'type' => 'performance_gap',
                    'message' => self::generateGapMessage($gap),
                    'gap_data' => $gap,
                    'priority' => $gap['gap'] > 30 ? 'high' : 'medium',
                ];
            }
        }

        // Trend analysis with enhanced indicators
        if (count($appraisalScores) >= 2) {
            $appraisalTrend = self::calculateTrend($appraisalScores);
            $insights[] = [
                'type' => 'appraisal_trend',
                'message' => self::generateTrendMessage('Appraisal performance', $appraisalTrend),
                'trend' => $appraisalTrend,
                'priority' => self::getTrendPriority($appraisalTrend),
            ];
        }

        if (count($okrRates) >= 2) {
            $okrTrend = self::calculateTrend($okrRates);
            $insights[] = [
                'type' => 'okr_trend',
                'message' => self::generateTrendMessage('OKR achievement', $okrTrend),
                'trend' => $okrTrend,
                'priority' => self::getTrendPriority($okrTrend),
            ];
        }

        // Performance consistency
        if (count($appraisalScores) >= 3) {
            $consistency = self::calculateConsistency($appraisalScores);
            $insights[] = [
                'type' => 'consistency',
                'message' => self::generateConsistencyMessage($consistency),
                'consistency_score' => $consistency,
                'priority' => $consistency < 60 ? 'medium' : 'low',
            ];
        }

        // Quarter-over-quarter performance indicators
        $quarterlyIndicators = self::generateQuarterlyIndicators($appraisalData, $okrData, $quarters);
        $insights = array_merge($insights, $quarterlyIndicators);

        // Sort insights by priority
        usort($insights, function($a, $b) {
            $priorityOrder = ['high' => 3, 'medium' => 2, 'low' => 1];
            return ($priorityOrder[$b['priority'] ?? 'low'] ?? 1) - ($priorityOrder[$a['priority'] ?? 'low'] ?? 1);
        });

        return $insights;
    }

    /**
     * Get the last four quarters based on current date
     */
    private static function getLastFourQuarters(): array
    {
        $quarters = [];
        $currentDate = Carbon::now();
        
        for ($i = 0; $i < 4; $i++) {
            $date = $currentDate->copy()->subQuarters($i);
            $year = $date->year;
            $quarter = ceil($date->month / 3);
            $quarters[] = "Q{$quarter} {$year}";
        }

        return array_reverse($quarters);
    }

    /**
     * Calculate average KPI rating for an appraisal
     */
    private static function calculateKPIAverage(Appraisal $appraisal): ?float
    {
        $kpis = $appraisal->kpis;
        if ($kpis->isEmpty()) {
            return null;
        }

        $ratings = $kpis->pluck('final_rating')->filter();
        return $ratings->isEmpty() ? null : round($ratings->avg(), 2);
    }

    /**
     * Calculate average competency rating for an appraisal
     */
    private static function calculateCompetencyAverage(Appraisal $appraisal): ?float
    {
        $competencies = $appraisal->competencies;
        if ($competencies->isEmpty()) {
            return null;
        }

        $ratings = $competencies->pluck('final_rating')->filter();
        return $ratings->isEmpty() ? null : round($ratings->avg(), 2);
    }

    /**
     * Calculate development ROI based on training completion and performance improvements
     */
    private static function calculateDevelopmentROI(array $progressionData, Collection $appraisals): array
    {
        $totalTrainingNeeds = 0;
        $completedTraining = 0;
        $performanceImprovement = 0;

        foreach ($progressionData as $data) {
            $totalTrainingNeeds += $data['total_needs'];
            $completedTraining += $data['with_certificates'];
        }

        // Calculate performance improvement between first and last available appraisal
        $sortedAppraisals = $appraisals->sortBy('period');
        $firstAppraisal = $sortedAppraisals->first();
        $lastAppraisal = $sortedAppraisals->last();

        if ($firstAppraisal && $lastAppraisal && $firstAppraisal->id !== $lastAppraisal->id) {
            $firstScore = $firstAppraisal->total_score ?? 0;
            $lastScore = $lastAppraisal->total_score ?? 0;
            $performanceImprovement = $lastScore - $firstScore;
        }

        return [
            'total_training_needs' => $totalTrainingNeeds,
            'completed_training' => $completedTraining,
            'completion_rate' => $totalTrainingNeeds > 0 ? round(($completedTraining / $totalTrainingNeeds) * 100, 1) : 0,
            'performance_improvement' => round($performanceImprovement, 2),
            'roi_indicator' => $completedTraining > 0 && $performanceImprovement > 0 ? 'positive' : 'neutral',
        ];
    }

    /**
     * Calculate Pearson correlation coefficient
     */
    private static function calculatePearsonCorrelation(array $pairs): ?float
    {
        $n = count($pairs);
        if ($n < 2) return null;

        $sumX = array_sum(array_column($pairs, 'appraisal_score'));
        $sumY = array_sum(array_column($pairs, 'okr_achievement'));
        $sumXY = 0;
        $sumX2 = 0;
        $sumY2 = 0;

        foreach ($pairs as $pair) {
            $sumXY += $pair['appraisal_score'] * $pair['okr_achievement'];
            $sumX2 += $pair['appraisal_score'] * $pair['appraisal_score'];
            $sumY2 += $pair['okr_achievement'] * $pair['okr_achievement'];
        }

        $numerator = ($n * $sumXY) - ($sumX * $sumY);
        $denominator = sqrt((($n * $sumX2) - ($sumX * $sumX)) * (($n * $sumY2) - ($sumY * $sumY)));

        return $denominator != 0 ? round($numerator / $denominator, 3) : null;
    }

    /**
     * Interpret correlation strength
     */
    private static function interpretCorrelationStrength(?float $correlation): string
    {
        if ($correlation === null) return 'insufficient_data';
        
        $abs = abs($correlation);
        if ($abs >= 0.7) return 'strong';
        if ($abs >= 0.3) return 'moderate';
        return 'weak';
    }

    /**
     * Calculate trend direction and strength
     */
    private static function calculateTrend(array $values): array
    {
        $n = count($values);
        if ($n < 2) return ['direction' => 'insufficient_data', 'strength' => 0];

        $first = reset($values);
        $last = end($values);
        $change = $last - $first;
        $percentChange = $first != 0 ? ($change / $first) * 100 : 0;

        $direction = 'stable';
        if ($percentChange > 5) $direction = 'improving';
        elseif ($percentChange < -5) $direction = 'declining';

        return [
            'direction' => $direction,
            'change' => round($change, 2),
            'percent_change' => round($percentChange, 1),
            'strength' => abs($percentChange),
        ];
    }

    /**
     * Calculate performance consistency (lower standard deviation = more consistent)
     */
    private static function calculateConsistency(array $values): float
    {
        $mean = array_sum($values) / count($values);
        $variance = array_sum(array_map(function($x) use ($mean) {
            return pow($x - $mean, 2);
        }, $values)) / count($values);
        
        $stdDev = sqrt($variance);
        
        // Convert to consistency score (0-100, higher = more consistent)
        $maxPossibleStdDev = 2.5; // Assuming 5-point scale, max std dev would be around 2.5
        $consistencyScore = max(0, 100 - (($stdDev / $maxPossibleStdDev) * 100));
        
        return round($consistencyScore, 1);
    }

    /**
     * Generate trend message
     */
    private static function generateTrendMessage(string $metric, array $trend): string
    {
        $direction = $trend['direction'];
        $change = abs($trend['percent_change']);

        switch ($direction) {
            case 'improving':
                return "{$metric} is trending upward with a {$change}% improvement.";
            case 'declining':
                return "{$metric} is trending downward with a {$change}% decline.";
            case 'stable':
                return "{$metric} remains relatively stable with minimal variation.";
            default:
                return "{$metric} trend cannot be determined due to insufficient data.";
        }
    }

    /**
     * Generate consistency message
     */
    private static function generateConsistencyMessage(float $consistency): string
    {
        if ($consistency >= 80) {
            return "Performance shows high consistency across quarters.";
        } elseif ($consistency >= 60) {
            return "Performance shows moderate consistency with some variation.";
        } else {
            return "Performance shows significant variation across quarters.";
        }
    }

    /**
     * Calculate competency trend across quarters
     */
    private static function calculateCompetencyTrend(array $competencyProgression): array
    {
        if (count($competencyProgression) < 2) {
            return [
                'direction' => 'insufficient_data',
                'change' => 0,
                'percent_change' => 0,
                'strength' => 0,
            ];
        }

        $values = array_values($competencyProgression);
        $first = reset($values);
        $last = end($values);
        $change = $last - $first;
        $percentChange = $first != 0 ? ($change / $first) * 100 : 0;

        $direction = 'stable';
        if ($percentChange > 5) $direction = 'improving';
        elseif ($percentChange < -5) $direction = 'declining';

        return [
            'direction' => $direction,
            'change' => round($change, 2),
            'percent_change' => round($percentChange, 1),
            'strength' => abs($percentChange),
            'quarters_tracked' => count($competencyProgression),
        ];
    }

    /**
     * Generate development insights based on progression data
     */
    private static function generateDevelopmentInsights(array $progressionData, array $recurringThemes, array $competencyTrend): array
    {
        $insights = [];

        // Training completion insights
        $totalNeeds = array_sum(array_column($progressionData, 'total_needs'));
        $totalCompleted = array_sum(array_column($progressionData, 'with_certificates'));
        $overallCompletionRate = $totalNeeds > 0 ? ($totalCompleted / $totalNeeds) * 100 : 0;

        if ($overallCompletionRate >= 80) {
            $insights[] = [
                'type' => 'training_completion',
                'level' => 'positive',
                'message' => "Excellent training completion rate of {$overallCompletionRate}%. Employee is highly engaged in development activities.",
                'metric' => $overallCompletionRate,
            ];
        } elseif ($overallCompletionRate >= 50) {
            $insights[] = [
                'type' => 'training_completion',
                'level' => 'moderate',
                'message' => "Good training completion rate of {$overallCompletionRate}%. Consider providing additional support for incomplete training.",
                'metric' => $overallCompletionRate,
            ];
        } else {
            $insights[] = [
                'type' => 'training_completion',
                'level' => 'concern',
                'message' => "Low training completion rate of {$overallCompletionRate}%. Review training accessibility and employee engagement.",
                'metric' => $overallCompletionRate,
            ];
        }

        // Recurring themes insights
        if (!empty($recurringThemes)) {
            $topTheme = $recurringThemes[0];
            $insights[] = [
                'type' => 'recurring_themes',
                'level' => 'info',
                'message' => "Recurring development need identified: {$topTheme}. Consider focused development program.",
                'themes' => array_slice($recurringThemes, 0, 3), // Top 3 themes
            ];
        }

        // Competency progression insights
        if ($competencyTrend['direction'] !== 'insufficient_data') {
            $direction = $competencyTrend['direction'];
            $change = abs($competencyTrend['percent_change']);
            
            if ($direction === 'improving') {
                $insights[] = [
                    'type' => 'competency_trend',
                    'level' => 'positive',
                    'message' => "Competency scores are improving by {$change}%. Development efforts are showing positive results.",
                    'trend' => $competencyTrend,
                ];
            } elseif ($direction === 'declining') {
                $insights[] = [
                    'type' => 'competency_trend',
                    'level' => 'concern',
                    'message' => "Competency scores are declining by {$change}%. Additional support may be needed.",
                    'trend' => $competencyTrend,
                ];
            } else {
                $insights[] = [
                    'type' => 'competency_trend',
                    'level' => 'neutral',
                    'message' => "Competency scores remain stable. Consider new challenges to drive growth.",
                    'trend' => $competencyTrend,
                ];
            }
        }

        // Development ROI insights
        $quarters = array_keys($progressionData);
        if (count($quarters) >= 2) {
            $firstQuarter = $progressionData[$quarters[0]];
            $lastQuarter = $progressionData[end($quarters)];
            
            $needsReduction = $firstQuarter['total_needs'] - $lastQuarter['total_needs'];
            if ($needsReduction > 0) {
                $insights[] = [
                    'type' => 'development_roi',
                    'level' => 'positive',
                    'message' => "Development needs reduced by {$needsReduction} items, indicating successful skill building.",
                    'reduction' => $needsReduction,
                ];
            }
        }

        return $insights;
    }

    /**
     * Get detailed OKR analysis for a specific employee and quarter
     */
    public static function getEmployeeOkrDetails($employeeId, $quarter)
    {
        // Parse quarter (e.g., "2024-Q1")
        [$year, $quarterNum] = explode('-Q', $quarter);
        $quarterNum = (int) $quarterNum;
        
        // Calculate quarter date range
        $startMonth = ($quarterNum - 1) * 3 + 1;
        $endMonth = $quarterNum * 3;
        
        $startDate = Carbon::create($year, $startMonth, 1)->startOfMonth();
        $endDate = Carbon::create($year, $endMonth, 1)->endOfMonth();

        // Get OKR data for the quarter
        $goals = EmployeeGoal::where('user_id', $employeeId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['goalItems'])
            ->get();

        return [
            'goals' => $goals,
            'quarter_summary' => [
                'total_goals' => $goals->count(),
                'completed_goals' => $goals->where('status', 'completed')->count(),
                'average_achievement' => $goals->avg('achievement_percentage') ?? 0,
            ]
        ];
    }

    /**
     * Get detailed competency analysis for a specific employee and quarter
     */
    public static function getEmployeeCompetencyDetails($employeeId, $quarter)
    {
        // Parse quarter (e.g., "2024-Q1")
        [$year, $quarterNum] = explode('-Q', $quarter);
        $quarterNum = (int) $quarterNum;
        
        // Calculate quarter date range
        $startMonth = ($quarterNum - 1) * 3 + 1;
        $endMonth = $quarterNum * 3;
        
        $startDate = Carbon::create($year, $startMonth, 1)->startOfMonth();
        $endDate = Carbon::create($year, $endMonth, 1)->endOfMonth();

        // Get appraisals for the quarter
        $appraisals = Appraisal::where('user_id', $employeeId)
            ->whereBetween('submitted_at', [$startDate, $endDate])
            ->with(['competencies'])
            ->get();

        return [
            'appraisals' => $appraisals,
            'quarter_summary' => [
                'total_appraisals' => $appraisals->count(),
                'average_score' => $appraisals->avg('total_score') ?? 0,
                'competency_count' => $appraisals->sum(function($appraisal) {
                    return $appraisal->competencies ? $appraisal->competencies->count() : 0;
                }),
            ]
        ];
    }

    /**
     * Generate correlation message based on analysis
     */
    private static function generateCorrelationMessage(array $correlationAnalysis): string
    {
        $coefficient = $correlationAnalysis['correlation_coefficient'];
        $strength = $correlationAnalysis['correlation_strength'];
        $dataPoints = $correlationAnalysis['data_points'];

        $strengthMessages = [
            'strong' => 'Strong alignment between appraisal scores and OKR achievements indicates consistent performance evaluation.',
            'moderate' => 'Moderate alignment between appraisal scores and OKR achievements suggests generally consistent performance.',
            'weak' => 'Weak alignment between appraisal scores and OKR achievements may indicate evaluation inconsistencies.',
            'insufficient_data' => 'Insufficient data points to determine performance correlation.',
        ];

        $message = $strengthMessages[$strength] ?? 'Performance correlation analysis completed.';
        
        if ($coefficient !== null) {
            $message .= " (Correlation: " . number_format($coefficient, 2) . " based on {$dataPoints} quarters)";
        }

        return $message;
    }

    /**
     * Generate performance gap message
     */
    private static function generateGapMessage(array $gap): string
    {
        $quarter = $gap['quarter'];
        $gapSize = $gap['gap'];
        $type = $gap['type'];

        if ($type === 'appraisal_higher') {
            return "In {$quarter}, appraisal score ({$gap['appraisal_percentage']}%) significantly exceeded OKR achievement ({$gap['okr_percentage']}%) by {$gapSize}%. Consider reviewing goal difficulty or achievement criteria.";
        } else {
            return "In {$quarter}, OKR achievement ({$gap['okr_percentage']}%) significantly exceeded appraisal score ({$gap['appraisal_percentage']}%) by {$gapSize}%. Consider reviewing appraisal criteria or goal alignment.";
        }
    }

    /**
     * Get trend priority based on direction and strength
     */
    private static function getTrendPriority(array $trend): string
    {
        $direction = $trend['direction'];
        $strength = $trend['strength'];

        if ($direction === 'declining' && $strength > 15) {
            return 'high';
        } elseif ($direction === 'improving' && $strength > 15) {
            return 'medium';
        } else {
            return 'low';
        }
    }

    /**
     * Generate quarterly performance indicators
     */
    private static function generateQuarterlyIndicators(array $appraisalData, array $okrData, array $quarters): array
    {
        $indicators = [];
        
        for ($i = 1; $i < count($quarters); $i++) {
            $currentQuarter = $quarters[$i];
            $previousQuarter = $quarters[$i - 1];
            
            $currentAppraisal = $appraisalData[$currentQuarter]['overall_score'] ?? null;
            $previousAppraisal = $appraisalData[$previousQuarter]['overall_score'] ?? null;
            
            $currentOKR = $okrData[$currentQuarter]['achievement_rate'] ?? null;
            $previousOKR = $okrData[$previousQuarter]['achievement_rate'] ?? null;

            // Appraisal quarter-over-quarter change
            if ($currentAppraisal !== null && $previousAppraisal !== null) {
                $appraisalChange = $currentAppraisal - $previousAppraisal;
                $appraisalChangePercent = $previousAppraisal != 0 ? ($appraisalChange / $previousAppraisal) * 100 : 0;
                
                if (abs($appraisalChangePercent) > 10) {
                    $direction = $appraisalChange > 0 ? 'improved' : 'declined';
                    $indicators[] = [
                        'type' => 'quarterly_change',
                        'metric' => 'appraisal',
                        'quarter' => $currentQuarter,
                        'message' => "Appraisal score {$direction} by " . number_format(abs($appraisalChangePercent), 1) . "% from {$previousQuarter} to {$currentQuarter}.",
                        'change' => $appraisalChange,
                        'change_percent' => $appraisalChangePercent,
                        'priority' => abs($appraisalChangePercent) > 20 ? 'high' : 'medium',
                    ];
                }
            }

            // OKR quarter-over-quarter change
            if ($currentOKR !== null && $previousOKR !== null) {
                $okrChange = $currentOKR - $previousOKR;
                $okrChangePercent = $previousOKR != 0 ? ($okrChange / $previousOKR) * 100 : 0;
                
                if (abs($okrChangePercent) > 15) {
                    $direction = $okrChange > 0 ? 'improved' : 'declined';
                    $indicators[] = [
                        'type' => 'quarterly_change',
                        'metric' => 'okr',
                        'quarter' => $currentQuarter,
                        'message' => "OKR achievement {$direction} by " . number_format(abs($okrChangePercent), 1) . "% from {$previousQuarter} to {$currentQuarter}.",
                        'change' => $okrChange,
                        'change_percent' => $okrChangePercent,
                        'priority' => abs($okrChangePercent) > 25 ? 'high' : 'medium',
                    ];
                }
            }
        }

        return $indicators;
    }

    /**
     * Get performance trend indicators for chart visualization
     */
    public static function getPerformanceTrendIndicators(array $performanceData): array
    {
        $indicators = [];
        
        if (count($performanceData) < 2) {
            return $indicators;
        }

        // Calculate overall trends
        $appraisalScores = array_filter(array_column($performanceData, 'appraisal_score'));
        $okrRates = array_filter(array_column($performanceData, 'okr_achievement_rate'));
        $quarters = array_column($performanceData, 'quarter');

        if (count($appraisalScores) >= 2) {
            $appraisalTrend = self::calculateTrend($appraisalScores);
            $firstScore = reset($appraisalScores);
            $lastScore = end($appraisalScores);
            $firstQuarter = reset($quarters);
            $lastQuarter = end($quarters);
            $quartersCount = count($appraisalScores);
            
            $indicators['appraisal_trend'] = [
                'direction' => $appraisalTrend['direction'],
                'strength' => $appraisalTrend['strength'],
                'change' => $appraisalTrend['change'],
                'icon' => self::getTrendIcon($appraisalTrend['direction']),
                'color' => self::getTrendColor($appraisalTrend['direction']),
                'first_value' => $firstScore,
                'last_value' => $lastScore,
                'first_quarter' => $firstQuarter,
                'last_quarter' => $lastQuarter,
                'quarters_count' => $quartersCount,
                'formatted_change' => self::formatChange($appraisalTrend['change'], 'points'),
                'context_text' => self::generateContextText($firstScore, $lastScore, $firstQuarter, $lastQuarter, $quartersCount, 'points'),
            ];
        }

        if (count($okrRates) >= 2) {
            $okrTrend = self::calculateTrend($okrRates);
            $firstRate = reset($okrRates);
            $lastRate = end($okrRates);
            $firstQuarter = reset($quarters);
            $lastQuarter = end($quarters);
            $quartersCount = count($okrRates);
            
            $indicators['okr_trend'] = [
                'direction' => $okrTrend['direction'],
                'strength' => $okrTrend['strength'],
                'change' => $okrTrend['change'],
                'icon' => self::getTrendIcon($okrTrend['direction']),
                'color' => self::getTrendColor($okrTrend['direction']),
                'first_value' => $firstRate,
                'last_value' => $lastRate,
                'first_quarter' => $firstQuarter,
                'last_quarter' => $lastQuarter,
                'quarters_count' => $quartersCount,
                'formatted_change' => self::formatChange($okrTrend['change'], 'percentage'),
                'context_text' => self::generateContextText($firstRate, $lastRate, $firstQuarter, $lastQuarter, $quartersCount, 'percentage'),
            ];
        }

        // Add performance consistency indicator
        if (count($appraisalScores) >= 3) {
            $consistency = self::calculateConsistency($appraisalScores);
            $indicators['consistency'] = [
                'score' => $consistency,
                'level' => $consistency >= 80 ? 'high' : ($consistency >= 60 ? 'medium' : 'low'),
                'color' => $consistency >= 80 ? 'green' : ($consistency >= 60 ? 'yellow' : 'red'),
            ];
        }

        return $indicators;
    }

    /**
     * Get trend icon based on direction
     */
    private static function getTrendIcon(string $direction): string
    {
        return match($direction) {
            'improving' => '↗',
            'declining' => '↘',
            'stable' => '→',
            default => '?',
        };
    }

    /**
     * Get trend color based on direction
     */
    private static function getTrendColor(string $direction): string
    {
        return match($direction) {
            'improving' => 'green',
            'declining' => 'red',
            'stable' => 'blue',
            default => 'gray',
        };
    }

    /**
     * Format change value with appropriate unit
     */
    private static function formatChange(float $change, string $unit): string
    {
        $sign = $change > 0 ? '+' : '';
        
        if ($unit === 'percentage') {
            return $sign . number_format($change, 1) . '%';
        } else {
            return $sign . number_format($change, 1) . ' points';
        }
    }

    /**
     * Generate contextual explanation text for trend
     */
    private static function generateContextText(float $firstValue, float $lastValue, string $firstQuarter, string $lastQuarter, int $quartersCount, string $unit): string
    {
        $formattedFirst = $unit === 'percentage' ? number_format($firstValue, 1) . '%' : number_format($firstValue, 1);
        $formattedLast = $unit === 'percentage' ? number_format($lastValue, 1) . '%' : number_format($lastValue, 1);
        
        $quarterText = $quartersCount === 2 ? '2 quarters' : "{$quartersCount} quarters";
        
        return "From {$formattedFirst} to {$formattedLast} over {$quarterText}";
    }
}