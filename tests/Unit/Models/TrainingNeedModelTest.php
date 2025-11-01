<?php

use App\Models\TrainingNeed;

test('it provides priority levels with colors', function () {
    $levels = TrainingNeed::priorityLevels();

    expect($levels)->toHaveKey('High');
    expect($levels)->toHaveKey('Medium');
    expect($levels)->toHaveKey('Low');

    expect($levels['High']['color'])->toBe('red');
    expect($levels['Medium']['color'])->toBe('yellow');
    expect($levels['Low']['color'])->toBe('green');
});

test('it gets priority display information', function () {
    $trainingNeed = new TrainingNeed(['priority' => 'High']);
    $display = $trainingNeed->priority_display;

    expect($display['color'])->toBe('red');
    expect($display['text'])->toBe('High Priority');
});

test('it handles unknown priority gracefully', function () {
    $trainingNeed = new TrainingNeed(['priority' => 'Unknown']);
    $display = $trainingNeed->priority_display;

    expect($display['color'])->toBe('gray');
    expect($display['text'])->toBe('Unknown');
});

test('it gets effective skill area preferring new over legacy', function () {
    $trainingNeed = new TrainingNeed([
        'skill_area' => 'Communication Skills',
        'weaknesses_identified' => 'Old Communication Issues'
    ]);

    expect($trainingNeed->effective_skill_area)->toBe('Communication Skills');
});

test('it falls back to legacy weaknesses when skill area is null', function () {
    $trainingNeed = new TrainingNeed([
        'skill_area' => null,
        'weaknesses_identified' => 'Legacy Communication Issues'
    ]);

    expect($trainingNeed->effective_skill_area)->toBe('Legacy Communication Issues');
});

test('it returns empty string when both skill fields are null', function () {
    $trainingNeed = new TrainingNeed([
        'skill_area' => null,
        'weaknesses_identified' => null
    ]);

    expect($trainingNeed->effective_skill_area)->toBe('');
});

test('it identifies high priority training needs', function () {
    $highPriorityNeed = new TrainingNeed(['priority' => 'High']);
    expect($highPriorityNeed->is_high_priority)->toBeTrue();

    $mediumPriorityNeed = new TrainingNeed(['priority' => 'Medium']);
    expect($mediumPriorityNeed->is_high_priority)->toBeFalse();

    $lowPriorityNeed = new TrainingNeed(['priority' => 'Low']);
    expect($lowPriorityNeed->is_high_priority)->toBeFalse();
});

test('it validates required fields', function () {
    $rules = TrainingNeed::validationRules();

    expect($rules['skill_area'])->toContain('required');
    expect($rules['current_level'])->toContain('required');
    expect($rules['target_level'])->toContain('required');
    expect($rules['priority'])->toContain('required');
});

test('it validates priority values', function () {
    $rules = TrainingNeed::validationRules();

    expect($rules['priority'])->toContain('in:High,Medium,Low');
});

test('it validates deadline is future date', function () {
    $rules = TrainingNeed::validationRules();

    expect($rules['deadline'])->toContain('after:today');
});

test('skill area accessor falls back to weaknesses identified', function () {
    $trainingNeed = new TrainingNeed();
    $trainingNeed->setRawAttributes([
        'skill_area' => null,
        'weaknesses_identified' => 'Legacy weakness'
    ]);

    expect($trainingNeed->skill_area)->toBe('Legacy weakness');
});

test('skill area accessor returns skill area when available', function () {
    $trainingNeed = new TrainingNeed();
    $trainingNeed->setRawAttributes([
        'skill_area' => 'New skill area',
        'weaknesses_identified' => 'Legacy weakness'
    ]);

    expect($trainingNeed->skill_area)->toBe('New skill area');
});