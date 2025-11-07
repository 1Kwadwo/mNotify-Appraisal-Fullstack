<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Tests\Manual\EmployeeDataIsolationHelper;

class TestEmployeeDataIsolation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:employee-isolation 
                            {action=report : Action to perform (report|verify|compare|trend)}
                            {--employee1= : First employee ID}
                            {--employee2= : Second employee ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Helper command for testing employee data isolation in analytics';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'report':
                $this->generateReport();
                break;
            
            case 'verify':
                $this->verifyEmployee();
                break;
            
            case 'compare':
                $this->compareEmployees();
                break;
            
            case 'trend':
                $this->validateTrend();
                break;
            
            default:
                $this->error("Unknown action: {$action}");
                $this->info("Available actions: report, verify, compare, trend");
                return 1;
        }

        return 0;
    }

    /**
     * Generate test report
     */
    private function generateReport()
    {
        $this->info('Generating Employee Data Isolation Test Report...');
        $this->newLine();

        $report = EmployeeDataIsolationHelper::generateTestReport();
        $this->line($report);

        $this->newLine();
        $this->info('Report generated successfully!');
        $this->info('Use the employee IDs above for manual testing.');
    }

    /**
     * Verify single employee data
     */
    private function verifyEmployee()
    {
        $employeeId = $this->option('employee1');

        if (!$employeeId) {
            $employeeId = $this->ask('Enter employee ID to verify');
        }

        if (!$employeeId) {
            $this->error('Employee ID is required');
            return;
        }

        $this->info("Verifying data for employee ID: {$employeeId}");
        $this->newLine();

        $data = EmployeeDataIsolationHelper::verifyEmployeeData((int)$employeeId);

        if (isset($data['error'])) {
            $this->error($data['error']);
            return;
        }

        $this->table(
            ['Field', 'Value'],
            [
                ['Employee ID', $data['employee_id']],
                ['Name', $data['employee_name']],
                ['Email', $data['employee_email']],
                ['Department', $data['department']],
                ['Total Appraisals', $data['total_appraisals']],
                ['Total Goals', $data['total_goals']],
                ['Quarters', implode(', ', $data['quarters_with_data'])],
                ['First Quarter Score', $data['first_quarter_score'] ?? 'N/A'],
                ['Last Quarter Score', $data['last_quarter_score'] ?? 'N/A'],
                ['Score Change', $data['score_change'] ?? 'N/A'],
            ]
        );

        if (!empty($data['performance_summary'])) {
            $this->newLine();
            $this->info('Performance Summary:');
            $this->table(
                ['Quarter', 'Appraisal Score', 'KPI Average', 'Competency Average'],
                collect($data['performance_summary'])->map(function($item) {
                    return [
                        $item['quarter'],
                        round($item['appraisal_score'] ?? 0, 2),
                        round($item['kpi_average'] ?? 0, 2),
                        round($item['competency_average'] ?? 0, 2),
                    ];
                })->toArray()
            );
        }
    }

    /**
     * Compare two employees
     */
    private function compareEmployees()
    {
        $employee1 = $this->option('employee1');
        $employee2 = $this->option('employee2');

        if (!$employee1) {
            $employee1 = $this->ask('Enter first employee ID');
        }

        if (!$employee2) {
            $employee2 = $this->ask('Enter second employee ID');
        }

        if (!$employee1 || !$employee2) {
            $this->error('Both employee IDs are required');
            return;
        }

        $this->info("Comparing employees {$employee1} and {$employee2}...");
        $this->newLine();

        $comparison = EmployeeDataIsolationHelper::compareEmployees((int)$employee1, (int)$employee2);

        // Display Employee 1
        $this->info("Employee 1: {$comparison['employee_1']['employee_name']}");
        $this->line("  - ID: {$comparison['employee_1']['employee_id']}");
        $this->line("  - Quarters: " . implode(', ', $comparison['employee_1']['quarters_with_data']));
        $this->line("  - First Score: {$comparison['employee_1']['first_quarter_score']}");
        $this->line("  - Last Score: {$comparison['employee_1']['last_quarter_score']}");
        $this->newLine();

        // Display Employee 2
        $this->info("Employee 2: {$comparison['employee_2']['employee_name']}");
        $this->line("  - ID: {$comparison['employee_2']['employee_id']}");
        $this->line("  - Quarters: " . implode(', ', $comparison['employee_2']['quarters_with_data']));
        $this->line("  - First Score: {$comparison['employee_2']['first_quarter_score']}");
        $this->line("  - Last Score: {$comparison['employee_2']['last_quarter_score']}");
        $this->newLine();

        // Display comparison results
        $this->info('Comparison Results:');
        $this->table(
            ['Check', 'Result'],
            [
                ['Names Different', $comparison['data_is_different']['names_different'] ? '✓ Yes' : '✗ No'],
                ['Scores Different', $comparison['data_is_different']['scores_different'] ? '✓ Yes' : '✗ No'],
                ['Quarters Different', $comparison['data_is_different']['quarters_different'] ? '✓ Yes' : '✗ No'],
            ]
        );

        $this->newLine();
        if ($comparison['isolation_verified']) {
            $this->info('✓ Data isolation verified - employees have unique data');
        } else {
            $this->warn('⚠ Data isolation may not be working correctly');
        }
    }

    /**
     * Validate trend calculation
     */
    private function validateTrend()
    {
        $employeeId = $this->option('employee1');

        if (!$employeeId) {
            $employeeId = $this->ask('Enter employee ID to validate trend');
        }

        if (!$employeeId) {
            $this->error('Employee ID is required');
            return;
        }

        $this->info("Validating trend calculation for employee ID: {$employeeId}");
        $this->newLine();

        $trend = EmployeeDataIsolationHelper::validateTrendCalculation((int)$employeeId);

        if (!$trend['can_calculate_trend']) {
            $this->warn($trend['reason']);
            $this->line("Quarters available: {$trend['quarters_available']}");
            return;
        }

        $this->info("Employee: {$trend['employee_name']}");
        $this->newLine();

        $this->table(
            ['Metric', 'Value'],
            [
                ['Quarters Analyzed', $trend['quarters_analyzed']],
                ['First Quarter', $trend['first_quarter']],
                ['Last Quarter', $trend['last_quarter']],
                ['First Score', $trend['first_score']],
                ['Last Score', $trend['last_score']],
                ['Change', $trend['change']],
                ['Percent Change', $trend['percent_change'] . '%'],
                ['Direction', ucfirst($trend['direction'])],
                ['Formatted Change', $trend['formatted_change']],
            ]
        );

        $this->newLine();
        $this->info('Context: ' . $trend['context_text']);

        // Display expected UI representation
        $this->newLine();
        $this->info('Expected UI Display:');
        
        $icon = $trend['direction'] === 'improving' ? '↗' : 
                ($trend['direction'] === 'declining' ? '↘' : '→');
        $color = $trend['direction'] === 'improving' ? 'green' : 
                 ($trend['direction'] === 'declining' ? 'red' : 'blue');
        
        $this->line("  Icon: {$icon}");
        $this->line("  Color: {$color}");
        $this->line("  Direction: " . ucfirst($trend['direction']));
        $this->line("  Change: {$trend['formatted_change']}");
        $this->line("  Context: {$trend['context_text']}");
    }
}
