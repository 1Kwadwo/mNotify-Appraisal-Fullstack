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
        'name' => 'Test Goal Template',
        'period' => 'Q1 2025',
        'description' => 'Test Description',
        'instructions' => 'Test Instructions',
        'start_date' => now()->subDays(5),
        'deadline' => now()->addDays(30),
        'is_active' => true,
        'is_published' => true,
    ]);
});

test('saveDraft handles empty target_date by setting default date', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Set goal item data with empty target_date
    $component->set('goalItems.0', [
        'id' => null,
        'title' => 'Test Goal',
        'description' => 'Test Description',
        'success_criteria' => 'Test Criteria',
        'priority' => 'High',
        'target_date' => '', // Empty target_date
        'category' => 'Performance',
        'weightage' => 50,
    ]);
    
    // Call saveDraft
    $component->call('saveDraft');
    
    // Verify goal item was saved with default target_date
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    expect($employeeGoal)->not->toBeNull();
    
    $goalItem = $employeeGoal->goalItems()->first();
    expect($goalItem)->not->toBeNull();
    expect($goalItem->title)->toBe('Test Goal');
    expect($goalItem->target_date)->not->toBeNull();
    
    // Verify target_date is set to 30 days from now (within 1 day tolerance)
    $expectedDate = now()->addDays(30);
    $actualDate = Carbon::parse($goalItem->target_date);
    expect($actualDate->diffInDays($expectedDate))->toBeLessThanOrEqual(1);
});

test('saveDraft preserves user-specified target_date when provided', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    $userSpecifiedDate = now()->addDays(60)->format('Y-m-d');
    
    // Set goal item data with user-specified target_date
    $component->set('goalItems.0', [
        'id' => null,
        'title' => 'Test Goal',
        'description' => 'Test Description',
        'success_criteria' => 'Test Criteria',
        'priority' => 'High',
        'target_date' => $userSpecifiedDate,
        'category' => 'Performance',
        'weightage' => 50,
    ]);
    
    // Call saveDraft
    $component->call('saveDraft');
    
    // Verify goal item was saved with user-specified target_date
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    $goalItem = $employeeGoal->goalItems()->first();
    expect($goalItem->target_date->format('Y-m-d'))->toBe($userSpecifiedDate);
});

test('saveDraft does not cause database constraint violations with null target_date', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Set goal item data with null target_date (simulating empty form field)
    $component->set('goalItems.0', [
        'id' => null,
        'title' => 'Test Goal',
        'description' => '',
        'success_criteria' => '',
        'priority' => 'Medium',
        'target_date' => null,
        'category' => 'Performance',
        'weightage' => 0,
    ]);
    
    // This should not throw a database constraint violation
    $component->call('saveDraft');
    
    // Verify the goal was saved successfully
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    expect($employeeGoal->goalItems()->count())->toBe(1);
});

test('submitGoals validates target_date is not null before submission', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Set goal item data with empty target_date
    $component->set('goalItems', [[
        'id' => null,
        'title' => 'Test Goal',
        'description' => 'Test Description',
        'success_criteria' => 'Test Criteria',
        'priority' => 'High',
        'target_date' => '', // Empty target_date
        'category' => 'Performance',
        'weightage' => 100,
    ]]);
    
    // Attempt to submit goals
    $component->call('submitGoals');
    
    // Check if there are validation errors
    expect($component->get('validationErrors'))->not->toBeEmpty();
    expect($component->get('validationErrors')[0])->toContain('Target date is required for submission');
    
    // Verify goal was not submitted
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    expect($employeeGoal->status)->not->toBe('submitted');
});

