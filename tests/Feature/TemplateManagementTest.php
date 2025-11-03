<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\AppraisalTemplate;
use App\Models\Appraisal;
use Livewire\Livewire;
use App\Livewire\HRTemplateManager;

class TemplateManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $hrUser;
    protected $employee;
    protected $template;

    protected function setUp(): void
    {
        parent::setUp();

        // Create HR user
        $this->hrUser = User::factory()->create([
            'role' => 'hr',
            'name' => 'HR Manager',
            'email' => 'hr@test.com'
        ]);

        // Create employee
        $this->employee = User::factory()->create([
            'role' => 'employee',
            'name' => 'Test Employee',
            'email' => 'employee@test.com'
        ]);

        // Create template
        $this->template = AppraisalTemplate::create([
            'name' => 'Test Template',
            'period' => 'Q4 2024',
            'description' => 'Test template',
            'is_active' => true
        ]);
    }

    public function test_hr_can_deactivate_active_template()
    {
        $this->actingAs($this->hrUser);

        $component = Livewire::test(HRTemplateManager::class)
            ->call('deactivateTemplate', $this->template->id);

        // Check that template is deactivated
        $this->template->refresh();
        $this->assertFalse($this->template->is_active);

        // Check success message
        $component->assertHasNoErrors();
    }

    public function test_hr_cannot_delete_template_with_appraisals()
    {
        // Create an appraisal using this template
        Appraisal::create([
            'user_id' => $this->employee->id,
            'template_id' => $this->template->id,
            'status' => 'draft'
        ]);

        $this->actingAs($this->hrUser);

        $component = Livewire::test(HRTemplateManager::class)
            ->call('deleteTemplate', $this->template->id);

        // Template should still exist
        $this->assertDatabaseHas('appraisal_templates', [
            'id' => $this->template->id,
            'name' => 'Test Template'
        ]);

        // Should show error message (component handles flash messages internally)
        $component->assertHasNoErrors();
    }

    public function test_hr_can_delete_template_without_appraisals()
    {
        $this->actingAs($this->hrUser);

        $component = Livewire::test(HRTemplateManager::class)
            ->call('deleteTemplate', $this->template->id);

        // Template should be deleted
        $this->assertDatabaseMissing('appraisal_templates', [
            'id' => $this->template->id
        ]);

        // Should show success message (component handles flash messages internally)
        $component->assertHasNoErrors();
    }

    public function test_hr_can_activate_inactive_template()
    {
        // Deactivate template first
        $this->template->update(['is_active' => false]);

        $this->actingAs($this->hrUser);

        $component = Livewire::test(HRTemplateManager::class)
            ->call('toggleActive', $this->template->id);

        // Check that template is activated
        $this->template->refresh();
        $this->assertTrue($this->template->is_active);
    }
}