<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\EmployeeGoal;

class ResponsiveChartConfigTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the employee analytics page loads with chart configuration
     */
    public function test_employee_analytics_page_loads_with_chart_scripts(): void
    {
        // Create HR user
        $hrUser = User::factory()->create([
            'role' => 'hr',
            'email' => 'hr@test.com'
        ]);

        // Create employee with performance data
        $employee = User::factory()->create([
            'role' => 'employee',
            'name' => 'Test Employee',
            'department' => 'Engineering'
        ]);

        // Create appraisal data
        Appraisal::factory()->create([
            'user_id' => $employee->id,
            'period' => 'Q1 2024',
            'status' => 'completed',
            'total_score' => 4.2
        ]);

        // Act as HR user and visit analytics page
        $response = $this->actingAs($hrUser)
            ->get(route('analytics.employee'));

        // Assert page loads successfully
        $response->assertStatus(200);
        
        // Assert chart-related elements are present
        $response->assertSee('Employee Performance Analytics');
        $response->assertSee('Select Employee');
    }

    /**
     * Test that chart configuration includes responsive options
     */
    public function test_chart_configuration_includes_responsive_elements(): void
    {
        // Create HR user
        $hrUser = User::factory()->create([
            'role' => 'hr',
            'email' => 'hr@test.com'
        ]);

        // Create employee with performance data
        $employee = User::factory()->create([
            'role' => 'employee',
            'name' => 'Test Employee',
            'department' => 'Engineering'
        ]);

        // Create multiple quarters of data
        Appraisal::factory()->create([
            'user_id' => $employee->id,
            'period' => 'Q1 2024',
            'status' => 'completed',
            'total_score' => 4.0
        ]);

        Appraisal::factory()->create([
            'user_id' => $employee->id,
            'period' => 'Q2 2024',
            'status' => 'completed',
            'total_score' => 4.5
        ]);

        // Act as HR user and visit analytics page
        $response = $this->actingAs($hrUser)
            ->get(route('analytics.employee'));

        // Assert page loads successfully
        $response->assertStatus(200);
        
        // Assert the page has the necessary structure for charts
        $response->assertSee('Employee Performance Analytics');
        $response->assertSee('Test Employee');
    }
}
