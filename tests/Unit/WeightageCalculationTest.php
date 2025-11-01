<?php

test('it calculates weighted scores correctly', function () {
    $testCases = [
        // [rating, weightage, expected_weighted_score]
        [5, 25.0, 1.25],
        [4, 30.0, 1.20],
        [3, 20.0, 0.60],
        [2, 15.0, 0.30],
        [1, 10.0, 0.10],
        [5, 100.0, 5.00], // Single item with full weight
        [3, 0.0, 0.00],   // Zero weight
        [0, 25.0, 0.00],  // Zero rating
    ];

    foreach ($testCases as [$rating, $weightage, $expected]) {
        $result = calculateWeightedScore($rating, $weightage);
        expect($result)->toBe($expected, "Rating {$rating} with weightage {$weightage}% should give weighted score {$expected}");
    }
});

test('it validates weightage totals correctly', function () {
    $testCases = [
        // [weightages_array, expected_total, is_valid]
        [[25.0, 25.0, 25.0, 25.0], 100.0, true],
        [[30.0, 30.0, 40.0], 100.0, true],
        [[33.33, 33.33, 33.34], 100.0, true],
        [[25.0, 25.0, 25.0], 75.0, false],
        [[30.0, 30.0, 50.0], 110.0, false],
        [[100.0], 100.0, true],
        [[], 0, false],
    ];

    foreach ($testCases as [$weightages, $expectedTotal, $isValid]) {
        $total = calculateWeightageTotal($weightages);
        expect($total)->toBe($expectedTotal, "Weightages " . json_encode($weightages) . " should total {$expectedTotal}");
        expect(isValidWeightageTotal($total))->toBe($isValid, "Total {$total}% should be " . ($isValid ? 'valid' : 'invalid'));
    }
});

test('it calculates section scores correctly', function () {
    $items = [
        ['rating' => 5, 'weightage' => 30.0],
        ['rating' => 4, 'weightage' => 40.0],
        ['rating' => 3, 'weightage' => 30.0],
    ];

    $sectionScore = calculateSectionScore($items);
    
    // Expected: (5*30 + 4*40 + 3*30) / 100 = (150 + 160 + 90) / 100 = 4.0
    expect($sectionScore)->toBe(4.0);
});

test('it handles incomplete weightage in section scores', function () {
    $items = [
        ['rating' => 5, 'weightage' => 30.0],
        ['rating' => 4, 'weightage' => 20.0],
        // Total weightage is only 50%, not 100%
    ];

    $sectionScore = calculateSectionScore($items);
    
    // Expected: (5*30 + 4*20) / 50 = (150 + 80) / 50 = 4.6
    expect($sectionScore)->toBe(4.6);
});

test('it handles zero weightage total gracefully', function () {
    $items = [
        ['rating' => 5, 'weightage' => 0.0],
        ['rating' => 4, 'weightage' => 0.0],
    ];

    $sectionScore = calculateSectionScore($items);
    
    // Should return 0 when total weightage is 0
    expect($sectionScore)->toBe(0.0);
});

test('it validates rating ranges', function () {
    $validRatings = [1, 2, 3, 4, 5];
    $invalidRatings = [0, 6, -1, 10, null, ''];

    foreach ($validRatings as $rating) {
        expect(isValidRating($rating))->toBeTrue("Rating {$rating} should be valid");
    }

    foreach ($invalidRatings as $rating) {
        expect(isValidRating($rating))->toBeFalse("Rating " . json_encode($rating) . " should be invalid");
    }
});

test('it validates weightage ranges', function () {
    $validWeightages = [0.0, 25.5, 50.0, 75.25, 100.0];
    $invalidWeightages = [-0.1, 100.1, -10, 150, null, ''];

    foreach ($validWeightages as $weightage) {
        expect(isValidWeightage($weightage))->toBeTrue("Weightage {$weightage} should be valid");
    }

    foreach ($invalidWeightages as $weightage) {
        expect(isValidWeightage($weightage))->toBeFalse("Weightage " . json_encode($weightage) . " should be invalid");
    }
});

test('it distributes equal weightage correctly', function () {
    $testCases = [
        [1, 100.0],
        [2, 50.0],
        [3, 33.33],
        [4, 25.0],
        [5, 20.0],
        [10, 10.0],
    ];

    foreach ($testCases as [$count, $expected]) {
        $result = distributeEqualWeightage($count);
        expect($result)->toBe($expected, "Distributing 100% among {$count} items should give {$expected}% each");
    }
});

// Helper functions that implement the calculation logic

function calculateWeightedScore($rating, $weightage)
{
    if (!$rating || !$weightage) {
        return 0.0;
    }
    return ($rating * $weightage) / 100;
}

function calculateWeightageTotal(array $weightages)
{
    return array_sum($weightages);
}

function isValidWeightageTotal($total)
{
    return $total == 100.0;
}

function calculateSectionScore(array $items)
{
    $totalWeightedScore = 0;
    $totalWeightage = 0;

    foreach ($items as $item) {
        if (isset($item['rating']) && isset($item['weightage'])) {
            $totalWeightedScore += $item['rating'] * $item['weightage'];
            $totalWeightage += $item['weightage'];
        }
    }

    if ($totalWeightage == 0) {
        return 0.0;
    }

    return $totalWeightedScore / $totalWeightage;
}

function isValidRating($rating)
{
    return is_numeric($rating) && $rating >= 1 && $rating <= 5;
}

function isValidWeightage($weightage)
{
    return is_numeric($weightage) && $weightage >= 0 && $weightage <= 100;
}

function distributeEqualWeightage($count)
{
    if ($count <= 0) {
        return 100.0;
    }
    return round(100.0 / $count, 2);
}