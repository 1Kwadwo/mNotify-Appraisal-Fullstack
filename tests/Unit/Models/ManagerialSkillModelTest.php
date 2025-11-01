<?php

use App\Models\ManagerialSkill;

test('it can calculate weighted self score', function () {
    $skill = new ManagerialSkill([
        'self_rating' => 5,
        'weightage' => 30.0
    ]);

    $expectedScore = (5 * 30.0) / 100; // 1.5
    expect($skill->weighted_self_score)->toBe($expectedScore);
});

test('it falls back to legacy rating for weighted self score', function () {
    $skill = new ManagerialSkill([
        'self_rating' => null,
        'rating' => 4,
        'weightage' => 25.0
    ]);

    $expectedScore = (4 * 25.0) / 100; // 1.0
    expect($skill->weighted_self_score)->toBe($expectedScore);
});

test('it returns zero weighted self score when no rating', function () {
    $skill = new ManagerialSkill([
        'self_rating' => null,
        'rating' => null,
        'weightage' => 25.0
    ]);

    expect($skill->weighted_self_score)->toBe(0);
});

test('it can calculate weighted manager score', function () {
    $skill = new ManagerialSkill([
        'manager_rating' => 3,
        'weightage' => 20.0
    ]);

    $expectedScore = (3 * 20.0) / 100; // 0.6
    expect($skill->weighted_manager_score)->toBe($expectedScore);
});

test('it returns zero weighted manager score when manager rating is null', function () {
    $skill = new ManagerialSkill([
        'manager_rating' => null,
        'weightage' => 20.0
    ]);

    expect($skill->weighted_manager_score)->toBe(0);
});

test('it gets effective skill preferring new over legacy', function () {
    $skill = new ManagerialSkill([
        'skill' => 'Leadership',
        'competency' => 'Old Leadership'
    ]);

    expect($skill->effective_skill)->toBe('Leadership');
});

test('it falls back to legacy competency when skill is null', function () {
    $skill = new ManagerialSkill([
        'skill' => null,
        'competency' => 'Legacy Leadership'
    ]);

    expect($skill->effective_skill)->toBe('Legacy Leadership');
});

test('it gets effective assessment preferring new over legacy', function () {
    $skill = new ManagerialSkill([
        'self_assessment' => 'New assessment text',
        'assessment_of_performance' => 'Old assessment text'
    ]);

    expect($skill->effective_assessment)->toBe('New assessment text');
});

test('it falls back to legacy assessment when self assessment is null', function () {
    $skill = new ManagerialSkill([
        'self_assessment' => null,
        'assessment_of_performance' => 'Legacy assessment text'
    ]);

    expect($skill->effective_assessment)->toBe('Legacy assessment text');
});

test('it gets final rating with priority order', function () {
    // Manager rating has highest priority
    $skill = new ManagerialSkill([
        'manager_rating' => 5,
        'self_rating' => 3,
        'rating' => 2
    ]);

    expect($skill->final_rating)->toBe(5);

    // Self rating has second priority
    $skill = new ManagerialSkill([
        'manager_rating' => null,
        'self_rating' => 3,
        'rating' => 2
    ]);

    expect($skill->final_rating)->toBe(3);

    // Legacy rating has lowest priority
    $skill = new ManagerialSkill([
        'manager_rating' => null,
        'self_rating' => null,
        'rating' => 2
    ]);

    expect($skill->final_rating)->toBe(2);
});

test('it handles empty string weightage as null', function () {
    $skill = new ManagerialSkill();
    $skill->weightage = '';

    expect($skill->weightage)->toBeNull();
});

test('it handles empty string self rating as null', function () {
    $skill = new ManagerialSkill();
    $skill->self_rating = '';

    expect($skill->self_rating)->toBeNull();
});

test('it validates required fields', function () {
    $rules = ManagerialSkill::validationRules();

    expect($rules['skill'])->toContain('required');
    expect($rules['description'])->toContain('required');
    expect($rules['self_assessment'])->toContain('required');
    expect($rules['weightage'])->toContain('required');
    expect($rules['self_rating'])->toContain('required');
});

test('it validates weightage range', function () {
    $rules = ManagerialSkill::validationRules();

    expect($rules['weightage'])->toContain('min:0');
    expect($rules['weightage'])->toContain('max:100');
});

test('it validates self rating range', function () {
    $rules = ManagerialSkill::validationRules();

    expect($rules['self_rating'])->toContain('min:1');
    expect($rules['self_rating'])->toContain('max:5');
});