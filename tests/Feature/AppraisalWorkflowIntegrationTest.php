<?php

use App\Models\User;
use App\Models\Appraisal;
use App\Models\AppraisalTemplate;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use App\Models\ManagerialSkill;
use App\Livewire\AppraisalForm;
use App\Livewire\ManagerReviewForm;
use App\Livewire\HRReviewForm;
use Livewire\Livewire;

beforeEach(function () {
    // Create test users with different roles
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
    
    $this->hr = User::factory()->create([
        'role' => 'hr',
        'name' => 'HR Person',
        'email' => 'hr@test.com'
    ]);
    
    // Set manager relationship
    $this->employee->update(['manager_id' => $this->manager->id]);
    
    // Create appraisal template
    $this->template = AppraisalTemplate::factory()->create([
        'name' => 'Test Template',
        'period' => '2024-Q1'
    ]);
    
    // Create appraisal
    $this->appraisal = Appraisal::factory()->create([
        'user_id' => $this->employee->id,
        'manager_id' => $this->manager->id,
        'template_id' => $this->template->id,
        'status' => 'draft'
    ]);
});

test('complete appraisal submission workflow from employee to HR completion', function () {
    // Step 1: Employee completes and submits appraisal
    $this->actingAs($this->employee);
    
    $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    // Fill Competency data with proper weightage totaling 100%
    $competencyData = [
        [
            'competency_name' => 'Communication',
            'description' => 'Effective verbal and written communication',
            'self_assessment' => 'Strong communication skills demonstrated',
            'weightage' => 50,
            'rating' => 4
        ],
        [
            'competency_name' => 'Problem Solving',
            'description' => 'Analytical thinking and solution development',
            'self_assessment' => 'Consistently solve complex problems',
            'weightage' => 50,
            'rating' => 5
        ]
    ];
    
    // Fill Training data
    $trainingData = [
        [
            'skill_area' => 'Leadership Development',
            'current_level' => 'Intermediate',
            'target_level' => 'Advanced',
            'priority' => 'High',
            'deadline' => '2024-12-31'
        ]
    ];
    
    $component
        ->set('competencyData', $competencyData)
        ->set('trainingData', $trainingData)
        ->call('submitAppraisal');
    
    // Verify appraisal was submitted
    $this->appraisal->refresh();
    expect($this->appraisal->status)->toBe('submitted');
    expect($this->appraisal->submitted_at)->not->toBeNull();
    
    // Verify Competency data was saved (KPI section removed per OKR terminology update)
    expect($this->appraisal->competencies)->toHaveCount(2);
    $firstCompetency = $this->appraisal->competencies->first();
    expect($firstCompetency->competency_name)->toBe('Communication');
    expect((float)$firstCompetency->weightage)->toBe(50.0);
    
    // Verify Training data was saved
    expect($this->appraisal->trainingNeeds)->toHaveCount(1);
    $firstTraining = $this->appraisal->trainingNeeds->first();
    expect($firstTraining->skill_area)->toBe('Leadership Development');
    expect($firstTraining->priority)->toBe('High');
    
    // Step 2: Manager reviews and approves appraisal
    $this->actingAs($this->manager);
    
    $managerComponent = Livewire::test(ManagerReviewForm::class, ['appraisalId' => $this->appraisal->id]);
    
    // Manager provides ratings and feedback (KPI section removed per OKR terminology update)
    $competencyRatings = [];
    foreach ($this->appraisal->competencies as $competency) {
        $competencyRatings[$competency->id] = 4; // Manager rating
    }
    
    $managerComponent
        ->set('managerComments', 'Employee has shown excellent performance this quarter with strong results in all areas.')
        ->set('overallRating', 4)
        ->set('developmentRecommendations', 'Continue focus on leadership development and consider advanced training programs.')
        ->set('competencyRatings', $competencyRatings)
        ->call('approveAppraisal');
    
    // Verify manager review was completed (new workflow: Employee → Manager → CEO → HR)
    $this->appraisal->refresh();
    expect($this->appraisal->status)->toBe('ceo_review');
    expect($this->appraisal->manager_comments)->toBe('Employee has shown excellent performance this quarter with strong results in all areas.');
    expect($this->appraisal->manager_overall_rating)->toBe(4);
    
    // Verify manager ratings were saved for competencies
    $this->appraisal->competencies->each(function ($competency) {
        expect($competency->manager_rating)->toBe(4);
    });
    
    // Step 3: CEO reviews and approves appraisal
    $ceo = User::factory()->create([
        'role' => 'ceo',
        'name' => 'CEO Person',
        'email' => 'ceo@test.com'
    ]);
    
    $this->actingAs($ceo);
    
    $ceoComponent = Livewire::test(\App\Livewire\CEOReviewForm::class, ['appraisalId' => $this->appraisal->id]);
    
    $ceoComponent
        ->set('ceoComments', 'Excellent performance review. Strong leadership potential demonstrated.')
        ->set('ceoOverallRating', 5)
        ->call('approveAndForward');
    
    // Verify CEO review was completed
    $this->appraisal->refresh();
    expect($this->appraisal->status)->toBe('hr_review');
    expect($this->appraisal->ceo_comments)->toBe('Excellent performance review. Strong leadership potential demonstrated.');
    expect($this->appraisal->ceo_overall_rating)->toBe(5);
    
    // Step 4: HR reviews and completes appraisal
    $this->actingAs($this->hr);
    
    $hrComponent = Livewire::test(HRReviewForm::class, ['appraisalId' => $this->appraisal->id]);
    
    $hrComponent
        ->set('hrComments', 'Excellent performance review. Employee demonstrates strong capabilities and growth potential.')
        ->set('hrOverallRating', 4)
        ->set('finalRecommendation', 'Recommend for promotion consideration and salary increase.')
        ->set('salaryIncrease', 8.5)
        ->set('promotionRecommendation', true)
        ->set('trainingBudgetApproved', 2500)
        ->call('approveAppraisal');
    
    // Verify HR final approval
    $this->appraisal->refresh();
    expect($this->appraisal->status)->toBe('completed');
    expect($this->appraisal->hr_comments)->toBe('Excellent performance review. Employee demonstrates strong capabilities and growth potential.');
    expect($this->appraisal->hr_overall_rating)->toBe(4);
    expect($this->appraisal->salary_increase_percentage)->toBe(8.5);
    expect($this->appraisal->promotion_recommendation)->toBe(true);
    expect($this->appraisal->training_budget_approved)->toBe(2500.0);
    expect($this->appraisal->completed_at)->not->toBeNull();
});

