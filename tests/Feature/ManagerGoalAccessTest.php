<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\GoalTemplate;
use Livewire\Livewire;
use App\Livewire\AppraisalDashboard;

class ManagerGoalAccessTest extends TestCase
{
    use RefreshDatabase;

    protected $manager;
    protected $goalTemplate;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a manager
        $this->manager = User::factory()->create([
            'role' => 'manager',
            'name' => 'Test Manager',
            'email' => 'manager@test.com'
        ]);

        // Create an active goal template
        $this->goalTemplate = GoalTemplate::create([
            'name' => 'Q4 2024 Goals',
            'period' => 'Q4 2024',
            'description' => 'Test goal template',
            'instructions' => 'Test instructions',
            'is_active' => true,
            'is_published' => true,
            'start_date' => now()->subDays(1),
            'deadline' => now()->addDays(30)
        ]);
    }

    public function test_manager_can_see_active_goal_template()
    {
        $this->actingAs($this->manager);

        $component = Livewire::test(AppraisalDashboard::class);

        // Check that the component loads the active goal template
        $component->assertSet('activeGoalTemplate.id', $this->goalTemplate->id);
        $component->assertSet('activeGoalTemplate.name', 'Q4 2024 Goals');
    }

    public function test_manager_can_access_goal_form()
    {
        $this->actingAs($this->manager);

        $component = Livewire::test(AppraisalDashboard::class)
            ->call('accessGoalForm');

        // Should redirect to the goal form
        $component->assertRedirect(route('goals.form', $this->goalTemplate->id));
    }

    public function test_manager_dashboard_includes_goal_template_access()
    {
        $this->actingAs($this->manager);

        // Test that the manager dashboard route works
        $response = $this->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertSee('mNotify Manager Dashboard');
        
        // The dashboard should include the AppraisalDashboard component
        // which provides access to goal templates
        $response->assertSeeLivewire('appraisal-dashboard');
    }

    public function test_manager_cannot_access_goal_form_when_template_not_available()
    {
        // Make the goal template unavailable
        $this->goalTemplate->update([
            'is_active' => false,
            'is_published' => false
        ]);

        $this->actingAs($this->manager);

        $component = Livewire::test(AppraisalDashboard::class)
            ->call('accessGoalForm');

        // Should show error message
        $component->assertHasErrors();
    }

    public function test_manager_sees_goal_template_in_dashboard_view()
    {
        $this->actingAs($this->manager);

        $component = Livewire::test(AppraisalDashboard::class);

        // Should see the goal template name and period
        $component->assertSee('Q4 2024 Goals');
        $component->assertSee('Q4 2024');
        $component->assertSee('Start Goal Setting');
    }
}