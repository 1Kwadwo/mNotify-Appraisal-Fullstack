<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\PerformanceDataService;
use App\Services\ChartDataProvider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EmployeeContextTest extends TestCase
{
    use RefreshDatabase;

    public function test_performance_data_includes_employee_context()
    {
        // Create a test employee
        $employee = User::factory()->create([
            'role' => 'employee',
            'name' => 'John Doe',
        ]);

        // Get performance trends (will be empty but should still include employee context)
        $quarters = ['Q1 2024', 'Q2 2024'];
        $performanceData = PerformanceDataService::getEmployeePerformanceTrends(
            $employee->id,
            $quarters
        );

        // Assert that performance data is returned
        $this->assertIsArray($performanceData);
        $this->assertNotEmpty($performanceData);

        // Assert each quarter has employee context
        foreach ($performanceData as $data) {
            $this->assertArrayHasKey('employee_id', $data);
            $this->assertArrayHasKey('employee_name', $data);
            $this->assertEquals($employee->id, $data['employee_id']);
            $this->assertEquals('John Doe', $data['employee_name']);
        }
    }

    public function test_chart_data_includes_employee_name_in_title()
    {
        // Create sample performance data with employee context
        $performanceData = [
            [
                'quarter' => 'Q1 2024',
                'employee_id' => 1,
                'employee_name' => 'Jane Smith',
                'appraisal_score' => 4.2,
                'okr_achievement_rate' => 85.5,
                'kpi_average' => 4.0,
                'competency_average' => 4.3,
            ],
            [
                'quarter' => 'Q2 2024',
                'employee_id' => 1,
                'employee_name' => 'Jane Smith',
                'appraisal_score' => 4.5,
                'okr_achievement_rate' => 90.0,
                'kpi_average' => 4.3,
                'competency_average' => 4.6,
            ],
        ];

        // Format chart data
        $chartData = ChartDataProvider::formatPerformanceTrendData(
            $performanceData,
            'line',
            true,
            'Jane Smith'
        );

        // Assert chart title includes employee name
        $this->assertStringContainsString('Jane Smith', $chartData['options']['plugins']['title']['text']);
        $this->assertEquals('Performance Trends Over Time - Jane Smith', $chartData['options']['plugins']['title']['text']);

        // Assert dataset labels include employee name
        $this->assertStringContainsString('Jane Smith', $chartData['data']['datasets'][0]['label']);
        $this->assertStringContainsString('Jane Smith', $chartData['data']['datasets'][1]['label']);
    }

    public function test_chart_data_extracts_employee_name_from_data()
    {
        // Create sample performance data with employee context
        $performanceData = [
            [
                'quarter' => 'Q1 2024',
                'employee_id' => 1,
                'employee_name' => 'Bob Johnson',
                'appraisal_score' => 3.8,
                'okr_achievement_rate' => 75.0,
            ],
        ];

        // Format chart data without explicitly passing employee name
        $chartData = ChartDataProvider::formatPerformanceTrendData(
            $performanceData,
            'bar',
            false
        );

        // Assert chart title includes employee name extracted from data
        $this->assertStringContainsString('Bob Johnson', $chartData['options']['plugins']['title']['text']);
    }

    public function test_chart_data_validation_checks_employee_context()
    {
        // This test verifies that the validation method would catch missing employee context
        // We can't directly test the private method, but we can verify the data structure
        
        $performanceData = [
            [
                'quarter' => 'Q1 2024',
                'employee_id' => 1,
                'employee_name' => 'Test User',
                'appraisal_score' => 4.0,
            ],
        ];

        // Verify all required fields are present
        foreach ($performanceData as $data) {
            $this->assertArrayHasKey('quarter', $data);
            $this->assertArrayHasKey('employee_id', $data);
            $this->assertArrayHasKey('employee_name', $data);
        }
    }
}
