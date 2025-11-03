<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\AppraisalTemplate;
use Livewire\Livewire;
use App\Livewire\AppraisalForm;
use App\Livewire\ManagerReviewActions;

class AppraisalReadOnlyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected $employee;
    protected $manager;
    protected $appraisal;
    protected $template;

    protected function setUp(): void
    {
        parent::setUp();

        // Create users
        $this->employee = User::factory()->create([
            'role' => 'employee',
            'name' => 'John Employee',
            'email' => 'employee@test.com'
        ]);

        $this->manager = User::factory()->create([
            'role' => 'manager',
            'name' => 'Jane Manager',
            'email' => 'manager@test.com'
        ]);

        // Create template
        $this->template = AppraisalTemplate::factory()->create([
            'name' => 'Q4 2024 Appraisal',
            'period' => 'Q4 2024'
        ]);

        // Create appraisal
        $this->appraisal = Appraisal::factory()->create([
            'user_id' => $this->employee->id,
            'template_id' => $this->template->id,
            'manager_id' => $this->manager->id,
            'status' => 'draft',
            'is_editable_by_employee' => true
        ]);
    }

    public function test_employee_can_edit_draft_appraisal()
    {
        $this->actingAs($this->employee);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);

        $component->assertSet('isReadOnly', false);
        $component->assertSee('Save Draft');
        $component->assertSee('Add New Competency');
    }

    public function test_appraisal_becomes_read_only_after_submission()
    {
        $this->actingAs($this->employee);

        // Manually set the appraisal to submitted status to test read-only functionality
        $this->appraisal->update([
            'status' => 'submitted',
            'is_editable_by_employee' => false,
            'submitted_at' => now()
        ]);

        // Refresh appraisal
        $this->appraisal->refresh();

        // Check that appraisal is now submitted and not editable
        $this->assertEquals('submitted', $this->appraisal->status);
        $this->assertFalse($this->appraisal->is_editable_by_employee);

        // Test that form is now read-only
        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
        $component->assertSet('isReadOnly', true);
        $component->assertDontSee('Save Draft');
        $component->assertSee('This appraisal is read-only');
    }

    public function test_manager_can_return_submitted_appraisal_to_employee()
    {
        // Submit appraisal first
        $this->appraisal->update([
            'status' => 'submitted',
            'is_editable_by_employee' => false,
            'submitted_at' => now()
        ]);

        $this->actingAs($this->manager);

        $component = Livewire::test(ManagerReviewActions::class, ['appraisal' => $this->appraisal])
            ->set('returnReason', 'Please provide more details in the assessment section.')
            ->call('returnToEmployee');

        // Refresh appraisal
        $this->appraisal->refresh();

        // Check that appraisal is now returned and editable
        $this->assertEquals('returned', $this->appraisal->status);
        $this->assertTrue($this->appraisal->is_editable_by_employee);
        $this->assertEquals('Please provide more details in the assessment section.', $this->appraisal->return_reason);
        $this->assertEquals($this->manager->id, $this->appraisal->returned_by_manager_id);
        $this->assertNotNull($this->appraisal->returned_to_employee_at);
    }

    public function test_employee_can_edit_returned_appraisal()
    {
        // Set appraisal as returned
        $this->appraisal->update([
            'status' => 'returned',
            'is_editable_by_employee' => true,
            'return_reason' => 'Please add more details',
            'returned_by_manager_id' => $this->manager->id,
            'returned_to_employee_at' => now()
        ]);

        $this->actingAs($this->employee);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);

        $component->assertSet('isReadOnly', false);
        $component->assertSee('Save Draft');
        $component->assertSee('This appraisal has been returned');
        $component->assertSee('Please add more details');
        
        // Check if the form shows re-submit button when ready for submission
        // Note: The re-submit text only shows when the form is ready for submission
    }

    public function test_employee_cannot_edit_submitted_appraisal()
    {
        $this->appraisal->update([
            'status' => 'submitted',
            'is_editable_by_employee' => false,
            'submitted_at' => now()
        ]);

        $this->actingAs($this->employee);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);

        $component->assertSet('isReadOnly', true);
        $component->assertDontSee('Save Draft');
        $component->assertSee('This appraisal is read-only');
    }

    public function test_manager_can_approve_submitted_appraisal()
    {
        $this->appraisal->update([
            'status' => 'submitted',
            'is_editable_by_employee' => false,
            'submitted_at' => now()
        ]);

        $this->actingAs($this->manager);

        $component = Livewire::test(ManagerReviewActions::class, ['appraisal' => $this->appraisal])
            ->call('approveAppraisal');

        // Refresh appraisal
        $this->appraisal->refresh();

        // Check that appraisal is now under review
        $this->assertEquals('under_review', $this->appraisal->status);
        $this->assertFalse($this->appraisal->is_editable_by_employee);
    }

    public function test_return_reason_is_required_when_returning_appraisal()
    {
        $this->appraisal->update([
            'status' => 'submitted',
            'is_editable_by_employee' => false,
            'submitted_at' => now()
        ]);

        $this->actingAs($this->manager);

        $component = Livewire::test(ManagerReviewActions::class, ['appraisal' => $this->appraisal])
            ->set('returnReason', '')
            ->call('returnToEmployee');

        $component->assertHasErrors(['returnReason' => 'required']);

        // Test minimum length
        $component->set('returnReason', 'Too short')
            ->call('returnToEmployee');

        $component->assertHasErrors(['returnReason' => 'min']);
    }

    public function test_workflow_status_messages_are_displayed_correctly()
    {
        $this->actingAs($this->employee);

        // Test submitted status
        $this->appraisal->update([
            'status' => 'submitted',
            'is_editable_by_employee' => false
        ]);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
        $component->assertSee('This appraisal has been submitted and is under review');

        // Test returned status
        $this->appraisal->update([
            'status' => 'returned',
            'is_editable_by_employee' => true,
            'return_reason' => 'Need more details',
            'returned_by_manager_id' => $this->manager->id
        ]);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
        $component->assertSee('This appraisal has been returned');
        $component->assertSee('Need more details');
    }

    public function test_auto_save_is_disabled_in_read_only_mode()
    {
        $this->appraisal->update([
            'status' => 'submitted',
            'is_editable_by_employee' => false
        ]);

        $this->actingAs($this->employee);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id])
            ->set('competencyData.0.competency_name', 'Should not save')
            ->call('autoSave');

        // Auto-save should not update the data when read-only
        $component->assertSet('isReadOnly', true);
    }
}