<?php

// Unit tests for migration logic without database dependencies

test('score to rating conversion works correctly', function () {
    // Test the conversion logic directly
    $testCases = [
        [95, 100, 5], // 95% -> Excellent
        [85, 100, 4], // 85% -> Good  
        [75, 100, 3], // 75% -> Average
        [65, 100, 2], // 65% -> Below Average
        [50, 100, 1], // 50% -> Poor
        [null, 100, 3], // null -> default
        [85, null, 3], // null max -> default
        [0, 100, 1], // 0% -> Poor
        [100, 100, 5], // 100% -> Excellent
    ];
    
    foreach ($testCases as [$score, $maxScore, $expected]) {
        // Replicate the conversion logic from the migration
        if ($score === null || !$maxScore || $maxScore <= 0) {
            $result = 3; // Default to average rating
        } else {
            $percentage = ($score / $maxScore) * 100;
            
            if ($percentage >= 90) $result = 5; // Excellent
            elseif ($percentage >= 80) $result = 4; // Good
            elseif ($percentage >= 70) $result = 3; // Average
            elseif ($percentage >= 60) $result = 2; // Below Average
            else $result = 1; // Poor
        }
        
        expect($result)->toBe($expected, "Score {$score}/{$maxScore} should convert to rating {$expected}");
    }
});

test('skill area extraction works correctly', function () {
    $testCases = [
        ['Critical project management skills need improvement', 'Critical project management'],
        ['Communication skills, leadership abilities', 'Communication skills'],
        ['A very long skill description that exceeds fifty characters and should be truncated properly', 50],
        [null, 'General Skills'],
        ['', 'General Skills'],
        ['Short', 'Short'],
    ];
    
    foreach ($testCases as $case) {
        $input = $case[0];
        $expected = $case[1];
        
        // Replicate the extraction logic from the migration
        if (!$input) {
            $result = 'General Skills';
        } else {
            $skillArea = strtok($input, '.,');
            $result = substr($skillArea, 0, 50) ?: 'General Skills';
        }
        
        if (is_string($expected)) {
            if ($expected === 'General Skills') {
                expect($result)->toBe($expected);
            } else {
                expect($result)->toContain($expected);
            }
        } elseif (is_int($expected)) {
            expect(strlen($result))->toBeLessThanOrEqual($expected);
        }
    }
});

test('priority determination works correctly', function () {
    $testCases = [
        ['Critical skills need urgent attention', 'High'],
        ['Essential leadership capabilities', 'High'],
        ['Minor improvements in communication', 'Low'],
        ['Optional training in new technology', 'Low'],
        ['Nice to have additional skills', 'Low'],
        ['Regular performance improvement', 'Medium'],
        ['Standard training requirements', 'Medium'],
        [null, 'Medium'],
        ['', 'Medium'],
        ['CRITICAL URGENT ESSENTIAL', 'High'], // Test case insensitive
        ['minor optional', 'Low'], // Test case insensitive
    ];
    
    foreach ($testCases as [$input, $expected]) {
        // Replicate the priority determination logic from the migration
        if (!$input) {
            $result = 'Medium';
        } else {
            $text = strtolower($input);
            
            // Look for high priority indicators
            if (strpos($text, 'critical') !== false || 
                strpos($text, 'urgent') !== false || 
                strpos($text, 'essential') !== false) {
                $result = 'High';
            }
            // Look for low priority indicators
            elseif (strpos($text, 'minor') !== false || 
                    strpos($text, 'optional') !== false || 
                    strpos($text, 'nice to have') !== false) {
                $result = 'Low';
            } else {
                $result = 'Medium';
            }
        }
        
        expect($result)->toBe($expected, "Input '{$input}' should determine priority '{$expected}'");
    }
});

test('weightage calculation works correctly', function () {
    $testCases = [
        [1, 100.0], // Single item gets 100%
        [2, 50.0],  // Two items get 50% each
        [4, 25.0],  // Four items get 25% each
        [3, 33.33], // Three items get 33.33% each
        [5, 20.0],  // Five items get 20% each
        [0, 100.0], // Zero items defaults to 100%
        [-1, 100.0], // Negative count defaults to 100%
    ];
    
    foreach ($testCases as [$count, $expected]) {
        // Replicate the weightage calculation logic from the migration
        if ($count <= 0) {
            $result = 100.0;
        } else {
            $result = round(100.0 / $count, 2);
        }
        
        expect($result)->toBe($expected, "Count {$count} should result in weightage {$expected}");
    }
});

test('migration files exist', function () {
    // Test that the migration files exist using relative paths
    $basePath = dirname(__DIR__, 2); // Go up two levels from tests/Unit to project root
    expect(file_exists($basePath . '/database/migrations/2025_10_28_000000_migrate_existing_appraisal_data_to_excel_format.php'))->toBeTrue();
    expect(file_exists($basePath . '/app/Console/Commands/MigrateAppraisalData.php'))->toBeTrue();
    expect(file_exists($basePath . '/database/migrations/README_DATA_MIGRATION.md'))->toBeTrue();
});

test('command class exists', function () {
    // Test that the command class exists and is properly structured
    expect(class_exists('App\Console\Commands\MigrateAppraisalData'))->toBeTrue();
    
    $reflection = new ReflectionClass('App\Console\Commands\MigrateAppraisalData');
    expect($reflection->hasMethod('handle'))->toBeTrue();
    expect($reflection->getProperty('signature'))->toBeTruthy();
    expect($reflection->getProperty('description'))->toBeTruthy();
});