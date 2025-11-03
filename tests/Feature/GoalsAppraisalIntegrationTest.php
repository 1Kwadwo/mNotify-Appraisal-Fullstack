<?php

use App\Models\User;
use App\Models\GoalTemplate;
use App\Models\EmployeeGoal;
use App\Models\GoalItem;
use App\Models\Appraisal;
use App\Models\AppraisalTemplate;
use App\Livewire\AppraisalForm;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'employee']);
    
    // Create OKR template and employee OKR
    $this->goalTemplate = GoalTemplate::create([
        'name' => 'Q1 2025 OKR (Objectives and Key Results)',
        'period' => 'Q1 2025',
        'description' => 'Test OKR (Objectives and Key Results)',
        'start_date' => now()->subDays(30),
        'deadline' => now()->addDays(30),
        'is_active' => true,
        'is_published' => true,
    ]);
    
    $this->employeeGoal = EmployeeGoal::create([
        'goal_template_id' => $this->goalTemplate->id,
        'user_id' => $this->user->id,
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);
    
    // Create OKR items
    $this->goalItem = GoalItem::create([
        'employee_goal_id' => $this->employeeGoal->id,
        'title' => 'Test OKR',
        'description' => 'Test Description',
        'success_criteria' => 'Test Criteria',
        'priority' => 'High',

        'category' => 'Performance',
        'weightage' => 100,
    ]);
    
    // Create appraisal template and appraisal
    $this->appraisalTemplate = AppraisalTemplate::create([
        'name' => 'Q1 2025 Appraisal',
        'period' => 'Q1 2025',
        'description' => 'Test Appraisal',
        'start_date' => now()->subDays(10),
        'deadline' => now()->addDays(20),
        'is_active' => true,
        'is_published' => true,
    ]);
    
    $this->appraisal = Appraisal::create([
        'template_id' => $this->appraisalTemplate->id,
        'user_id' => $this->user->id,
        'status' => 'draft',
    ]);
});

test('appraisal form loads employee OKRs correctly', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    // Check that OKR data is loaded
    expect($component->get('goalsData'))->toHaveCount(1);
    expect($component->get('goalsData')[0]['title'])->toBe('Test OKR');
    expect($component->get('goalsData')[0]['achievement_status'])->toBe('pending');
});

test('appraisal form can switch to OKR section', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    // Switch to OKR section
    $component->call('switchSection', 'part-e');
    
    expect($component->get('currentSection'))->toBe('part-e');
});

test('OKR completion status calculates correctly', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    // Initially should be 0% complete
    $component->call('getGoalsCompletionStatus');
    $status = $component->instance()->getGoalsCompletionStatus();
    expect($status['progress'])->toBe(0.0);
    
    // Update OKR achievement data
    $component->set('goalsData.0.achievement_status', 'achieved');
    $component->set('goalsData.0.achievement_percentage', 100);
    $component->set('goalsData.0.achievement_comments', 'OKR completed successfully');
    $component->set('goalsData.0.self_rating', 5);
    
    // Should now be 100% complete
    $status = $component->instance()->getGoalsCompletionStatus();
    expect($status['progress'])->toBe(100.0);
});

test('OKR achievement data is saved correctly', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    // Update OKR achievement data
    $component->set('goalsData.0.achievement_status', 'achieved');
    $component->set('goalsData.0.achievement_percentage', 95);
    $component->set('goalsData.0.achievement_comments', 'OKR mostly completed');
    $component->set('goalsData.0.self_rating', 4);
    $component->set('goalsData.0.achievement_evidence', 'Delivered project on time');
    
    // Save draft
    $component->call('saveDraft');
    
    // Verify data was saved to database
    $this->goalItem->refresh();
    expect($this->goalItem->achievement_status)->toBe('achieved');
    expect($this->goalItem->achievement_percentage)->toBe(95);
    expect($this->goalItem->achievement_comments)->toBe('OKR mostly completed');
    expect($this->goalItem->self_rating)->toBe(4);
    expect($this->goalItem->achievement_evidence)->toBe('Delivered project on time');
});