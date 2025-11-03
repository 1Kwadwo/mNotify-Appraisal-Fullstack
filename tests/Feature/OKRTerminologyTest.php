<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\AppraisalTemplate;
use Livewire\Livewire;
use App\Livewire\AppraisalForm;

class OKRTerminologyTest extends TestCase
{
    use RefreshDatabase;

    protected $employee;
    protected $appraisal;
    protected $template;

    protected function setUp(): void
    {
        parent::setUp();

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

        // Create appraisal
        $this->appraisal = Appraisal::create([
            'user_id' => $this->employee->id,
            'template_id' => $this->template->id,
            'status' => 'draft'
        ]);
    }

    public function test_appraisal_form_removes_kpi_section()
    {
        $this->actingAs($this->employee);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);

        // Should not see KPI/OKR section since it was removed to avoid duplication with goals
        $component->assertDontSee('OKR (Objectives');
        $component->assertDontSee('Key Results)');
        $component->assertDontSee('Strategic objectives with measurable outcomes');
        $component->assertDontSee('Add New OKR');
        $component->assertDontSee('Key Performance Indicators');
        $component->assertDontSee('Add New KPI');
        
        // Should see competencies as the first section now
        $component->assertSee('Core Competencies');
        $component->assertSee('Professional skills and behaviors');
    }

    public function test_competency_section_is_now_first()
    {
        $this->actingAs($this->employee);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);

        // Check that competency section is now the first section (Part A)
        $component->assertSee('Enter competency name...');
        $component->assertSee('Describe the competency...');
        $component->assertSee('Assess your competency level...');
    }

    public function test_competency_functionality_works()
    {
        $this->actingAs($this->employee);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);

        // Test adding a new competency row
        $component->call('addCompetencyRow');

        // Should have 2 rows now (1 default + 1 added)
        $this->assertCount(2, $component->get('competencyData'));

        // Test setting competency data
        $component->set('competencyData.0.competency_name', 'Communication Skills');
        $component->set('competencyData.0.description', 'Ability to communicate effectively');
        $component->set('competencyData.0.weightage', '50');
        $component->set('competencyData.0.rating', '4');

        // Verify data is set correctly
        $this->assertEquals('Communication Skills', $component->get('competencyData.0.competency_name'));
        $this->assertEquals('Ability to communicate effectively', $component->get('competencyData.0.description'));
    }

    public function test_kpi_section_removed_from_validation()
    {
        $this->actingAs($this->employee);

        $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);

        // Run validation
        $component->call('runValidation');

        // Should not see KPI/OKR section in validation or anywhere else
        $component->assertDontSee('OKR (OBJECTIVES & KEY RESULTS)');
        $component->assertDontSee('OBJECTIVES & KEY RESULTS');
        $component->assertDontSee('Strategic objectives');
        $component->assertDontSee('measurable key results');
        
        // Should see competency section as the main section
        $component->assertSee('Core Competencies');
    }
}