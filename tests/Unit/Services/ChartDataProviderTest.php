<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\ChartDataProvider;

class ChartDataProviderTest extends TestCase
{
    public function test_format_development_progression_chart()
    {
        $developmentData = [
            'quarterly_data' => [
                '2024-Q1' => [
                    'total_needs' => 3,
                    'high_priority' => 1,
                    'with_certificates' => 1,
                ],
                '2024-Q2' => [
                    'total_needs' => 2,
                    'high_priority' => 2,
                    'with_certificates' => 2,
                ],
            ],
        ];

        $result = ChartDataProvider::formatDevelopmentProgressionChart($developmentData);

        $this->assertEquals('bar', $result['type']);
        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('options', $result);
        
        // Check labels
        $this->assertEquals(['2024-Q1', '2024-Q2'], $result['data']['labels']);
        
        // Check datasets
        $this->assertCount(3, $result['data']['datasets']);
        $this->assertEquals('Total Development Needs', $result['data']['datasets'][0]['label']);
        $this->assertEquals([3, 2], $result['data']['datasets'][0]['data']);
    }

    public function test_format_competency_progression_chart()
    {
        $competencyProgression = [
            '2024-Q1' => 3.5,
            '2024-Q2' => 4.0,
            '2024-Q3' => 4.2,
        ];

        $result = ChartDataProvider::formatCompetencyProgressionChart($competencyProgression);

        $this->assertEquals('line', $result['type']);
        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('options', $result);
        
        // Check labels and data
        $this->assertEquals(['2024-Q1', '2024-Q2', '2024-Q3'], $result['data']['labels']);
        $this->assertEquals([3.5, 4.0, 4.2], $result['data']['datasets'][0]['data']);
        $this->assertEquals('Competency Score', $result['data']['datasets'][0]['label']);
    }

    public function test_format_training_completion_chart()
    {
        $developmentData = [
            'quarterly_data' => [
                '2024-Q1' => [
                    'total_needs' => 4,
                    'with_certificates' => 3,
                ],
                '2024-Q2' => [
                    'total_needs' => 2,
                    'with_certificates' => 1,
                ],
            ],
        ];

        $result = ChartDataProvider::formatTrainingCompletionChart($developmentData);

        $this->assertEquals('doughnut', $result['type']);
        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('options', $result);
        
        // Check data - total completed: 4, total pending: 2
        $this->assertEquals([4, 2], $result['data']['datasets'][0]['data']);
        $this->assertEquals(['Completed Training', 'Pending Training'], $result['data']['labels']);
    }

    public function test_format_development_roi_chart()
    {
        $developmentROI = [
            'completion_rate' => 75.0,
            'performance_improvement' => 0.5,
        ];

        $competencyTrend = [
            'percent_change' => 10.0,
        ];

        $result = ChartDataProvider::formatDevelopmentROIChart($developmentROI, $competencyTrend);

        $this->assertEquals('radar', $result['type']);
        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('options', $result);
        
        // Check that data array has 5 elements (for 5 metrics)
        $this->assertCount(5, $result['data']['datasets'][0]['data']);
        $this->assertCount(5, $result['data']['labels']);
        
        // Check first metric (completion rate) is preserved
        $this->assertEquals(75.0, $result['data']['datasets'][0]['data'][0]);
    }

    public function test_format_performance_trend_data_includes_employee_name_in_title()
    {
        $performanceData = [
            [
                'quarter' => '2024-Q1',
                'appraisal_score' => 4.2,
                'okr_achievement_rate' => 85.0,
                'kpi_average' => 4.0,
                'competency_average' => 4.3,
                'employee_id' => 1,
                'employee_name' => 'John Doe',
            ],
            [
                'quarter' => '2024-Q2',
                'appraisal_score' => 4.5,
                'okr_achievement_rate' => 90.0,
                'kpi_average' => 4.2,
                'competency_average' => 4.5,
                'employee_id' => 1,
                'employee_name' => 'John Doe',
            ],
        ];

        $result = ChartDataProvider::formatPerformanceTrendData($performanceData, 'line', true, 'John Doe');

        // Verify chart title includes employee name
        $this->assertStringContainsString('John Doe', $result['options']['plugins']['title']['text']);
        $this->assertEquals('Performance Trends Over Time - John Doe', $result['options']['plugins']['title']['text']);
    }

