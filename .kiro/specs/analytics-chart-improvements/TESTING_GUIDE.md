# Employee Data Isolation Testing Guide

This guide explains how to perform manual testing for employee data isolation in the Employee Performance Analytics feature.

## Overview

Task 8 requires manual testing to verify that:
1. Each employee's data is displayed correctly and uniquely
2. Switching between employees updates all charts and metrics
3. No data caching or leakage occurs between employee selections
4. Employees with different amounts of data (1, 2, 4 quarters) display correctly
5. Trend indicators update correctly for each employee

## Testing Tools

We've created several tools to assist with manual testing:

### 1. Manual Test Script
**File**: `EMPLOYEE_DATA_ISOLATION_TEST.md`

A comprehensive step-by-step manual test script with 10 test cases covering all aspects of employee data isolation.

### 2. Helper Class
**File**: `tests/Manual/EmployeeDataIsolationHelper.php`

PHP helper class with utility methods for:
- Getting test employees grouped by data availability
- Verifying employee data
- Comparing data between employees
- Checking for data leakage
- Validating trend calculations

### 3. Artisan Command
**File**: `app/Console/Commands/TestEmployeeDataIsolation.php`

Command-line tool for quick data verification during testing.

## Quick Start

### Step 1: Generate Test Report

Run this command to see available test employees:

```bash
php artisan test:employee-isolation report
```

This will display:
- All employees grouped by quarters of data
- Recommended test set (employees with 4, 2, and 1 quarters)
- Employee IDs and names to use for testing

**Example Output**:
```
# Employee Data Isolation Test Report

Generated: 2024-11-07 10:30:00

## Available Test Employees

### Employees with 4 quarter(s) of data:

- **John Doe** (ID: 5)
  - Department: Engineering
  - Quarters: Q1 2024, Q2 2024, Q3 2024, Q4 2024
  - Has OKR Data: Yes

### Employees with 2 quarter(s) of data:

- **Jane Smith** (ID: 8)
  - Department: Marketing
  - Quarters: Q3 2024, Q4 2024
  - Has OKR Data: Yes

## Recommended Test Set

**Employee A (4+ quarters):** John Doe (ID: 5)
**Employee B (2 quarters):** Jane Smith (ID: 8)
**Employee C (1 quarter):** Bob Johnson (ID: 12)
```

### Step 2: Verify Individual Employee Data

Before starting manual tests, verify each employee's data:

```bash
# Verify Employee A
php artisan test:employee-isolation verify --employee1=5

# Verify Employee B
php artisan test:employee-isolation verify --employee1=8

# Verify Employee C
php artisan test:employee-isolation verify --employee1=12
```

**Example Output**:
```
Verifying data for employee ID: 5

+---------------------+----------------------------------+
| Field               | Value                            |
+---------------------+----------------------------------+
| Employee ID         | 5                                |
| Name                | John Doe                         |
| Email               | john.doe@example.com             |
| Department          | Engineering                      |
| Total Appraisals    | 4                                |
| Total Goals         | 4                                |
| Quarters            | Q1 2024, Q2 2024, Q3 2024, Q4 2024|
| First Quarter Score | 3.5                              |
| Last Quarter Score  | 4.2                              |
| Score Change        | 0.7                              |
+---------------------+----------------------------------+

Performance Summary:
+-----------+------------------+-------------+--------------------+
| Quarter   | Appraisal Score  | KPI Average | Competency Average |
+-----------+------------------+-------------+--------------------+
| Q1 2024   | 3.5              | 3.4         | 3.6                |
| Q2 2024   | 3.8              | 3.7         | 3.9                |
| Q3 2024   | 4.0              | 3.9         | 4.1                |
| Q4 2024   | 4.2              | 4.1         | 4.3                |
+-----------+------------------+-------------+--------------------+
```

### Step 3: Compare Employees

Verify that two employees have different data:

```bash
php artisan test:employee-isolation compare --employee1=5 --employee2=8
```

**Example Output**:
```
Comparing employees 5 and 8...

Employee 1: John Doe
  - ID: 5
  - Quarters: Q1 2024, Q2 2024, Q3 2024, Q4 2024
  - First Score: 3.5
  - Last Score: 4.2

Employee 2: Jane Smith
  - ID: 8
  - Quarters: Q3 2024, Q4 2024
  - First Score: 3.2
  - Last Score: 3.8

Comparison Results:
+-------------------+--------+
| Check             | Result |
+-------------------+--------+
| Names Different   | ✓ Yes  |
| Scores Different  | ✓ Yes  |
| Quarters Different| ✓ Yes  |
+-------------------+--------+

✓ Data isolation verified - employees have unique data
```

### Step 4: Validate Trend Calculations

Check expected trend indicators for an employee:

```bash
php artisan test:employee-isolation trend --employee1=5
```

**Example Output**:
```
Validating trend calculation for employee ID: 5

Employee: John Doe

+-------------------+------------------------------------------+
| Metric            | Value                                    |
+-------------------+------------------------------------------+
| Quarters Analyzed | 4                                        |
| First Quarter     | Q1 2024                                  |
| Last Quarter      | Q4 2024                                  |
| First Score       | 3.5                                      |
| Last Score        | 4.2                                      |
| Change            | 0.7                                      |
| Percent Change    | 20.0%                                    |
| Direction         | Improving                                |
| Formatted Change  | +0.7 points                              |
+-------------------+------------------------------------------+

Context: From 3.5 to 4.2 over 4 quarters

Expected UI Display:
  Icon: ↗
  Color: green
  Direction: Improving
  Change: +0.7 points
  Context: From 3.5 to 4.2 over 4 quarters
```

