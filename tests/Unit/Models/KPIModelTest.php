<?php

use App\Models\KPI;

test('it can calculate weighted self score', function () {
    $kpi = new KPI([
        'rating' => 4,
        'weightage' => 25.0
    ]);

    $expectedScore = (4 * 25.0) / 100; // 1.0
    expect($kpi->weighted_self_score)->toBe($expectedScore);
});

test('it returns zero weighted self score when rating is null', function () {
    $kpi = new KPI([
        'rating' => null,
        'weightage' => 25.0
    ]);

    expect($kpi->weighted_self_score)->toBe(0);
});

test('it returns zero weighted self score when weightage is null', function () {
    $kpi = new KPI([
        'rating' => 4,
        'weightage' => null
    ]);

    expect($kpi->weighted_self_score)->toBe(0);
});

test('it can calculate weighted manager score', function () {
    $kpi = new KPI([
        'manager_rating' => 5,
        'weightage' => 30.0
    ]);

    $expectedScore = (5 * 30.0) / 100; // 1.5
    expect($kpi->weighted_manager_score)->toBe($expectedScore);
});

test('it returns zero weighted manager score when manager rating is null', function () {
    $kpi = new KPI([
        'manager_rating' => null,
        'weightage' => 30.0
    ]);

    expect($kpi->weighted_manager_score)->toBe(0);
});

test('it gets effective weightage preferring new over legacy', function () {
    $kpi = new KPI([
        'weightage' => 25.0,
        'weight' => 20.0
    ]);

    expect((float) $kpi->effective_weightage)->toBe(25.0);
});

test('it falls back to legacy weight when weightage is null', function () {
    $kpi = new KPI([
        'weightage' => null,
        'weight' => 20.0
    ]);

    expect((float) $kpi->effective_weightage)->toBe(20.0);
});

test('it returns zero when both weightage and weight are null', function () {
    $kpi = new KPI([
        'weightage' => null,
        'weight' => null
    ]);

    expect($kpi->effective_weightage)->toBe(0);
});

test('it gets final rating preferring manager over self', function () {
    $kpi = new KPI([
        'rating' => 3,
        'manager_rating' => 4
    ]);

    expect($kpi->final_rating)->toBe(4);
});

test('it falls back to self rating when manager rating is null', function () {
    $kpi = new KPI([
        'rating' => 3,
        'manager_rating' => null
    ]);

    expect($kpi->final_rating)->toBe(3);
});

test('it handles empty string weightage as null', function () {
    $kpi = new KPI();
    $kpi->weightage = '';

    expect($kpi->weightage)->toBeNull();
});

test('it handles empty string rating as null', function () {
    $kpi = new KPI();
    $kpi->rating = '';

    expect($kpi->rating)->toBeNull();
});

test('it validates required fields', function () {
    $rules = KPI::validationRules();

    expect($rules['objective'])->toContain('required');
    expect($rules['key_results'])->toContain('required');
    expect($rules['assessment_of_performance'])->toContain('required');
    expect($rules['weightage'])->toContain('required');
    expect($rules['rating'])->toContain('required');
});

test('it validates weightage range', function () {
    $rules = KPI::validationRules();

    expect($rules['weightage'])->toContain('min:0');
    expect($rules['weightage'])->toContain('max:100');
});

test('it validates rating range', function () {
    $rules = KPI::validationRules();

    expect($rules['rating'])->toContain('min:1');
    expect($rules['rating'])->toContain('max:5');
});