test('submitGoals shows clear error message when target_date is missing', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Set multiple goal items with missing target dates
    $component->set('goalItems', [
        [
            'id' => null,
            'title' => 'Goal 1',
            'description' => 'Description 1',
            'success_criteria' => 'Criteria 1',
            'priority' => 'High',
            'target_date' => '', // Empty
            'category' => 'Performance',
            'weightage' => 50,
        ],
        [
            'id' => null,
            'title' => 'Goal 2',
            'description' => 'Description 2',
            'success_criteria' => 'Criteria 2',
            'priority' => 'Medium',
            'target_date' => '', // Empty
            'category' => 'Development',
            'weightage' => 50,
        ]
    ]);
    
    // Attempt to submit goals
    $component->call('submitGoals');
    
    // Should show specific error messages for each goal
    $validationErrors = $component->get('validationErrors');
    expect($validationErrors)->toHaveCount(2);
    expect($validationErrors[0])->toContain('Goal 1: Target date is required for submission');
    expect($validationErrors[1])->toContain('Goal 2: Target date is required for submission');
});

test('submitGoals succeeds with system-generated default dates', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // First save as draft with empty target_date (will get system default)
    $component->set('goalItems', [[
        'id' => null,
        'title' => 'Test Goal',
        'description' => 'Test Description',
        'success_criteria' => 'Test Criteria',
        'priority' => 'High',
        'target_date' => '', // Empty - will get system default
        'category' => 'Performance',
        'weightage' => 100,
    ]]);
    
    $component->call('saveDraft');
    
    // Get the saved goal item to get its ID and default date
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    $goalItem = $employeeGoal->goalItems()->first();
    $defaultDate = $goalItem->target_date->format('Y-m-d');
    
    // Now try to submit with the system-generated default date (should succeed now)
    $component->set('goalItems', [[
        'id' => $goalItem->id,
        'title' => 'Test Goal',
        'description' => 'Test Description',
        'success_criteria' => 'Test Criteria',
        'priority' => 'High',
        'target_date' => $defaultDate, // System-generated default (now allowed)
        'category' => 'Performance',
        'weightage' => 100,
    ]]);
    
    $component->call('submitGoals');
    
    // Should succeed since we simplified validation
    $component->assertRedirect(route('dashboard'));
    
    // Verify goal was submitted
    $employeeGoal->refresh();
    expect($employeeGoal->status)->toBe('submitted');
});

test('submitGoals validates invalid date format', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    // Set goal item data with invalid target_date (November 31st doesn't exist)
    $component->set('goalItems', [[
        'id' => null,
        'title' => 'Test Goal',
        'description' => 'Test Description',
        'success_criteria' => 'Test Criteria',
        'priority' => 'High',
        'target_date' => '2026-11-31', // Invalid date
        'category' => 'Performance',
        'weightage' => 100,
    ]]);
    
    // Attempt to submit goals
    $component->call('submitGoals');
    
    // Should show validation error about invalid date
    $validationErrors = $component->get('validationErrors');
    expect($validationErrors)->not->toBeEmpty();
    expect($validationErrors[0])->toContain('Invalid date format');
});

test('submitGoals succeeds with user-specified target_dates', function () {
    $this->actingAs($this->user);
    
    $component = Livewire::test(EmployeeGoalForm::class, ['templateId' => $this->goalTemplate->id]);
    
    $userSpecifiedDate = now()->addDays(60)->format('Y-m-d');
    
    // Set goal item data with user-specified target_date
    $component->set('goalItems.0', [
        'id' => null,
        'title' => 'Test Goal',
        'description' => 'Test Description',
        'success_criteria' => 'Test Criteria',
        'priority' => 'High',
        'target_date' => $userSpecifiedDate,
        'category' => 'Performance',
        'weightage' => 100,
    ]);
    
    // Submit goals
    $component->call('submitGoals');
    
    // Should succeed and redirect
    $component->assertRedirect(route('dashboard'));
    
    // Verify goal was submitted
    $employeeGoal = EmployeeGoal::where('user_id', $this->user->id)
        ->where('goal_template_id', $this->goalTemplate->id)
        ->first();
    
    expect($employeeGoal->status)->toBe('submitted');
    expect($employeeGoal->submitted_at)->not->toBeNull();
});