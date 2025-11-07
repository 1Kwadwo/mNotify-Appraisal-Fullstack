<?php

namespace Tests\Manual;

use App\Models\User;
use App\Models\Appraisal;
use App\Models\EmployeeGoal;
use Illuminate\Support\Facades\DB;

/**
 * Helper class for Employee Data Isolation Manual Testing
 * 
 * This class provides utility methods to assist with manual testing
 * of employee data isolation in the analytics feature.
 */
class EmployeeDataIsolationHelper
{
    /**
     * Get test employees grouped by data availability
     * 
     * @return array
     */
    public static function getTestEmployees(): array
    {
        $employees = User::where('role', '!=', 'hr')
            ->with(['appraisals' => function($q) {
                $q->whereNotNull('submitted_at')->orderBy('period');
            }])
            ->get()
            ->map(function($user) {
                $quarters = $user->appraisals->pluck('period')->unique()->values()->toArray();
                
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'department' => $user->department,
                    'role' => $user->role,
                    'appraisal_count' => count($quarters),
                    'quarters' => $quarters,
                    'has_okr_data' => EmployeeGoal::where('user_id', $user->id)
                        ->whereNotNull('submitted_at')
                        ->exists(),
                ];
            })
            ->sortByDesc('appraisal_count')
            ->values()
            ->toArray();

