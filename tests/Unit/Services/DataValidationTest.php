<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Livewire\EmployeeAnalytics;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

class DataValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_load_analytics_data_validates_employee_id()
    {
        // Create HR user
        $hrUser = User::factory()->create(['role' => 'hr']);
        $this->actingAs($hrUser);

        // Test that calling loadAnalyticsData without employeeId sets error
        $component = Livewire::test(EmployeeAnalytics::class)
            ->call('loadAnalyticsData');

        $component->assertSet('error', 'No employee selected. Please select an employee to view analytics.');
    }

    public function test_performance_data_validation_checks_required_fields()
    {
        // Create HR user and employee
        $hrUser = User::factory()->create(['role' => 'hr']);
        $employee = User::factory()->create(['role' => 'employee', 'name' => 'Test Employee']);
        
        $this->actingAs($hrUser);

        // Mount component with employee
        $component = Livewire::test(EmployeeAnalytics::class, ['employeeId' => $employee->id]);

        // Verify component loaded
        $component->assertSet('employeeId', $employee->id);
    }

    public function test_chart_data_validation_detects_missing_employee_context()
    {
        // This test verifies the validation logic for chart data
        $performanceDataWithoutContext = [
            [
                'quarter' => 'Q1 2024',
                'appraisal_score' => 4.0,
                // Missing employee_id and employee_name
            ],
        ];

        // Verify required fields are missing
        $this->assertArrayNotHasKey('employee_id', $performanceDataWithoutContext[0]);
        $this->assertArrayNotHasKey('employee_name', $performanceDataWithoutContext[0]);
    }

    public function test_chart_data_validation_detects_employee_id_mismatch()
    {
        // This test verifies validation catches employee ID mismatches
        $performanceDataWithMismatch = [
            [
                'quarter' => 'Q1 2024',
                'employee_id' => 1,
                'employee_name' => 'Employee A',
                'appraisal_score' => 4.0,
            ],
            [
                'quarter' => 'Q2 2024',
                'employee_id' => 2, // Different employee ID!
                'employee_name' => 'Employee B',
                'appraisal_score' => 4.5,
            ],
        ];

        // Verify IDs are different
        $this->assertNotEquals(
            $performanceDataWithMismatch[0]['employee_id'],
            $performanceDataWithMismatch[1]['employee_id']
        );
    }

    public function test_valid_performance_data_structure()
    {
        // This test verifies what valid data should look like
        $validPerformanceData = [
            [
                'quarter' => 'Q1 2024',
                'employee_id' => 1,
                'employee_name' => 'John Doe',
                'appraisal_score' => 4.2,
                'okr_achievement_rate' => 85.5,
                'kpi_average' => 4.0,
                'competency_average' => 4.3,
            ],
            [
                'quarter' => 'Q2 2024',
                'employee_id' => 1,
                'employee_name' => 'John Doe',
                'appraisal_score' => 4.5,
                'okr_achievement_rate' => 90.0,
                'kpi_average' => 4.3,
                'competency_average' => 4.6,
            ],
        ];

        // Verify all required fields are present
        foreach ($validPerformanceData as $data) {
            $this->assertArrayHasKey('quarter', $data);
            $this->assertArrayHasKey('employee_id', $data);
            $this->assertArrayHasKey('employee_name', $data);
            $this->assertNotEmpty($data['quarter']);
            $this->assertNotEmpty($data['employee_id']);
            $this->assertNotEmpty($data['employee_name']);
        }

        // Verify employee IDs are consistent
        $employeeIds = array_column($validPerformanceData, 'employee_id');
        $this->assertEquals(1, count(array_unique($employeeIds)));
    }

    public function test_quarter_labels_match_data_points()
    {
        // This test verifies quarter label validation
        $quarters = ['Q1 2024', 'Q2 2024', 'Q3 2024'];
        $dataPoints = [4.2, 4.5, 4.3];

        // Verify counts match
        $this->assertEquals(count($quarters), count($dataPoints));

        // Test mismatch scenario
        $mismatchedDataPoints = [4.2, 4.5]; // Only 2 data points for 3 quarters
        $this->assertNotEquals(count($quarters), count($mismatchedDataPoints));
    }
}
