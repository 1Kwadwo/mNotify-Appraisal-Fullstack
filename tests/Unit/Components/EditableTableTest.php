<?php

use App\Livewire\EditableTable;

test('it can initialize with correct properties', function () {
    $columns = [
        'objective' => ['type' => 'textarea', 'required' => true, 'label' => 'Objective'],
        'weightage' => ['type' => 'number', 'required' => true, 'label' => 'Weightage']
    ];

    $rows = [
        ['objective' => 'Test objective', 'weightage' => 50.0]
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, $rows, 'kpi');

    expect($component->sectionTitle)->toBe('Test Section');
    expect($component->columns)->toBe($columns);
    expect($component->rows)->toBe($rows);
    expect($component->sectionType)->toBe('kpi');
});

test('it starts with empty row when no rows provided', function () {
    $columns = [
        'objective' => ['type' => 'textarea', 'required' => true, 'label' => 'Objective']
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, [], 'kpi');

    expect($component->rows)->toBe([[]]);
});

test('it can add a new row', function () {
    $columns = [
        'objective' => ['type' => 'textarea', 'label' => 'Objective'],
        'weightage' => ['type' => 'number', 'label' => 'Weightage']
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, [[]], 'kpi');

    // Initially has one empty row
    expect(count($component->rows))->toBe(1);

    $component->addRow();

    // Should now have two rows
    expect(count($component->rows))->toBe(2);

    // New row should have empty values for all columns
    $newRow = $component->rows[1];
    expect($newRow['objective'])->toBe('');
    expect($newRow['weightage'])->toBe('');
});

test('it can remove a row', function () {
    $columns = [
        'objective' => ['type' => 'textarea', 'label' => 'Objective']
    ];

    $rows = [
        ['objective' => 'First objective'],
        ['objective' => 'Second objective'],
        ['objective' => 'Third objective']
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, $rows, 'kpi');

    // Initially has three rows
    expect(count($component->rows))->toBe(3);

    $component->removeRow(1); // Remove middle row

    // Should now have two rows
    expect(count($component->rows))->toBe(2);
    expect($component->rows[0]['objective'])->toBe('First objective');
    expect($component->rows[1]['objective'])->toBe('Third objective');
});

test('it maintains minimum of one row', function () {
    $columns = [
        'objective' => ['type' => 'textarea', 'label' => 'Objective']
    ];

    $rows = [
        ['objective' => 'Only objective']
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, $rows, 'kpi');

    $component->removeRow(0);

    // Should still have one row
    expect(count($component->rows))->toBe(1);
});

test('it calculates total weightage correctly', function () {
    $columns = [
        'objective' => ['type' => 'textarea', 'label' => 'Objective'],
        'weightage' => ['type' => 'number', 'label' => 'Weightage']
    ];

    $rows = [
        ['objective' => 'First', 'weightage' => 30.0],
        ['objective' => 'Second', 'weightage' => 25.5],
        ['objective' => 'Third', 'weightage' => 44.5]
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, $rows, 'kpi');

    expect($component->totalWeightage)->toBe(100.0);
});

test('it ignores non numeric weightage values in calculation', function () {
    $columns = [
        'objective' => ['type' => 'textarea', 'label' => 'Objective'],
        'weightage' => ['type' => 'number', 'label' => 'Weightage']
    ];

    $rows = [
        ['objective' => 'First', 'weightage' => 30.0],
        ['objective' => 'Second', 'weightage' => ''], // Empty string
        ['objective' => 'Third', 'weightage' => 'invalid'], // Invalid string
        ['objective' => 'Fourth', 'weightage' => 20.0]
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, $rows, 'kpi');

    expect($component->totalWeightage)->toBe(50.0);
});

test('it validates required fields', function () {
    $columns = [
        'objective' => ['type' => 'textarea', 'required' => true, 'label' => 'Objective'],
        'weightage' => ['type' => 'number', 'required' => true, 'label' => 'Weightage']
    ];

    $rows = [
        ['objective' => '', 'weightage' => 50.0], // Missing required objective
        ['objective' => 'Valid objective', 'weightage' => ''] // Missing required weightage
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, $rows, 'kpi');

    $isValid = $component->validateSection();

    expect($isValid)->toBeFalse();
    expect($component->validationErrors[0]['objective'])->toBe('Objective is required');
    expect($component->validationErrors[1]['weightage'])->toBe('Weightage is required');
});

