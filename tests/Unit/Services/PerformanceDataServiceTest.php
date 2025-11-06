<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\PerformanceDataService;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\TrainingNeed;
use App\Models\Competency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class PerformanceDataServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_development_needs_progression_returns_correct_structure()
    {
        // Create a test employee
        $employee = User::factory()->create([
            'role' => 'employee',
            'name' => 'Test Employee',
        ]);

        // Create appraisals with training needs for different quarters
        $appraisal1 = Appraisal::factory()->create([
            'user_id' => $employee->id,
            'submitted_at' => Carbon::create(2024, 3, 15), // Q1 2024
            'status' => 'completed',
        ]);

        $appraisal2 = Appraisal::factory()->create([
            'user_id' => $employee->id,
            'submitted_at' => Carbon::create(2024, 6, 15), // Q2 2024
            'status' => 'completed',
        ]);

        // Create training needs for Q1
        TrainingNeed::create([
            'appraisal_id' => $appraisal1->id,
            'skill_area' => 'Communication',
            'priority' => 'High',
            'training_type' => 'Workshop',
        ]);

        TrainingNeed::create([
            'appraisal_id' => $appraisal1->id,
            'skill_area' => 'Technical Skills',
            'priority' => 'Medium',
            'training_type' => 'Online Course',
            'certificate_path' => 'certificates/test.pdf', // Completed training
        ]);

        // Create training needs for Q2
        TrainingNeed::create([
            'appraisal_id' => $appraisal2->id,
            'skill_area' => 'Communication', // Recurring theme
            'priority' => 'Medium',
            'training_type' => 'Seminar',
            'certificate_path' => 'certificates/test2.pdf', // Completed training
        ]);

        // Create competencies for progression tracking
        Competency::create([
            'appraisal_id' => $appraisal1->id,
            'name' => 'Problem Solving',
            'competency_name' => 'Problem Solving',
            'description' => 'Problem solving skills',
            'assessment_of_performance' => 'Good problem solving',
            'weightage' => 20,
            'rating' => 3,
            'manager_rating' => 4, // This will be used as final_rating
        ]);

        Competency::create([
            'appraisal_id' => $appraisal2->id,
            'name' => 'Problem Solving',
            'competency_name' => 'Problem Solving',
            'description' => 'Problem solving skills',
            'assessment_of_performance' => 'Excellent problem solving',
            'weightage' => 20,
            'rating' => 4,
            'manager_rating' => 4, // This will be used as final_rating
        ]);

        $quarters = ['2024-Q1', '2024-Q2'];
        $result = PerformanceDataService::getDevelopmentNeedsProgression($employee->id, $quarters);

        // Assert structure
        $this->assertArrayHasKey('quarterly_data', $result);
        $this->assertArrayHasKey('recurring_themes', $result);
        $this->assertArrayHasKey('competency_progression', $result);
        $this->assertArrayHasKey('competency_trend', $result);
        $this->assertArrayHasKey('development_roi', $result);
        $this->assertArrayHasKey('development_insights', $result);

        // Assert quarterly data
        $this->assertArrayHasKey('2024-Q1', $result['quarterly_data']);
        $this->assertArrayHasKey('2024-Q2', $result['quarterly_data']);

        // Assert Q1 data
        $q1Data = $result['quarterly_data']['2024-Q1'];
        $this->assertEquals(2, $q1Data['total_needs']);
        $this->assertEquals(1, $q1Data['high_priority']);
        $this->assertEquals(1, $q1Data['medium_priority']);
        $this->assertEquals(1, $q1Data['with_certificates']);
        $this->assertEquals(50.0, $q1Data['completion_rate']);

        // Assert Q2 data
        $q2Data = $result['quarterly_data']['2024-Q2'];
        $this->assertEquals(1, $q2Data['total_needs']);
        $this->assertEquals(0, $q2Data['high_priority']);
        $this->assertEquals(1, $q2Data['medium_priority']);
        $this->assertEquals(1, $q2Data['with_certificates']);
        $this->assertEquals(100.0, $q2Data['completion_rate']);

        // Assert recurring themes
        $this->assertContains('Communication', $result['recurring_themes']);

        // Assert competency progression
        $this->assertEquals(4.0, $result['competency_progression']['2024-Q1']);
        $this->assertEquals(4.0, $result['competency_progression']['2024-Q2']);

        // Assert competency trend (stable since both ratings are 4.0)
        $this->assertEquals('stable', $result['competency_trend']['direction']);
        $this->assertEquals(0.0, $result['competency_trend']['percent_change']);

        // Assert development insights exist
        $this->assertIsArray($result['development_insights']);
        $this->assertNotEmpty($result['development_insights']);
    }

    public function test_development_roi_calculation()
    {
        $employee = User::factory()->create(['role' => 'employee']);
        
        $appraisal = Appraisal::factory()->create([
            'user_id' => $employee->id,
            'submitted_at' => Carbon::create(2024, 3, 15),
            'status' => 'completed',
        ]);

        // Create training needs with mixed completion status
        TrainingNeed::create([
            'appraisal_id' => $appraisal->id,
            'skill_area' => 'Leadership',
            'priority' => 'High',
            'certificate_path' => 'certificates/leadership.pdf',
        ]);

        TrainingNeed::create([
            'appraisal_id' => $appraisal->id,
            'skill_area' => 'Management',
            'priority' => 'Medium',
            // No certificate - incomplete training
        ]);

        $quarters = ['2024-Q1'];
        $result = PerformanceDataService::getDevelopmentNeedsProgression($employee->id, $quarters);

        $roi = $result['development_roi'];
        
        $this->assertEquals(2, $roi['total_training_needs']);
        $this->assertEquals(1, $roi['completed_training']);
        $this->assertEquals(50.0, $roi['completion_rate']);
    }
}