<?php

namespace App\Services;

class ChartDataProvider
{
    /**
     * Format performance trend data for Chart.js line charts
     */
    public static function formatPerformanceTrendChart(array $appraisalData, array $okrData, array $quarters): array
    {
        $labels = $quarters;
        
        // Extract appraisal scores
        $appraisalScores = [];
        $competencyScores = [];
        $managerialScores = [];
        
        foreach ($quarters as $quarter) {
            $appraisalScores[] = $appraisalData[$quarter]['overall_score'] ?? null;
            $competencyScores[] = $appraisalData[$quarter]['competency_score'] ?? null;
            $managerialScores[] = $appraisalData[$quarter]['managerial_score'] ?? null;
        }
        
        // Extract OKR achievement rates
        $okrRates = [];
        foreach ($quarters as $quarter) {
            $okrRates[] = $okrData[$quarter]['achievement_rate'] ?? null;
        }

        return [
            'type' => 'line',
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Overall Appraisal Score',
                        'data' => $appraisalScores,
                        'borderColor' => '#667eea',
                        'backgroundColor' => 'rgba(102, 126, 234, 0.1)',
                        'borderWidth' => 3,
                        'fill' => false,
                        'tension' => 0.4,
                        'pointRadius' => 6,
                        'pointHoverRadius' => 8,
                    ],
                    [
                        'label' => 'OKR Achievement Rate (%)',
                        'data' => $okrRates,
                        'borderColor' => '#f093fb',
                        'backgroundColor' => 'rgba(240, 147, 251, 0.1)',
                        'borderWidth' => 3,
                        'fill' => false,
                        'tension' => 0.4,
                        'pointRadius' => 6,
                        'pointHoverRadius' => 8,
                        'yAxisID' => 'y1',
                    ],
                    [
                        'label' => 'Competency Score',
                        'data' => $competencyScores,
                        'borderColor' => '#4facfe',
                        'backgroundColor' => 'rgba(79, 172, 254, 0.1)',
                        'borderWidth' => 2,
                        'fill' => false,
                        'tension' => 0.4,
                        'pointRadius' => 4,
                        'pointHoverRadius' => 6,
                        'borderDash' => [5, 5],
                    ],
                    [
                        'label' => 'Managerial Score',
                        'data' => $managerialScores,
                        'borderColor' => '#00f2fe',
                        'backgroundColor' => 'rgba(0, 242, 254, 0.1)',
                        'borderWidth' => 2,
                        'fill' => false,
                        'tension' => 0.4,
                        'pointRadius' => 4,
                        'pointHoverRadius' => 6,
                        'borderDash' => [5, 5],
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'interaction' => [
                    'mode' => 'index',
                    'intersect' => false,
                ],
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Performance Trends Over Time',
                        'font' => ['size' => 16, 'weight' => 'bold'],
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'top',
                    ],
                    'tooltip' => [
                        'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                        'titleColor' => '#fff',
                        'bodyColor' => '#fff',
                        'borderColor' => '#667eea',
                        'borderWidth' => 1,
                    ],
                ],
                'scales' => [
                    'x' => [
                        'display' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Quarter',
                        ],
                        'grid' => [
                            'display' => false,
                        ],
                    ],
                    'y' => [
                        'type' => 'linear',
                        'display' => true,
                        'position' => 'left',
                        'title' => [
                            'display' => true,
                            'text' => 'Appraisal Score (1-5)',
                        ],
                        'min' => 0,
                        'max' => 5,
                        'grid' => [
                            'color' => 'rgba(0, 0, 0, 0.1)',
                        ],
                    ],
                    'y1' => [
                        'type' => 'linear',
                        'display' => true,
                        'position' => 'right',
                        'title' => [
                            'display' => true,
                            'text' => 'Achievement Rate (%)',
                        ],
                        'min' => 0,
                        'max' => 100,
                        'grid' => [
                            'drawOnChartArea' => false,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Format development needs progression for bar chart
     */
    public static function formatDevelopmentProgressionChart(array $developmentData): array
    {
        if (empty($developmentData) || !isset($developmentData['quarterly_data'])) {
            throw new \InvalidArgumentException('Development data must contain quarterly_data');
        }

        $quarters = array_keys($developmentData['quarterly_data']);
        if (empty($quarters)) {
            throw new \InvalidArgumentException('No quarterly data found in development data');
        }

        $totalNeeds = [];
        $highPriority = [];
        $completedTraining = [];

        foreach ($quarters as $quarter) {
            $data = $developmentData['quarterly_data'][$quarter] ?? [];
            $totalNeeds[] = $data['total_needs'] ?? 0;
            $highPriority[] = $data['high_priority'] ?? 0;
            $completedTraining[] = $data['with_certificates'] ?? 0;
        }

        return [
            'type' => 'bar',
            'data' => [
                'labels' => $quarters,
                'datasets' => [
                    [
                        'label' => 'Total Development Needs',
                        'data' => $totalNeeds,
                        'backgroundColor' => 'rgba(255, 99, 132, 0.6)',
                        'borderColor' => 'rgba(255, 99, 132, 1)',
                        'borderWidth' => 1,
                    ],
                    [
                        'label' => 'High Priority Needs',
                        'data' => $highPriority,
                        'backgroundColor' => 'rgba(255, 159, 64, 0.6)',
                        'borderColor' => 'rgba(255, 159, 64, 1)',
                        'borderWidth' => 1,
                    ],
                    [
                        'label' => 'Completed Training',
                        'data' => $completedTraining,
                        'backgroundColor' => 'rgba(75, 192, 192, 0.6)',
                        'borderColor' => 'rgba(75, 192, 192, 1)',
                        'borderWidth' => 1,
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Development Needs Progression',
                        'font' => ['size' => 16, 'weight' => 'bold'],
                        'color' => '#374151',
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'top',
                        'labels' => [
                            'usePointStyle' => true,
                            'padding' => 20,
                            'color' => '#374151',
                        ],
                    ],
                    'tooltip' => [
                        'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                        'titleColor' => '#fff',
                        'bodyColor' => '#fff',
                        'borderColor' => '#667eea',
                        'borderWidth' => 1,
                        'cornerRadius' => 6,
                    ],
                ],
                'scales' => [
                    'x' => [
                        'display' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Quarter',
                            'color' => '#374151',
                            'font' => ['size' => 12, 'weight' => 'bold'],
                        ],
                        'ticks' => [
                            'color' => '#6B7280',
                        ],
                        'grid' => [
                            'display' => false,
                        ],
                    ],
                    'y' => [
                        'display' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Number of Items',
                            'color' => '#374151',
                            'font' => ['size' => 12, 'weight' => 'bold'],
                        ],
                        'beginAtZero' => true,
                        'ticks' => [
                            'color' => '#6B7280',
                            'stepSize' => 1,
                        ],
                        'grid' => [
                            'color' => 'rgba(0, 0, 0, 0.1)',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Format competency progression trend chart
     */
    public static function formatCompetencyProgressionChart(array $competencyProgression): array
    {
        $quarters = array_keys($competencyProgression);
        $scores = array_values($competencyProgression);

        return [
            'type' => 'line',
            'data' => [
                'labels' => $quarters,
                'datasets' => [
                    [
                        'label' => 'Competency Score',
                        'data' => $scores,
                        'borderColor' => '#8b5cf6',
                        'backgroundColor' => 'rgba(139, 92, 246, 0.1)',
                        'borderWidth' => 3,
                        'fill' => true,
                        'tension' => 0.4,
                        'pointRadius' => 6,
                        'pointHoverRadius' => 8,
                        'pointBackgroundColor' => '#8b5cf6',
                        'pointBorderColor' => '#fff',
                        'pointBorderWidth' => 2,
                        'spanGaps' => true,
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Competency Score Progression',
                        'font' => ['size' => 16, 'weight' => 'bold'],
                        'color' => '#374151',
                    ],
                    'legend' => [
                        'display' => false,
                    ],
                    'tooltip' => [
                        'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                        'titleColor' => '#fff',
                        'bodyColor' => '#fff',
                        'borderColor' => '#8b5cf6',
                        'borderWidth' => 1,
                        'cornerRadius' => 6,
                        'callbacks' => [
                            'label' => 'function(context) {
                                return "Competency Score: " + context.parsed.y + "/5.0";
                            }',
                        ],
                    ],
                ],
                'scales' => [
                    'x' => [
                        'display' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Quarter',
                            'color' => '#374151',
                            'font' => ['size' => 12, 'weight' => 'bold'],
                        ],
                        'ticks' => [
                            'color' => '#6B7280',
                        ],
                        'grid' => [
                            'display' => false,
                        ],
                    ],
                    'y' => [
                        'display' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Score (1-5)',
                            'color' => '#374151',
                            'font' => ['size' => 12, 'weight' => 'bold'],
                        ],
                        'min' => 0,
                        'max' => 5,
                        'ticks' => [
                            'stepSize' => 1,
                            'color' => '#6B7280',
                            'callback' => 'function(value) { return value + "/5"; }',
                        ],
                        'grid' => [
                            'color' => 'rgba(0, 0, 0, 0.1)',
                        ],
                    ],
                ],
                'elements' => [
                    'point' => [
                        'hoverRadius' => 8,
                    ],
                    'line' => [
                        'tension' => 0.4,
                    ],
                ],
            ],
        ];
    }

    /**
     * Format training completion rate doughnut chart
     */
    public static function formatTrainingCompletionChart(array $developmentData): array
    {
        if (empty($developmentData) || !isset($developmentData['quarterly_data'])) {
            throw new \InvalidArgumentException('Development data must contain quarterly_data');
        }

        $totalNeeds = 0;
        $completedTraining = 0;

        foreach ($developmentData['quarterly_data'] as $data) {
            $totalNeeds += $data['total_needs'] ?? 0;
            $completedTraining += $data['with_certificates'] ?? 0;
        }

        $pendingTraining = $totalNeeds - $completedTraining;
        $completionRate = $totalNeeds > 0 ? round(($completedTraining / $totalNeeds) * 100, 1) : 0;

        return [
            'type' => 'doughnut',
            'data' => [
                'labels' => ['Completed Training', 'Pending Training'],
                'datasets' => [
                    [
                        'data' => [$completedTraining, $pendingTraining],
                        'backgroundColor' => [
                            'rgba(34, 197, 94, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                        ],
                        'borderColor' => [
                            'rgba(34, 197, 94, 1)',
                            'rgba(239, 68, 68, 1)',
                        ],
                        'borderWidth' => 2,
                        'hoverOffset' => 4,
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => "Training Completion Rate: {$completionRate}%",
                        'font' => ['size' => 16, 'weight' => 'bold'],
                        'color' => '#374151',
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'bottom',
                        'labels' => [
                            'usePointStyle' => true,
                            'padding' => 20,
                            'color' => '#374151',
                        ],
                    ],
                    'tooltip' => [
                        'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                        'titleColor' => '#fff',
                        'bodyColor' => '#fff',
                        'borderColor' => '#667eea',
                        'borderWidth' => 1,
                        'cornerRadius' => 6,
                        'callbacks' => [
                            'label' => 'function(context) {
                                const label = context.label || "";
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return label + ": " + value + " (" + percentage + "%)";
                            }',
                        ],
                    ],
                ],
                'cutout' => '60%',
            ],
        ];
    }

    /**
     * Format development ROI metrics chart
     */
    public static function formatDevelopmentROIChart(array $developmentROI, array $competencyTrend): array
    {
        $completionRate = $developmentROI['completion_rate'] ?? 0;
        $performanceImprovement = $developmentROI['performance_improvement'] ?? 0;
        $competencyChange = $competencyTrend['percent_change'] ?? 0;

        return [
            'type' => 'radar',
            'data' => [
                'labels' => [
                    'Training Completion Rate',
                    'Performance Improvement',
                    'Competency Growth',
                    'Development Engagement',
                    'Skill Application',
                ],
                'datasets' => [
                    [
                        'label' => 'Development ROI Metrics',
                        'data' => [
                            $completionRate,
                            max(0, min(100, ($performanceImprovement + 2.5) * 20)), // Normalize to 0-100
                            max(0, min(100, ($competencyChange + 50))), // Normalize to 0-100
                            min(100, $completionRate * 1.2), // Engagement based on completion
                            min(100, $completionRate * 0.8 + ($performanceImprovement * 10)), // Application metric
                        ],
                        'backgroundColor' => 'rgba(99, 102, 241, 0.2)',
                        'borderColor' => 'rgba(99, 102, 241, 1)',
                        'borderWidth' => 2,
                        'pointBackgroundColor' => 'rgba(99, 102, 241, 1)',
                        'pointBorderColor' => '#fff',
                        'pointBorderWidth' => 2,
                        'pointHoverBackgroundColor' => '#fff',
                        'pointHoverBorderColor' => 'rgba(99, 102, 241, 1)',
                        'pointRadius' => 4,
                        'pointHoverRadius' => 6,
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Development ROI Analysis',
                        'font' => ['size' => 16, 'weight' => 'bold'],
                        'color' => '#374151',
                    ],
                    'legend' => [
                        'display' => false,
                    ],
                    'tooltip' => [
                        'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                        'titleColor' => '#fff',
                        'bodyColor' => '#fff',
                        'borderColor' => '#6366f1',
                        'borderWidth' => 1,
                        'cornerRadius' => 6,
                    ],
                ],
                'scales' => [
                    'r' => [
                        'beginAtZero' => true,
                        'min' => 0,
                        'max' => 100,
                        'ticks' => [
                            'stepSize' => 20,
                            'color' => '#6B7280',
                            'backdropColor' => 'transparent',
                        ],
                        'grid' => [
                            'color' => 'rgba(0, 0, 0, 0.1)',
                        ],
                        'angleLines' => [
                            'color' => 'rgba(0, 0, 0, 0.1)',
                        ],
                        'pointLabels' => [
                            'color' => '#374151',
                            'font' => [
                                'size' => 11,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Format competency breakdown as radar chart
     */
    public static function formatCompetencyRadarChart(array $appraisalData, string $quarter): array
    {
        // This would need actual competency data from the appraisal
        // For now, we'll create a placeholder structure
        $competencyNames = [
            'Communication',
            'Problem Solving',
            'Leadership',
            'Technical Skills',
            'Teamwork',
            'Innovation',
        ];

        $competencyScores = [4.2, 3.8, 4.5, 4.0, 4.3, 3.9]; // Placeholder data

        return [
            'type' => 'radar',
            'data' => [
                'labels' => $competencyNames,
                'datasets' => [
                    [
                        'label' => "Competency Scores - {$quarter}",
                        'data' => $competencyScores,
                        'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                        'borderColor' => 'rgba(54, 162, 235, 1)',
                        'borderWidth' => 2,
                        'pointBackgroundColor' => 'rgba(54, 162, 235, 1)',
                        'pointBorderColor' => '#fff',
                        'pointHoverBackgroundColor' => '#fff',
                        'pointHoverBorderColor' => 'rgba(54, 162, 235, 1)',
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => "Competency Breakdown - {$quarter}",
                        'font' => ['size' => 16, 'weight' => 'bold'],
                    ],
                ],
                'scales' => [
                    'r' => [
                        'beginAtZero' => true,
                        'min' => 0,
                        'max' => 5,
                        'ticks' => [
                            'stepSize' => 1,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Format OKR achievement rates as doughnut chart
     */
    public static function formatOKRAchievementChart(array $okrData, string $quarter): array
    {
        $quarterData = $okrData[$quarter] ?? null;
        
        if (!$quarterData || $quarterData['total_goals'] === 0) {
            return [
                'type' => 'doughnut',
                'data' => [
                    'labels' => ['No Data'],
                    'datasets' => [
                        [
                            'data' => [1],
                            'backgroundColor' => ['rgba(200, 200, 200, 0.6)'],
                            'borderColor' => ['rgba(200, 200, 200, 1)'],
                            'borderWidth' => 1,
                        ],
                    ],
                ],
                'options' => [
                    'responsive' => true,
                    'maintainAspectRatio' => false,
                    'plugins' => [
                        'title' => [
                            'display' => true,
                            'text' => "OKR Achievement - {$quarter}",
                            'font' => ['size' => 16, 'weight' => 'bold'],
                        ],
                        'legend' => [
                            'display' => false,
                        ],
                    ],
                ],
            ];
        }

        $achievedGoals = $quarterData['achieved_goals'];
        $totalGoals = $quarterData['total_goals'];
        $pendingGoals = $totalGoals - $achievedGoals;

        return [
            'type' => 'doughnut',
            'data' => [
                'labels' => ['Achieved Goals', 'Pending Goals'],
                'datasets' => [
                    [
                        'data' => [$achievedGoals, $pendingGoals],
                        'backgroundColor' => [
                            'rgba(75, 192, 192, 0.6)',
                            'rgba(255, 99, 132, 0.6)',
                        ],
                        'borderColor' => [
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 99, 132, 1)',
                        ],
                        'borderWidth' => 1,
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => "OKR Achievement - {$quarter}",
                        'font' => ['size' => 16, 'weight' => 'bold'],
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'bottom',
                    ],
                    'tooltip' => [
                        'callbacks' => [
                            'label' => "function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }",
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Format correlation scatter plot
     */
    public static function formatCorrelationScatterChart(array $correlationData): array
    {
        $scatterData = [];
        
        foreach ($correlationData as $data) {
            if (isset($data['appraisal_score']) && isset($data['okr_achievement'])) {
                $scatterData[] = [
                    'x' => $data['appraisal_score'],
                    'y' => $data['okr_achievement'],
                ];
            }
        }

        return [
            'type' => 'scatter',
            'data' => [
                'datasets' => [
                    [
                        'label' => 'Appraisal vs OKR Performance',
                        'data' => $scatterData,
                        'backgroundColor' => 'rgba(153, 102, 255, 0.6)',
                        'borderColor' => 'rgba(153, 102, 255, 1)',
                        'borderWidth' => 1,
                        'pointRadius' => 8,
                        'pointHoverRadius' => 10,
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Appraisal Score vs OKR Achievement Correlation',
                        'font' => ['size' => 16, 'weight' => 'bold'],
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'top',
                    ],
                ],
                'scales' => [
                    'x' => [
                        'display' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Appraisal Score (1-5)',
                        ],
                        'min' => 0,
                        'max' => 5,
                    ],
                    'y' => [
                        'display' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'OKR Achievement Rate (%)',
                        ],
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
            ],
        ];
    }

    /**
     * Format simple comparison bar chart
     */
    public static function formatComparisonBarChart(array $appraisalData, array $okrData, array $quarters): array
    {
        $appraisalScores = [];
        $okrRates = [];

        foreach ($quarters as $quarter) {
            // Convert appraisal scores to percentage for comparison
            $appraisalScore = $appraisalData[$quarter]['overall_score'] ?? null;
            $appraisalScores[] = $appraisalScore ? ($appraisalScore / 5) * 100 : null;
            $okrRates[] = $okrData[$quarter]['achievement_rate'] ?? null;
        }

        return [
            'type' => 'bar',
            'data' => [
                'labels' => $quarters,
                'datasets' => [
                    [
                        'label' => 'Appraisal Performance (%)',
                        'data' => $appraisalScores,
                        'backgroundColor' => 'rgba(54, 162, 235, 0.6)',
                        'borderColor' => 'rgba(54, 162, 235, 1)',
                        'borderWidth' => 1,
                    ],
                    [
                        'label' => 'OKR Achievement (%)',
                        'data' => $okrRates,
                        'backgroundColor' => 'rgba(255, 99, 132, 0.6)',
                        'borderColor' => 'rgba(255, 99, 132, 1)',
                        'borderWidth' => 1,
                    ],
                ],
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Appraisal vs OKR Performance Comparison',
                        'font' => ['size' => 16, 'weight' => 'bold'],
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'top',
                    ],
                ],
                'scales' => [
                    'x' => [
                        'display' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Quarter',
                        ],
                    ],
                    'y' => [
                        'display' => true,
                        'title' => [
                            'display' => true,
                            'text' => 'Performance (%)',
                        ],
                        'beginAtZero' => true,
                        'max' => 100,
                    ],
                ],
            ],
        ];
    }

    /**
     * Get chart configuration with optimized performance settings
     */
    public static function getOptimizedChartConfig(): array
    {
        return [
            'animation' => [
                'duration' => 1000,
                'easing' => 'easeInOutQuart',
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
            'interaction' => [
                'mode' => 'nearest',
                'axis' => 'x',
                'intersect' => false,
            ],
            'elements' => [
                'point' => [
                    'hoverRadius' => 8,
                ],
                'line' => [
                    'tension' => 0.4,
                ],
            ],
            'plugins' => [
                'tooltip' => [
                    'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                    'titleColor' => '#fff',
                    'bodyColor' => '#fff',
                    'borderColor' => '#667eea',
                    'borderWidth' => 1,
                    'cornerRadius' => 6,
                    'displayColors' => true,
                ],
                'legend' => [
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 20,
                    ],
                ],
            ],
        ];
    }

    /**
     * Generate color palette for consistent chart styling
     */
    public static function getColorPalette(): array
    {
        return [
            'primary' => '#667eea',
            'secondary' => '#f093fb',
            'success' => '#4facfe',
            'info' => '#00f2fe',
            'warning' => '#ffeaa7',
            'danger' => '#fd79a8',
            'light' => '#f8f9fa',
            'dark' => '#343a40',
        ];
    }

    /**
     * Format performance trend data for the EmployeeAnalytics component
     */
    public static function formatPerformanceTrendData(array $performanceData, string $chartType = 'line', bool $showComparison = true, ?string $employeeName = null): array
    {
        if (empty($performanceData)) {
            throw new \InvalidArgumentException('Performance data cannot be empty');
        }

        // Validate chart type
        if (!in_array($chartType, ['line', 'bar'])) {
            throw new \InvalidArgumentException('Invalid chart type. Supported types: line, bar');
        }

        // Validate data structure
        foreach ($performanceData as $index => $data) {
            if (!isset($data['quarter'])) {
                throw new \InvalidArgumentException("Missing 'quarter' field in performance data at index {$index}");
            }
        }

        // Extract employee name from data if not provided
        if ($employeeName === null && isset($performanceData[0]['employee_name'])) {
            $employeeName = $performanceData[0]['employee_name'];
        }

        $quarters = array_column($performanceData, 'quarter');
        $appraisalScores = array_column($performanceData, 'appraisal_score');
        $okrRates = array_column($performanceData, 'okr_achievement_rate');
        $kpiAverages = array_column($performanceData, 'kpi_average');
        $competencyAverages = array_column($performanceData, 'competency_average');

        // Ensure we have at least some data points
        if (empty($quarters)) {
            throw new \InvalidArgumentException('No quarters found in performance data');
        }

        // Clean null values and convert to numbers
        $appraisalScores = array_map(function($score) {
            return $score !== null ? (float)$score : null;
        }, $appraisalScores);
        
        $okrRates = array_map(function($rate) {
            return $rate !== null ? (float)$rate : null;
        }, $okrRates);

        $datasets = [];

        // Build dataset labels with employee name
        $appraisalLabel = $employeeName ? "Appraisal Score - {$employeeName}" : 'Appraisal Score';
        $okrLabel = $employeeName ? "OKR Achievement - {$employeeName}" : 'OKR Achievement (%)';

        // Always include appraisal scores
        $datasets[] = [
            'label' => $appraisalLabel,
            'data' => $appraisalScores,
            'borderColor' => '#667eea',
            'backgroundColor' => $chartType === 'bar' ? 'rgba(102, 126, 234, 0.6)' : 'rgba(102, 126, 234, 0.1)',
            'borderWidth' => $chartType === 'line' ? 3 : 1,
            'fill' => $chartType === 'line' ? true : true,
            'tension' => 0.4,
            'pointRadius' => $chartType === 'line' ? 6 : 0,
            'pointHoverRadius' => $chartType === 'line' ? 8 : 0,
            'pointBackgroundColor' => '#667eea',
            'pointBorderColor' => '#fff',
            'pointBorderWidth' => 2,
            'spanGaps' => true, // Connect points even with null values
        ];

        // Include OKR data if comparison is enabled
        if ($showComparison) {
            $datasets[] = [
                'label' => $okrLabel,
                'data' => $okrRates,
                'borderColor' => '#f093fb',
                'backgroundColor' => $chartType === 'bar' ? 'rgba(240, 147, 251, 0.6)' : 'rgba(240, 147, 251, 0.1)',
                'borderWidth' => $chartType === 'line' ? 3 : 1,
                'fill' => $chartType === 'line' ? true : true,
                'tension' => 0.4,
                'pointRadius' => $chartType === 'line' ? 6 : 0,
                'pointHoverRadius' => $chartType === 'line' ? 8 : 0,
                'pointBackgroundColor' => '#f093fb',
                'pointBorderColor' => '#fff',
                'pointBorderWidth' => 2,
                'yAxisID' => 'y1',
                'spanGaps' => true, // Connect points even with null values
            ];
        }

        // Build chart title with employee name
        $chartTitle = $employeeName 
            ? "Performance Trends Over Time - {$employeeName}"
            : 'Performance Trends Over Time';

        return [
            'type' => $chartType,
            'data' => [
                'labels' => $quarters,
                'datasets' => $datasets,
            ],
            'options' => [
                'responsive' => true,
                'maintainAspectRatio' => false,
                'interaction' => [
                    'mode' => 'index',
                    'intersect' => false,
                ],
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => $chartTitle,
                        'font' => ['size' => 16, 'weight' => 'bold'],
                        'color' => '#374151',
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'top',
                        'labels' => [
                            'usePointStyle' => true,
                            'padding' => 20,
                            'color' => '#374151',
                        ],
                    ],
                    'tooltip' => [
                        'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                        'titleColor' => '#fff',
                        'bodyColor' => '#fff',
                        'borderColor' => '#667eea',
                        'borderWidth' => 1,
                        'cornerRadius' => 6,
                        'displayColors' => true,
                        'callbacks' => [
                            'title' => 'function(context) {
                                const quarter = context[0].label;
                                const employeeName = "' . addslashes($employeeName ?? '') . '";
                                return employeeName ? employeeName + " - " + quarter : quarter;
                            }',
                            'label' => 'function(context) {
                                let label = context.dataset.label || "";
                                if (label) {
                                    label += ": ";
                                }
                                if (context.parsed.y !== null) {
                                    if (context.dataset.label.includes("%") || context.dataset.label.includes("OKR")) {
                                        label += context.parsed.y.toFixed(1) + "%";
                                    } else {
                                        label += context.parsed.y.toFixed(2) + "/5.0";
                                    }
                                }
                                return label;
                            }',
                        ],
                    ],
                    'zoom' => [
                        'zoom' => [
                            'wheel' => [
                                'enabled' => true,
                            ],
                            'pinch' => [
                                'enabled' => true,
                            ],
                            'mode' => 'x',
                        ],
                        'pan' => [
                            'enabled' => true,
                            'mode' => 'x',
                        ],
                    ],
                ],
                'scales' => self::getScalesConfig($showComparison),
                'elements' => [
                    'point' => [
                        'hoverRadius' => 8,
                    ],
                    'line' => [
                        'tension' => 0.4,
                    ],
                ],
            ],
        ];
    }

    /**
     * Get scales configuration based on comparison mode
     */
    private static function getScalesConfig(bool $showComparison): array
    {
        $scales = [
            'x' => [
                'display' => true,
                'title' => [
                    'display' => true,
                    'text' => 'Quarter',
                    'color' => '#374151',
                    'font' => [
                        'size' => 12,
                        'weight' => 'bold',
                    ],
                ],
                'grid' => [
                    'display' => false,
                ],
                'ticks' => [
                    'color' => '#6B7280',
                ],
            ],
            'y' => [
                'type' => 'linear',
                'display' => true,
                'position' => 'left',
                'title' => [
                    'display' => true,
                    'text' => 'Appraisal Score (1-5)',
                    'color' => '#374151',
                    'font' => [
                        'size' => 12,
                        'weight' => 'bold',
                    ],
                ],
                'min' => 0,
                'max' => 5,
                'ticks' => [
                    'stepSize' => 1,
                    'color' => '#6B7280',
                    'callback' => 'function(value) { return value + "/5"; }',
                ],
                'grid' => [
                    'color' => 'rgba(0, 0, 0, 0.1)',
                ],
            ],
        ];

        if ($showComparison) {
            $scales['y1'] = [
                'type' => 'linear',
                'display' => true,
                'position' => 'right',
                'title' => [
                    'display' => true,
                    'text' => 'Achievement Rate (%)',
                    'color' => '#374151',
                    'font' => [
                        'size' => 12,
                        'weight' => 'bold',
                    ],
                ],
                'min' => 0,
                'max' => 100,
                'ticks' => [
                    'stepSize' => 20,
                    'color' => '#6B7280',
                    'callback' => 'function(value) { return value + "%"; }',
                ],
                'grid' => [
                    'drawOnChartArea' => false,
                ],
            ];
        }

        return $scales;
    }

    /**
     * Get responsive breakpoints for chart sizing
     */
    public static function getResponsiveConfig(): array
    {
        return [
            'maintainAspectRatio' => false,
            'responsive' => true,
            'aspectRatio' => 2,
            'layout' => [
                'padding' => [
                    'top' => 20,
                    'right' => 20,
                    'bottom' => 20,
                    'left' => 20,
                ],
            ],
        ];
    }
}