### Step 5: Perform Manual Testing

Now follow the test script in `EMPLOYEE_DATA_ISOLATION_TEST.md`:

1. Open the test script
2. Use the employee IDs from Step 1
3. Follow each test case step-by-step
4. Use the artisan commands to verify expected values
5. Take screenshots as indicated
6. Record results in the test script

## Manual Test Cases Summary

The test script includes 10 comprehensive test cases:

1. **Basic Employee Selection** - Verify initial data display
2. **Switch to Different Employee** - Verify data updates correctly
3. **Verify No Data Caching** - Ensure fresh data loads
4. **Employee with 2 Quarters** - Test with limited data
5. **Employee with 1 Quarter** - Test with minimal data
6. **Rapid Employee Switching** - Verify data integrity during rapid changes
7. **Chart Type Toggle** - Verify data persists across chart types
8. **Browser Console Validation** - Check JavaScript-level data isolation
9. **Page Refresh** - Verify clean state after refresh
10. **Trend Indicator Accuracy** - Verify calculations per employee

## Using the Helper Class in Tinker

You can also use the helper class directly in Laravel Tinker:

```bash
php artisan tinker
```

```php
use Tests\Manual\EmployeeDataIsolationHelper;

// Get all test employees
$employees = EmployeeDataIsolationHelper::getTestEmployees();
print_r($employees['recommended_test_set']);

// Verify specific employee
$data = EmployeeDataIsolationHelper::verifyEmployeeData(5);
print_r($data);

// Compare two employees
$comparison = EmployeeDataIsolationHelper::compareEmployees(5, 8);
print_r($comparison);

// Check for data leakage (simulate)
$performanceData = [
    ['employee_id' => 5, 'employee_name' => 'John Doe', 'quarter' => 'Q1 2024'],
    ['employee_id' => 5, 'employee_name' => 'John Doe', 'quarter' => 'Q2 2024'],
];
$leakage = EmployeeDataIsolationHelper::checkDataLeakage(5, $performanceData);
print_r($leakage);

// Validate trend
$trend = EmployeeDataIsolationHelper::validateTrendCalculation(5);
print_r($trend);

// Generate full report
EmployeeDataIsolationHelper::printTestReport();
```

## Browser Testing Tips

### Opening Developer Console
- **Chrome/Edge**: Press F12 or Ctrl+Shift+I (Cmd+Option+I on Mac)
- **Firefox**: Press F12 or Ctrl+Shift+I (Cmd+Option+I on Mac)
- **Safari**: Enable Developer menu first, then Cmd+Option+I

### Checking Livewire Component Data

In the browser console, run:

```javascript
// Get the EmployeeAnalytics component
const component = Livewire.all()[0];

// Check current employee ID
console.log('Employee ID:', component.get('employeeId'));

// Check performance data
console.log('Performance Data:', component.get('performanceData'));

// Check selected employee
console.log('Selected Employee:', component.get('selectedEmployee'));

// Check trend indicators
console.log('Trend Indicators:', component.get('trendIndicators'));
```

### Monitoring Network Requests

1. Open Developer Tools (F12)
2. Go to Network tab
3. Clear the network log
4. Select an employee
5. Look for requests to load employee data
6. Verify the request includes the correct employee ID

## Expected Results

### Data Isolation Checklist

For each employee selection, verify:

- [ ] Employee name in header matches selected employee
- [ ] Chart title includes correct employee name
- [ ] Summary statistics are unique to the employee
- [ ] Trend indicators reflect the employee's data
- [ ] No data from other employees is visible
- [ ] Browser console shows correct employee_id
- [ ] performanceData array contains only selected employee's data

### Common Issues to Watch For

1. **Data Caching**: Old employee data persists after switching
2. **Mixed Data**: Charts show data from multiple employees
3. **Incorrect Trends**: Trend indicators don't match employee's actual data
4. **Missing Context**: employee_id or employee_name missing from data
5. **Chart Flickering**: Charts re-render unnecessarily

## Reporting Results

After completing all test cases:

1. Fill out the test results summary in `EMPLOYEE_DATA_ISOLATION_TEST.md`
2. Attach all screenshots
3. Document any issues found
4. Provide recommendations

## Troubleshooting

### Issue: No employees with 4 quarters

If you don't have employees with enough data, you can create test data:

```bash
php artisan db:seed --class=EmployeePerformanceAnalyticsSeeder
```

### Issue: Helper class not found

Make sure the file exists and run:

```bash
composer dump-autoload
```

### Issue: Command not found

Register the command in `app/Console/Kernel.php` or run:

```bash
php artisan list test:
```

## Additional Resources

- **Requirements Document**: `.kiro/specs/analytics-chart-improvements/requirements.md`
- **Design Document**: `.kiro/specs/analytics-chart-improvements/design.md`
- **Implementation Files**:
  - `app/Livewire/EmployeeAnalytics.php`
  - `app/Services/PerformanceDataService.php`
  - `app/Services/ChartDataProvider.php`

## Questions or Issues?

If you encounter any issues during testing or need clarification:

1. Check the implementation files for validation logic
2. Review the requirements document for expected behavior
3. Use the helper tools to verify data integrity
4. Document any unexpected behavior in the test results

---

**Remember**: This is manual testing, so take your time and be thorough. The goal is to ensure that employee data is properly isolated and that users see accurate, employee-specific information at all times.