    public function test_format_performance_trend_data_includes_employee_name_in_legend_labels()
    {
        $performanceData = [
            [
                'quarter' => '2024-Q1',
                'appraisal_score' => 4.2,
                'okr_achievement_rate' => 85.0,
                'kpi_average' => 4.0,
                'competency_average' => 4.3,
                'employee_id' => 1,
                'employee_name' => 'John Doe',
            ],
        ];

        $result = ChartDataProvider::formatPerformanceTrendData($performanceData, 'line', true, 'John Doe');

        // Verify legend labels include employee name
        $this->assertStringContainsString('John Doe', $result['data']['datasets'][0]['label']);
        $this->assertEquals('Appraisal Score - John Doe', $result['data']['datasets'][0]['label']);
        $this->assertStringContainsString('John Doe', $result['data']['datasets'][1]['label']);
        $this->assertEquals('OKR Achievement - John Doe', $result['data']['datasets'][1]['label']);
    }

    public function test_format_performance_trend_data_has_clear_axis_labels()
    {
        $performanceData = [
            [
                'quarter' => '2024-Q1',
                'appraisal_score' => 4.2,
                'okr_achievement_rate' => 85.0,
                'kpi_average' => 4.0,
                'competency_average' => 4.3,
                'employee_id' => 1,
                'employee_name' => 'John Doe',
            ],
        ];

        $result = ChartDataProvider::formatPerformanceTrendData($performanceData, 'line', true);

        // Verify X-axis label
        $this->assertEquals('Quarter', $result['options']['scales']['x']['title']['text']);
        
        // Verify Y-axis labels
        $this->assertEquals('Appraisal Score (1-5)', $result['options']['scales']['y']['title']['text']);
        $this->assertEquals('Achievement Rate (%)', $result['options']['scales']['y1']['title']['text']);
    }

    public function test_format_performance_trend_data_has_dual_y_axes_when_comparison_enabled()
    {
        $performanceData = [
            [
                'quarter' => '2024-Q1',
                'appraisal_score' => 4.2,
                'okr_achievement_rate' => 85.0,
                'kpi_average' => 4.0,
                'competency_average' => 4.3,
                'employee_id' => 1,
                'employee_name' => 'John Doe',
            ],
        ];

        $result = ChartDataProvider::formatPerformanceTrendData($performanceData, 'line', true);

        // Verify dual Y-axes exist
        $this->assertArrayHasKey('y', $result['options']['scales']);
        $this->assertArrayHasKey('y1', $result['options']['scales']);
        
        // Verify Y-axes have distinct labels
        $this->assertNotEquals(
            $result['options']['scales']['y']['title']['text'],
            $result['options']['scales']['y1']['title']['text']
        );
        
        // Verify Y1 axis is positioned on the right
        $this->assertEquals('right', $result['options']['scales']['y1']['position']);
    }

    public function test_format_performance_trend_data_single_y_axis_when_comparison_disabled()
    {
        $performanceData = [
            [
                'quarter' => '2024-Q1',
                'appraisal_score' => 4.2,
                'okr_achievement_rate' => 85.0,
                'kpi_average' => 4.0,
                'competency_average' => 4.3,
                'employee_id' => 1,
                'employee_name' => 'John Doe',
            ],
        ];

        $result = ChartDataProvider::formatPerformanceTrendData($performanceData, 'line', false);

        // Verify only one Y-axis exists
        $this->assertArrayHasKey('y', $result['options']['scales']);
        $this->assertArrayNotHasKey('y1', $result['options']['scales']);
        
        // Verify only one dataset (appraisal)
        $this->assertCount(1, $result['data']['datasets']);
    }

    public function test_format_performance_trend_data_tooltip_includes_employee_context()
    {
        $performanceData = [
            [
                'quarter' => '2024-Q1',
                'appraisal_score' => 4.2,
                'okr_achievement_rate' => 85.0,
                'kpi_average' => 4.0,
                'competency_average' => 4.3,
                'employee_id' => 1,
                'employee_name' => 'John Doe',
            ],
        ];

        $result = ChartDataProvider::formatPerformanceTrendData($performanceData, 'line', true, 'John Doe');

        // Verify tooltip configuration exists
        $this->assertArrayHasKey('tooltip', $result['options']['plugins']);
        $this->assertArrayHasKey('callbacks', $result['options']['plugins']['tooltip']);
        
        // Verify tooltip has title and label callbacks
        $this->assertArrayHasKey('title', $result['options']['plugins']['tooltip']['callbacks']);
        $this->assertArrayHasKey('label', $result['options']['plugins']['tooltip']['callbacks']);
        
        // Verify employee name is in the tooltip title callback
        $titleCallback = $result['options']['plugins']['tooltip']['callbacks']['title'];
        $this->assertStringContainsString('John Doe', $titleCallback);
    }
}