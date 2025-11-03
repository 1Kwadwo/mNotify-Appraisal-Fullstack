<?php

use App\Livewire\EmployeeGoalForm;
use App\Models\User;
use App\Models\GoalTemplate;
use App\Models\EmployeeGoal;
use App\Models\GoalItem;
use Livewire\Livewire;
use Carbon\Carbon;

beforeEach(function () {
    $this->user = User::factory()->create([
        'role' => 'employee'
    ]);
    
    $this->goalTemplate = GoalTemplate::create([
        'name' => 'Test OKR Template',
        'period' => 'Q1 2025',
        'description' => 'Test Description',
        'instructions' => 'Test Instructions',
        'start_date' => now()->subDays(5),
        'deadline' => now()->addDays(30),
        'is_active' => true,
        'is_published' => true,
    ]);
});

test('saveDraft saves OKR data correctly', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Set OKR item data
    $component->set('goalItems.0', [
        'id' => null,
        'title' => 'Test OKR',
        'description' => 'Test Description',
        'success_criteria' => 'Test Criteria',
        'weightage' => 50,
    ]);
    
    // Call saveDraft
    $component->call('saveDraft');
    
    // Verify OKR item was saved
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    expect($employeeGoal)->not->toBeNull();
    
    $goalItem = $employeeGoal->goalItems()->first();
    expect($goalItem)->not->toBeNull();
    expect($goalItem->title)->toBe('Test OKR');
    expect($goalItem->description)->toBe('Test Description');
    expect($goalItem->success_criteria)->toBe('Test Criteria');
    expect((float)$goalItem->weightage)->toBe(50.0);
});

test('saveDraft handles multiple OKRs correctly', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Add a second OKR
    $component->call('addGoalItem');
    
    // Set data for both OKRs
    $component->set('goalItems.0', [
        'id' => null,
        'title' => 'First OKR',
        'description' => 'First Description',
        'success_criteria' => 'First Criteria',
        'weightage' => 60,
    ]);
    
    $component->set('goalItems.1', [
        'id' => null,
        'title' => 'Second OKR',
        'description' => 'Second Description',
        'success_criteria' => 'Second Criteria',
        'weightage' => 40,
    ]);
    
    // Call saveDraft
    $component->call('saveDraft');
    
    // Verify both OKRs were saved
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    expect($employeeGoal->goalItems()->count())->toBe(2);
    expect($component->get('totalWeightage'))->toBe(100.0);
});

test('saveDraft handles partial data correctly', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Set OKR item data with minimal information (simulating partial form completion)
    $component->set('goalItems.0', [
        'id' => null,
        'title' => 'Test OKR',
        'description' => '',
        'success_criteria' => '',
        'weightage' => 0,
    ]);
    
    // This should save successfully as a draft
    $component->call('saveDraft');
    
    // Verify the OKR was saved successfully
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    expect($employeeGoal->goalItems()->count())->toBe(1);
    expect($employeeGoal->goalItems()->first()->title)->toBe('Test OKR');
});

test('submitGoals validates required fields before submission', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Set OKR item data with missing required fields
    $component->set('goalItems', [[
        'id' => null,
        'title' => '', // Empty title
        'description' => 'Test Description',
        'success_criteria' => '', // Empty success criteria
        'weightage' => 100,
    ]]);
    
    // Attempt to submit OKRs
    $component->call('submitGoals');
    
    // Should have validation errors
    $component->assertHasErrors([
        'goalItems.0.title',
        'goalItems.0.success_criteria'
    ]);
    
    // Verify OKR was not submitted
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    expect($employeeGoal->status)->not->toBe('submitted');
});

test('submitGoals succeeds with complete OKR data', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Set complete OKR data
    $component->set('goalItems', [
        [
            'id' => null,
            'title' => 'OKR 1',
            'description' => 'Description 1',
            'success_criteria' => 'Criteria 1',
            'weightage' => 60,
        ],
        [
            'id' => null,
            'title' => 'OKR 2',
            'description' => 'Description 2',
            'success_criteria' => 'Criteria 2',
            'weightage' => 40,
        ]
    ]);
    
    // Submit OKRs
    $component->call('submitGoals');
    
    // Should succeed and redirect
    $component->assertRedirect(route('dashboard'));
    
    // Verify OKRs were submitted
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    expect($employeeGoal->status)->toBe('submitted');
    expect($employeeGoal->submitted_at)->not->toBeNull();
    expect($employeeGoal->goalItems()->count())->toBe(2);
});