test('manager appraisal submission workflow with managerial skills section', function () {
    // Create manager employee
    $managerEmployee = User::factory()->create([
        'role' => 'manager',
        'name' => 'Manager Employee',
        'email' => 'manager.employee@test.com',
        'manager_id' => $this->manager->id
    ]);
    
    $managerAppraisal = Appraisal::factory()->create([
        'user_id' => $managerEmployee->id,
        'manager_id' => $this->manager->id,
        'template_id' => $this->template->id,
        'status' => 'draft'
    ]);
    
    $this->actingAs($managerEmployee);
    
    $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $managerAppraisal->id]);
    
    // Verify manager sees managerial skills section
    expect($component->get('isManager'))->toBe(true);
    
    // Fill all sections including managerial skills (KPI section removed per OKR terminology update)
    $competencyData = [
        [
            'competency_name' => 'Strategic Thinking',
            'description' => 'Long-term planning and vision',
            'self_assessment' => 'Developed comprehensive strategic plans',
            'weightage' => 100,
            'rating' => 4
        ]
    ];
    
    $trainingData = [
        [
            'skill_area' => 'Executive Leadership',
            'current_level' => 'Advanced',
            'target_level' => 'Expert',
            'priority' => 'Medium',
            'deadline' => '2024-12-31'
        ]
    ];
    
    $managerialData = [
        [
            'skill' => 'Team Leadership',
            'description' => 'Leading and motivating team members',
            'self_assessment' => 'Successfully led team through major project',
            'weightage' => 60,
            'rating' => 5
        ],
        [
            'skill' => 'Decision Making',
            'description' => 'Making effective business decisions',
            'self_assessment' => 'Made several critical decisions with positive outcomes',
            'weightage' => 40,
            'rating' => 4
        ]
    ];
    
    $component
        ->set('competencyData', $competencyData)
        ->set('trainingData', $trainingData)
        ->set('managerialData', $managerialData)
        ->call('submitAppraisal');
    
    // Verify all sections were saved including managerial skills
    $managerAppraisal->refresh();
    expect($managerAppraisal->status)->toBe('submitted');
    expect($managerAppraisal->managerialSkills)->toHaveCount(2);
    
    $firstManagerialSkill = $managerAppraisal->managerialSkills->first();
    expect($firstManagerialSkill->skill)->toBe('Team Leadership');
    expect((float)$firstManagerialSkill->weightage)->toBe(60.0);
    expect($firstManagerialSkill->self_rating)->toBe(5);
});

