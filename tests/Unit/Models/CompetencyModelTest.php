<?php

use App\Models\Competency;

test('it can calculate weighted self score', function () {
    $competency = new Competency([
        'rating' => 3,
        'weightage' => 20.0
    ]);

    $expectedScore = (3 * 20.0) / 100; // 0.6
    expect($competency->weighted_self_score)->toBe($expectedScore);
});

test('it returns zero weighted self score when rating is null', function () {
    $competency = new Competency([
        'rating' => null,
        'weightage' => 20.0
    ]);

    expect($competency->weighted_self_score)->toBe(0);
});

test('it can calculate weighted manager score', function () {
    $competency = new Competency([
        'manager_rating' => 4,
        'weightage' => 25.0
    ]);

    $expectedScore = (4 * 25.0) / 100; // 1.0
    expect($competency->weighted_manager_score)->toBe($expectedScore);
});

test('it returns zero weighted manager score when manager rating is null', function () {
    $competency = new Competency([
        'manager_rating' => null,
        'weightage' => 25.0
    ]);

    expect($competency->weighted_manager_score)->toBe(0);
});

test('it gets effective name preferring new over legacy', function () {
    $competency = new Competency([
        'competency_name' => 'Communication Skills',
        'name' => 'Old Communication'
    ]);

    expect($competency->effective_name)->toBe('Communication Skills');
});

test('it falls back to legacy name when competency name is null', function () {
    $competency = new Competency([
        'competency_name' => null,
        'name' => 'Legacy Communication'
    ]);

    expect($competency->effective_name)->toBe('Legacy Communication');
});

test('it returns empty string when both names are null', function () {
    $competency = new Competency([
        'competency_name' => null,
        'name' => null
    ]);

    expect($competency->effective_name)->toBe('');
});

test('it gets final rating preferring manager over self', function () {
    $competency = new Competency([
        'rating' => 2,
        'manager_rating' => 4
    ]);

    expect($competency->final_rating)->toBe(4);
});

test('it falls back to self rating when manager rating is null', function () {
    $competency = new Competency([
        'rating' => 2,
        'manager_rating' => null
    ]);

    expect($competency->final_rating)->toBe(2);
});

test('it handles empty string weightage as null', function () {
    $competency = new Competency();
    $competency->weightage = '';

    expect($competency->weightage)->toBeNull();
});

test('it handles empty string rating as null', function () {
    $competency = new Competency();
    $competency->rating = '';

    expect($competency->rating)->toBeNull();
});

test('it validates required fields', function () {
    $rules = Competency::validationRules();

    expect($rules['competency_name'])->toContain('required');
    expect($rules['description'])->toContain('required');
    expect($rules['assessment_of_performance'])->toContain('required');
    expect($rules['weightage'])->toContain('required');
    expect($rules['rating'])->toContain('required');
});

test('it validates weightage range', function () {
    $rules = Competency::validationRules();

    expect($rules['weightage'])->toContain('min:0');
    expect($rules['weightage'])->toContain('max:100');
});

test('it validates rating range', function () {
    $rules = Competency::validationRules();

    expect($rules['rating'])->toContain('min:1');
    expect($rules['rating'])->toContain('max:5');
});