test('it validates weightage range', function () {
    $columns = [
        'weightage' => ['type' => 'number', 'label' => 'Weightage']
    ];

    $rows = [
        ['weightage' => -10.0], // Below minimum
        ['weightage' => 150.0]  // Above maximum
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, $rows, 'kpi');

    $isValid = $component->validateSection();

    expect($isValid)->toBeFalse();
    expect($component->validationErrors[0]['weightage'])->toBe('Weightage must be between 0 and 100');
    expect($component->validationErrors[1]['weightage'])->toBe('Weightage must be between 0 and 100');
});

test('it validates rating range', function () {
    $columns = [
        'rating' => ['type' => 'select', 'label' => 'Rating']
    ];

    $rows = [
        ['rating' => 0],  // Below minimum
        ['rating' => 6]   // Above maximum
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, $rows, 'kpi');

    $isValid = $component->validateSection();

    expect($isValid)->toBeFalse();
    
    // Check if validation errors exist and contain rating errors
    expect($component->validationErrors)->not->toBeEmpty();
    
    // Find the rating validation errors
    $hasRatingErrors = false;
    foreach ($component->validationErrors as $rowErrors) {
        if (isset($rowErrors['rating']) && str_contains($rowErrors['rating'], 'Rating must be between 1 and 5')) {
            $hasRatingErrors = true;
            break;
        }
    }
    
    expect($hasRatingErrors)->toBeTrue();
});

test('it returns correct weightage status for perfect total', function () {
    $component = new EditableTable();
    $component->mount('Test Section', [], [], 'kpi');
    $component->totalWeightage = 100.0;
    
    $status = $component->getWeightageStatus();

    expect($status['status'])->toBe('success');
    expect($status['message'])->toBe('Perfect! Total: 100%');
});

test('it returns correct weightage status for over limit', function () {
    $component = new EditableTable();
    $component->mount('Test Section', [], [], 'kpi');
    $component->totalWeightage = 120.0;
    
    $status = $component->getWeightageStatus();

    expect($status['status'])->toBe('error');
    expect($status['message'])->toBe('Over limit! Total: 120%');
});

test('it returns correct weightage status for under target', function () {
    $component = new EditableTable();
    $component->mount('Test Section', [], [], 'kpi');
    $component->totalWeightage = 80.0;
    
    $status = $component->getWeightageStatus();

    expect($status['status'])->toBe('warning');
    expect($status['message'])->toBe('Under target. Total: 80%');
});

test('it returns no weightage required for training section', function () {
    $component = new EditableTable();
    $component->mount('Training Section', [], [], 'training');
    
    $status = $component->getWeightageStatus();

    expect($status['status'])->toBe('success');
    expect($status['message'])->toBe('No weightage required');
});

test('it recalculates weightage when weightage field is updated', function () {
    $columns = [
        'objective' => ['type' => 'textarea', 'label' => 'Objective'],
        'weightage' => ['type' => 'number', 'label' => 'Weightage']
    ];

    $rows = [
        ['objective' => 'First', 'weightage' => 30.0],
        ['objective' => 'Second', 'weightage' => 40.0]
    ];

    $component = new EditableTable();
    $component->mount('Test Section', $columns, $rows, 'kpi');

    expect($component->totalWeightage)->toBe(70.0);

    // Simulate updating weightage value
    $component->rows[1]['weightage'] = 30.0;
    $component->calculateTotalWeightage();

    expect($component->totalWeightage)->toBe(60.0);
});

test('it returns correct method names for different section types', function () {
    $testCases = [
        ['kpi', 'addKpiRow', 'removeKpiRow'],
        ['competency', 'addCompetencyRow', 'removeCompetencyRow'],
        ['training', 'addTrainingRow', 'removeTrainingRow'],
        ['managerial', 'addManagerialRow', 'removeManagerialRow'],
        ['unknown', 'addKpiRow', 'removeKpiRow'] // Default fallback
    ];

    foreach ($testCases as [$sectionType, $expectedAddMethod, $expectedRemoveMethod]) {
        $component = new EditableTable();
        $component->mount('Test Section', [], [], $sectionType);

        expect($component->getAddRowMethod())->toBe($expectedAddMethod);
        expect($component->getRemoveRowMethod())->toBe($expectedRemoveMethod);
    }
});