test('appraisal form validation prevents submission with invalid data', function () {
    $this->actingAs($this->employee);
    
    $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    // Try to submit with invalid weightage totals (KPI section removed per OKR terminology update)
    $invalidCompetencyData = [
        [
            'competency_name' => 'Test competency',
            'description' => 'Test description',
            'self_assessment' => 'Test assessment',
            'weightage' => 120, // Over 100%
            'rating' => 4
        ]
    ];
    
    $component
        ->set('competencyData', $invalidCompetencyData)
        ->call('submitAppraisal');
    
    // Verify appraisal was not submitted due to validation errors
    $this->appraisal->refresh();
    expect($this->appraisal->status)->toBe('draft');
    expect($this->appraisal->submitted_at)->toBeNull();
});

test('auto-save functionality preserves data during form completion', function () {
    $this->actingAs($this->employee);
    
    $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    // Simulate partial data entry (KPI section removed per OKR terminology update)
    $partialCompetencyData = [
        [
            'competency_name' => 'Partial competency entry',
            'description' => 'Partial description',
            'self_assessment' => '',
            'weightage' => '',
            'rating' => ''
        ]
    ];
    
    $component
        ->set('competencyData', $partialCompetencyData)
        ->call('autoSave');
    
    // Verify auto-save status
    expect($component->get('autoSaveStatus'))->toBe('saved');
    
    // Verify partial data was saved
    $this->appraisal->refresh();
    expect($this->appraisal->competencies)->toHaveCount(1);
    $savedCompetency = $this->appraisal->competencies->first();
    expect($savedCompetency->competency_name)->toBe('Partial competency entry');
    expect($savedCompetency->description)->toBe('Partial description');
    expect($savedCompetency->self_assessment)->toBe('');
    
    // Verify appraisal status remains draft during auto-save
    expect($this->appraisal->status)->toBe('draft');
});

test('manager can send appraisal back to employee for revision', function () {
    // Set up submitted appraisal
    $this->appraisal->update([
        'status' => 'submitted',
        'submitted_at' => now()
    ]);
    
    $this->actingAs($this->manager);
    
    $component = Livewire::test(ManagerReviewForm::class, ['appraisalId' => $this->appraisal->id]);
    
    $component
        ->set('managerComments', 'Please provide more detailed assessment in the KPI section.')
        ->call('sendBackToEmployee');
    
    // Verify appraisal was sent back to employee
    $this->appraisal->refresh();
    expect($this->appraisal->status)->toBe('draft');
    expect($this->appraisal->manager_comments)->toBe('Please provide more detailed assessment in the KPI section.');
});

