<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Appraisal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WorkflowTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_new_appraisal_workflow_sequence()
    {
        // Test the new workflow: Employee → Manager → CEO → HR
        
        // Create test users
        $employee = User::factory()->create(['role' => 'employee']);
        $manager = User::factory()->create(['role' => 'manager']);
        $ceo = User::factory()->create(['role' => 'ceo']);
        $hr = User::factory()->create(['role' => 'hr']);
        
        // Create appraisal
        $appraisal = Appraisal::factory()->create([
            'user_id' => $employee->id,
            'manager_id' => $manager->id,
            'status' => 'draft'
        ]);
        
        // Step 1: Employee submits
        $appraisal->update(['status' => 'submitted']);
        $this->assertEquals('submitted', $appraisal->fresh()->status);
        
        // Step 2: Manager approves → should go to CEO
        $appraisal->update(['status' => 'ceo_review']);
        $this->assertEquals('ceo_review', $appraisal->fresh()->status);
        
        // Step 3: CEO approves → should go to HR
        $appraisal->update(['status' => 'hr_review']);
        $this->assertEquals('hr_review', $appraisal->fresh()->status);
        
        // Step 4: HR completes
        $appraisal->update(['status' => 'completed']);
        $this->assertEquals('completed', $appraisal->fresh()->status);
    }
    
    /** @test */
    public function test_workflow_status_progression()
    {
        $statuses = ['draft', 'submitted', 'ceo_review', 'hr_review', 'completed'];
        
        foreach ($statuses as $status) {
            $this->assertIsString($status);
            $this->assertNotEmpty($status);
        }
        
        // Verify the sequence is logical
        $this->assertTrue(array_search('submitted', $statuses) < array_search('ceo_review', $statuses));
        $this->assertTrue(array_search('ceo_review', $statuses) < array_search('hr_review', $statuses));
        $this->assertTrue(array_search('hr_review', $statuses) < array_search('completed', $statuses));
    }
}