        return [
            'all_employees' => $employees,
            'by_data_count' => collect($employees)->groupBy('appraisal_count')->toArray(),
            'recommended_test_set' => self::getRecommendedTestSet($employees),
        ];
    }

    /**
     * Get recommended set of employees for testing
     * 
     * @param array $employees
     * @return array
     */
    private static function getRecommendedTestSet(array $employees): array
    {
        $employeeCollection = collect($employees);
        
        return [
            'employee_with_4_quarters' => $employeeCollection->firstWhere('appraisal_count', '>=', 4),
            'employee_with_2_quarters' => $employeeCollection->firstWhere('appraisal_count', 2),
            'employee_with_1_quarter' => $employeeCollection->firstWhere('appraisal_count', 1),
        ];
    }

    /**
     * Verify employee data isolation
     * 
     * @param int $employeeId
     * @return array
     */
    public static function verifyEmployeeData(int $employeeId): array
    {
        $employee = User::find($employeeId);
        
        if (!$employee) {
            return ['error' => 'Employee not found'];
        }

        $appraisals = Appraisal::where('user_id', $employeeId)
            ->whereNotNull('submitted_at')
            ->orderBy('period')
            ->get();

        $goals = EmployeeGoal::where('user_id', $employeeId)
            ->whereNotNull('submitted_at')
            ->with('goalTemplate')
            ->get();

        $performanceData = [];
        foreach ($appraisals as $appraisal) {
            $performanceData[] = [
                'quarter' => $appraisal->period,
                'appraisal_score' => $appraisal->total_score,
                'kpi_average' => $appraisal->kpis->avg('final_rating'),
                'competency_average' => $appraisal->competencies->avg('final_rating'),
            ];
        }

        return [
            'employee_id' => $employeeId,
            'employee_name' => $employee->name,
            'employee_email' => $employee->email,
            'department' => $employee->department,
            'total_appraisals' => $appraisals->count(),
            'total_goals' => $goals->count(),
            'quarters_with_data' => $appraisals->pluck('period')->unique()->values()->toArray(),
            'performance_summary' => $performanceData,
            'first_quarter_score' => $performanceData[0]['appraisal_score'] ?? null,
            'last_quarter_score' => end($performanceData)['appraisal_score'] ?? null,
            'score_change' => (isset($performanceData[0]) && count($performanceData) > 0)
                ? end($performanceData)['appraisal_score'] - $performanceData[0]['appraisal_score']
                : null,
        ];
    }

    /**
     * Compare data between two employees
     * 
     * @param int $employeeId1
     * @param int $employeeId2
     * @return array
     */
    public static function compareEmployees(int $employeeId1, int $employeeId2): array
    {
        $employee1Data = self::verifyEmployeeData($employeeId1);
        $employee2Data = self::verifyEmployeeData($employeeId2);

        return [
            'employee_1' => $employee1Data,
            'employee_2' => $employee2Data,
            'data_is_different' => [
                'names_different' => $employee1Data['employee_name'] !== $employee2Data['employee_name'],
                'scores_different' => $employee1Data['first_quarter_score'] !== $employee2Data['first_quarter_score'],
                'quarters_different' => $employee1Data['quarters_with_data'] !== $employee2Data['quarters_with_data'],
            ],
            'isolation_verified' => 
                $employee1Data['employee_name'] !== $employee2Data['employee_name'] &&
                $employee1Data['quarters_with_data'] !== $employee2Data['quarters_with_data'],
        ];
    }

    /**
     * Check for data leakage in performance data
     * 
     * @param int $expectedEmployeeId
     * @param array $performanceData
     * @return array
     */
    public static function checkDataLeakage(int $expectedEmployeeId, array $performanceData): array
    {
        $issues = [];
        
        foreach ($performanceData as $index => $data) {
            // Check if employee_id matches
            if (!isset($data['employee_id'])) {
                $issues[] = [
                    'index' => $index,
                    'issue' => 'Missing employee_id field',
                    'data' => $data,
                ];
            } elseif ($data['employee_id'] != $expectedEmployeeId) {
                $issues[] = [
                    'index' => $index,
                    'issue' => 'Employee ID mismatch',
                    'expected' => $expectedEmployeeId,
                    'actual' => $data['employee_id'],
                    'quarter' => $data['quarter'] ?? 'unknown',
                ];
            }

            // Check if employee_name is present
            if (!isset($data['employee_name'])) {
                $issues[] = [
                    'index' => $index,
                    'issue' => 'Missing employee_name field',
                    'data' => $data,
                ];
            }
        }

        return [
            'expected_employee_id' => $expectedEmployeeId,
            'data_points_checked' => count($performanceData),
            'issues_found' => count($issues),
            'has_leakage' => count($issues) > 0,
            'issues' => $issues,
        ];
    }

    /**
     * Generate test report
     * 
     * @return string
     */
    public static function generateTestReport(): string
    {
        $testData = self::getTestEmployees();
        
        $report = "# Employee Data Isolation Test Report\n\n";
        $report .= "Generated: " . now()->format('Y-m-d H:i:s') . "\n\n";
        
        $report .= "## Available Test Employees\n\n";
        
        foreach ($testData['by_data_count'] as $count => $employees) {
            $report .= "### Employees with {$count} quarter(s) of data:\n\n";
            foreach ($employees as $emp) {
                $report .= "- **{$emp['name']}** (ID: {$emp['id']})\n";
                $report .= "  - Department: {$emp['department']}\n";
                $report .= "  - Quarters: " . implode(', ', $emp['quarters']) . "\n";
                $report .= "  - Has OKR Data: " . ($emp['has_okr_data'] ? 'Yes' : 'No') . "\n\n";
            }
        }
        
        $report .= "## Recommended Test Set\n\n";
        $recommended = $testData['recommended_test_set'];
        
        if ($recommended['employee_with_4_quarters']) {
            $emp = $recommended['employee_with_4_quarters'];
            $report .= "**Employee A (4+ quarters):** {$emp['name']} (ID: {$emp['id']})\n";
        } else {
            $report .= "**Employee A (4+ quarters):** Not available\n";
        }
        
        if ($recommended['employee_with_2_quarters']) {
            $emp = $recommended['employee_with_2_quarters'];
            $report .= "**Employee B (2 quarters):** {$emp['name']} (ID: {$emp['id']})\n";
        } else {
            $report .= "**Employee B (2 quarters):** Not available\n";
        }
        
        if ($recommended['employee_with_1_quarter']) {
            $emp = $recommended['employee_with_1_quarter'];
            $report .= "**Employee C (1 quarter):** {$emp['name']} (ID: {$emp['id']})\n";
        } else {
            $report .= "**Employee C (1 quarter):** Not available\n";
        }
        
        $report .= "\n## Test Instructions\n\n";
        $report .= "1. Use the employees listed above for manual testing\n";
        $report .= "2. Follow the test cases in EMPLOYEE_DATA_ISOLATION_TEST.md\n";
        $report .= "3. Use the helper methods in this class to verify data\n\n";
        
        return $report;
    }

    /**
     * Print test report to console
     */
    public static function printTestReport(): void
    {
        echo self::generateTestReport();
    }

    /**
     * Validate trend calculation for an employee
     * 
     * @param int $employeeId
     * @return array
     */
    public static function validateTrendCalculation(int $employeeId): array
    {
        $data = self::verifyEmployeeData($employeeId);
        
        if (empty($data['performance_summary']) || count($data['performance_summary']) < 2) {
            return [
                'employee_id' => $employeeId,
                'employee_name' => $data['employee_name'] ?? 'Unknown',
                'can_calculate_trend' => false,
                'reason' => 'Insufficient data (need at least 2 quarters)',
                'quarters_available' => count($data['performance_summary'] ?? []),
            ];
        }

        $firstScore = $data['first_quarter_score'];
        $lastScore = $data['last_quarter_score'];
        $change = $lastScore - $firstScore;
        $percentChange = $firstScore != 0 ? ($change / $firstScore) * 100 : 0;

        $direction = 'stable';
        if ($change > 0.1) {
            $direction = 'improving';
        } elseif ($change < -0.1) {
            $direction = 'declining';
        }

        return [
            'employee_id' => $employeeId,
            'employee_name' => $data['employee_name'],
            'can_calculate_trend' => true,
            'quarters_analyzed' => count($data['performance_summary']),
            'first_quarter' => $data['performance_summary'][0]['quarter'],
            'last_quarter' => end($data['performance_summary'])['quarter'],
            'first_score' => $firstScore,
            'last_score' => $lastScore,
            'change' => round($change, 2),
            'percent_change' => round($percentChange, 1),
            'direction' => $direction,
            'formatted_change' => ($change > 0 ? '+' : '') . round($change, 1) . ' points',
            'context_text' => "From " . round($firstScore, 1) . " to " . round($lastScore, 1) . 
                             " over " . count($data['performance_summary']) . " quarters",
        ];
    }
}