test('HR can send appraisal back to manager for revision', function () {
    // Set up appraisal in HR review status
    $this->appraisal->update([
        'status' => 'hr_review',
        'manager_comments' => 'Initial manager review',
        'manager_overall_rating' => 3
    ]);
    
    $this->actingAs($this->hr);
    
    $component = Livewire::test(HRReviewForm::class, ['appraisalId' => $this->appraisal->id]);
    
    $component
        ->set('hrComments', 'Manager ratings seem inconsistent with comments. Please review.')
        ->call('sendBackToManager');
    
    // Verify appraisal was sent back to manager
    $this->appraisal->refresh();
    expect($this->appraisal->status)->toBe('manager_review');
    expect($this->appraisal->hr_comments)->toBe('Manager ratings seem inconsistent with comments. Please review.');
});

test('weighted score calculations are accurate throughout workflow', function () {
    $this->actingAs($this->employee);
    
    // Create appraisal with known data for calculation verification (KPI section removed per OKR terminology update)
    $competencyData = [
        [
            'competency_name' => 'Competency 1',
            'description' => 'Description 1',
            'self_assessment' => 'Assessment 1',
            'weightage' => 60,
            'rating' => 4
        ],
        [
            'competency_name' => 'Competency 2',
            'description' => 'Description 2',
            'self_assessment' => 'Assessment 2',
            'weightage' => 40,
            'rating' => 5
        ]
    ];
    
    $component = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    $component
        ->set('competencyData', $competencyData)
        ->call('submitAppraisal');
    
    // Verify weighted calculations
    $this->appraisal->refresh();
    
    // Expected Competency score: (4 * 60 + 5 * 40) / 100 = (240 + 200) / 100 = 4.4
    expect((float)$this->appraisal->competency_score)->toBe(4.4);
    
    // Since KPI section is removed, total score should be based on competency score
    expect((float)$this->appraisal->total_score)->toBe(4.4);
});

test('data persistence across multiple sessions and page reloads', function () {
    $this->actingAs($this->employee);
    
    // First session: Enter partial data (KPI section removed per OKR terminology update)
    $component1 = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    $initialCompetencyData = [
        [
            'competency_name' => 'Session 1 competency',
            'description' => 'Session 1 description',
            'self_assessment' => 'Session 1 assessment',
            'weightage' => 50,
            'rating' => 3
        ]
    ];
    
    $component1
        ->set('competencyData', $initialCompetencyData)
        ->call('saveDraft');
    
    // Simulate new session/page reload
    $component2 = Livewire::test(AppraisalForm::class, ['appraisalId' => $this->appraisal->id]);
    
    // Verify data was loaded from database
    $loadedCompetencyData = $component2->get('competencyData');
    expect($loadedCompetencyData[0]['competency_name'])->toBe('Session 1 competency');
    expect($loadedCompetencyData[0]['weightage'])->toBe(50);
    expect($loadedCompetencyData[0]['rating'])->toBe(3);
    
    // Add more data in second session
    $updatedCompetencyData = $loadedCompetencyData;
    $updatedCompetencyData[0]['weightage'] = 60;
    $updatedCompetencyData[] = [
        'competency_name' => 'Session 2 competency',
        'description' => 'Session 2 description',
        'self_assessment' => 'Session 2 assessment',
        'weightage' => 40,
        'rating' => 4
    ];
    
    $component2
        ->set('competencyData', $updatedCompetencyData)
        ->call('saveDraft');
    
    // Verify final persistence
    $this->appraisal->refresh();
    expect($this->appraisal->competencies)->toHaveCount(2);
    
    $competencies = $this->appraisal->competencies->sortBy('id');
    expect($competencies->first()->competency_name)->toBe('Session 1 competency');
    expect((float)$competencies->first()->weightage)->toBe(60.0);
    expect($competencies->last()->competency_name)->toBe('Session 2 competency');
    expect((float)$competencies->last()->weightage)->toBe(40.0);
});