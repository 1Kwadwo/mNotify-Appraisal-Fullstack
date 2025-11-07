# Employee Data Isolation Manual Test Script

## Test Overview
This document provides step-by-step instructions for manually testing employee data isolation in the Employee Performance Analytics feature. The goal is to verify that charts display unique data for each employee and that there is no data caching or leakage between employee selections.

## Test Requirements
- Requirements: 1.1, 1.2, 1.4, 1.5
- Access to HR role account
- At least 2 employees with performance data
- Employees with varying amounts of data (1 quarter, 2 quarters, 4 quarters)

## Pre-Test Setup

### 1. Verify Test Data Availability
Before starting the tests, ensure you have the following test data:

```bash
# Check available employees and their data
php artisan tinker
```

```php
// Get employees with different amounts of data
$employees = \App\Models\User::where('role', '!=', 'hr')
    ->with(['appraisals' => function($q) {
        $q->whereNotNull('submitted_at');
    }])
    ->get()
    ->map(function($user) {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'appraisal_count' => $user->appraisals->count(),
            'quarters' => $user->appraisals->pluck('period')->toArray()
        ];
    });

// Display employees grouped by data availability
$employees->groupBy('appraisal_count')->each(function($group, $count) {
    echo "\nEmployees with {$count} quarters of data:\n";
    $group->each(function($emp) {
        echo "  - {$emp['name']} (ID: {$emp['id']}): " . implode(', ', $emp['quarters']) . "\n";
    });
});
```

### 2. Identify Test Employees
Based on the output above, identify:
- **Employee A**: An employee with 4 quarters of data
- **Employee B**: An employee with 2 quarters of data  
- **Employee C**: An employee with 1 quarter of data

Record their IDs and names:
```
Employee A: ID = ____, Name = ____________, Quarters = ____
Employee B: ID = ____, Name = ____________, Quarters = ____
Employee C: ID = ____, Name = ____________, Quarters = ____
```

## Test Cases

### Test Case 1: Basic Employee Selection and Data Display

**Objective**: Verify that selecting an employee displays their specific data

**Steps**:
1. Log in as HR user
2. Navigate to Employee Analytics page (`/analytics/employee`)
3. Select Employee A from the dropdown
4. Wait for data to load (loading indicator should appear then disappear)

**Expected Results**:
- [ ] Employee A's name appears in the employee info header
- [ ] Employee A's department is displayed correctly
- [ ] Chart title includes Employee A's name: "Performance Trends Over Time - [Employee A Name]"
- [ ] Summary statistics show data for Employee A
- [ ] Performance trend indicators display (if 2+ quarters available)
- [ ] Charts render without errors
- [ ] No console errors in browser developer tools

**Verification**:
- Open browser console (F12)
- Check for any errors or warnings
- Verify the `employeeId` in the debug info matches Employee A's ID
- Take screenshot: `test1_employee_a_initial.png`

---

### Test Case 2: Switch to Different Employee

**Objective**: Verify that switching employees updates all charts and data

**Steps**:
1. From Test Case 1, with Employee A still selected
2. Note the current appraisal score and OKR achievement rate
3. Select Employee B from the dropdown
4. Wait for data to load

**Expected Results**:
- [ ] Employee B's name appears in the employee info header
- [ ] Employee B's department is displayed correctly
- [ ] Chart title updates to include Employee B's name
- [ ] Summary statistics change to show Employee B's data
- [ ] Appraisal score is different from Employee A's score
- [ ] OKR achievement rate is different from Employee A's rate
- [ ] Trend indicators update (if applicable)
- [ ] Charts re-render with new data
- [ ] No visual artifacts or flickering

**Verification**:
- Compare Employee B's scores with Employee A's scores (should be different)
- Check browser console for the `employeeId` - should now be Employee B's ID
- Verify no data from Employee A is visible
- Take screenshot: `test2_employee_b_switched.png`

**Data Comparison**:
```
Employee A Appraisal Score: ____
Employee B Appraisal Score: ____ (should be different)

Employee A OKR Achievement: ____%
Employee B OKR Achievement: ____% (should be different)
```

---

### Test Case 3: Verify No Data Caching

**Objective**: Ensure no data from previous employee selection persists

**Steps**:
1. From Test Case 2, with Employee B selected
2. Open browser developer tools (F12)
3. Go to Network tab and clear it
4. Select Employee A again from the dropdown
5. Monitor network requests

**Expected Results**:
- [ ] New API/data requests are made for Employee A
- [ ] Employee A's data loads fresh (not from cache)
- [ ] All metrics return to Employee A's original values
- [ ] Chart data matches the values from Test Case 1
- [ ] No Employee B data is visible anywhere
- [ ] Trend indicators match Employee A's trends

**Verification**:
- Check Network tab for requests to load employee data
- Verify request parameters include Employee A's ID
- Compare current display with screenshot from Test Case 1 (should match)
- Take screenshot: `test3_employee_a_no_cache.png`

---

### Test Case 4: Employee with Different Data Volume (2 Quarters)

**Objective**: Test with employee having 2 quarters of data

**Steps**:
1. Select Employee B (2 quarters of data)
2. Wait for data to load
3. Examine all displayed elements

**Expected Results**:
- [ ] Employee B's name and info displayed correctly
- [ ] Exactly 2 data points appear on charts
- [ ] Trend indicators are calculated and displayed (2 quarters is minimum)
- [ ] Trend direction is shown (improving/declining/stable)
- [ ] Trend context text shows "over 2 quarters"
- [ ] No data points from other employees
- [ ] Charts are properly scaled for 2 data points

**Verification**:
- Count the number of data points on the chart (should be 2)
- Verify trend indicators show "over 2 quarters"
- Check that employee_id in debug info matches Employee B
- Take screenshot: `test4_employee_b_2quarters.png`

---

### Test Case 5: Employee with Minimal Data (1 Quarter)

**Objective**: Test with employee having only 1 quarter of data

**Steps**:
1. Select Employee C (1 quarter of data)
2. Wait for data to load
3. Examine trend indicators section

**Expected Results**:
- [ ] Employee C's name and info displayed correctly
- [ ] Exactly 1 data point appears on charts
- [ ] Trend indicators section shows "Insufficient Data for Trend Analysis" message
- [ ] Message explains that 2+ quarters are needed
- [ ] Summary statistics still display correctly
- [ ] No trend direction indicators (arrows, colors)
- [ ] No data from other employees

**Verification**:
- Verify only 1 data point on chart
- Confirm "Insufficient Data" message is displayed
- Check employee_id matches Employee C
- Take screenshot: `test5_employee_c_1quarter.png`

---

### Test Case 6: Rapid Employee Switching

**Objective**: Verify data integrity during rapid employee changes

**Steps**:
1. Quickly switch between employees in this order:
   - Employee A → Employee B → Employee C → Employee A → Employee B
2. Wait 2 seconds after final selection
3. Verify final display

**Expected Results**:
- [ ] Final display shows Employee B's data correctly
- [ ] No mixed data from other employees
- [ ] No console errors
- [ ] Charts render correctly
- [ ] All metrics match Employee B's expected values
- [ ] No visual glitches or incomplete renders

**Verification**:
- Check browser console for errors
- Verify employee_id is Employee B's ID
- Compare with Test Case 4 results (should match)
- Take screenshot: `test6_rapid_switching.png`

---

### Test Case 7: Chart Type Toggle with Employee Data

**Objective**: Verify employee data persists when toggling chart types

**Steps**:
1. Select Employee A
2. Note the appraisal score values
3. Toggle from Line Chart to Bar Chart
4. Toggle back to Line Chart

**Expected Results**:
- [ ] Employee A's data remains displayed throughout
- [ ] Same data values in both chart types
- [ ] No data from other employees appears
- [ ] Chart title still shows Employee A's name
- [ ] employee_id remains Employee A's ID

**Verification**:
- Verify data values are identical in both chart types
- Check employee_id hasn't changed
- Take screenshots: `test7_line_chart.png` and `test7_bar_chart.png`

---

### Test Case 8: Browser Console Validation

**Objective**: Verify no data leakage at the JavaScript level

**Steps**:
1. Select Employee A
2. Open browser console
3. Run the following commands:

```javascript
// Check Livewire component data
Livewire.all()[0].get('employeeId')
Livewire.all()[0].get('performanceData')
Livewire.all()[0].get('selectedEmployee')
```

4. Switch to Employee B
5. Run the same commands again

**Expected Results**:
- [ ] `employeeId` changes from Employee A's ID to Employee B's ID
- [ ] `performanceData` array contains only Employee B's data
- [ ] `selectedEmployee` object shows Employee B's information
- [ ] No references to Employee A in the data structures

**Verification**:
- Record the output for both employees
- Verify employee_id values in performanceData array match selected employee
- Verify employee_name values match selected employee
- Take screenshot of console output: `test8_console_validation.png`

---

### Test Case 9: Page Refresh with Employee Selected

**Objective**: Verify employee selection persists correctly after page refresh

**Steps**:
1. Select Employee A
2. Wait for data to load completely
3. Refresh the page (F5 or Ctrl+R)
4. Observe the page after reload

**Expected Results**:
- [ ] Page loads with no employee selected (dropdown shows "Choose an employee...")
- [ ] No data is displayed initially
- [ ] No errors in console
- [ ] Selecting Employee A again loads their data correctly

**Verification**:
- Verify clean state after refresh
- Verify data loads correctly when employee is re-selected
- Take screenshot: `test9_after_refresh.png`

---

### Test Case 10: Trend Indicator Accuracy per Employee

**Objective**: Verify trend indicators are calculated correctly for each employee

**Steps**:
1. Select Employee A (4 quarters)
2. Note the trend indicators (improving/declining/stable)
3. Manually verify the trend calculation:
   - Note first quarter score: ____
   - Note last quarter score: ____
   - Calculate change: ____
4. Switch to Employee B (2 quarters)
5. Note Employee B's trend indicators
6. Manually verify Employee B's trend calculation

**Expected Results**:
- [ ] Employee A's trend direction matches manual calculation
- [ ] Employee A's change magnitude is correct
- [ ] Employee A's context text shows correct quarter range
- [ ] Employee B's trend direction matches manual calculation
- [ ] Employee B's change magnitude is correct
- [ ] Employee B's context text shows "over 2 quarters"
- [ ] Trends are completely different between employees

**Verification**:
```
Employee A:
  First Quarter Score: ____
  Last Quarter Score: ____
  Calculated Change: ____
  Displayed Change: ____
  Match: [ ] Yes [ ] No

Employee B:
  First Quarter Score: ____
  Last Quarter Score: ____
  Calculated Change: ____
  Displayed Change: ____
  Match: [ ] Yes [ ] No
```

Take screenshots: `test10_employee_a_trends.png` and `test10_employee_b_trends.png`

---

## Test Results Summary

### Overall Test Results
- [ ] All test cases passed
- [ ] Some test cases failed (list below)
- [ ] Test could not be completed (explain below)

### Failed Test Cases
If any test cases failed, list them here with details:

```
Test Case #: ____
Issue: _______________________________________________
Expected: _____________________________________________
Actual: _______________________________________________
```

### Data Isolation Verification
- [ ] No data leakage observed between employees
- [ ] Each employee's data is unique and correct
- [ ] Switching employees updates all UI elements
- [ ] No caching issues detected
- [ ] Trend indicators are employee-specific

### Performance Observations
- [ ] Page loads quickly (< 2 seconds)
- [ ] Employee switching is smooth (< 1 second)
- [ ] Charts render without flickering
- [ ] No memory leaks observed during rapid switching

### Browser Compatibility
Test in multiple browsers and record results:

| Browser | Version | Test Result | Notes |
|---------|---------|-------------|-------|
| Chrome  |         | [ ] Pass [ ] Fail |       |
| Firefox |         | [ ] Pass [ ] Fail |       |
| Safari  |         | [ ] Pass [ ] Fail |       |
| Edge    |         | [ ] Pass [ ] Fail |       |

### Console Errors
List any console errors encountered:

```
Browser: ____________
Error: _______________________________________________
Test Case: ___________
```

## Conclusion

### Summary
Provide a brief summary of the test results:

```
[Write summary here]
```

### Issues Found
List any issues discovered during testing:

1. 
2. 
3. 

### Recommendations
Provide recommendations based on test results:

1. 
2. 
3. 

### Sign-off
- Tester Name: _______________
- Date: _______________
- Test Duration: _______________
- Overall Result: [ ] PASS [ ] FAIL [ ] PARTIAL

---

## Appendix: Quick Verification Checklist

Use this checklist for quick verification during testing:

### Employee A Selected
- [ ] Name in header matches Employee A
- [ ] Chart title includes Employee A's name
- [ ] employee_id in debug = Employee A's ID
- [ ] Unique appraisal score displayed
- [ ] Unique OKR achievement displayed

### Employee B Selected  
- [ ] Name in header matches Employee B
- [ ] Chart title includes Employee B's name
- [ ] employee_id in debug = Employee B's ID
- [ ] Different appraisal score from Employee A
- [ ] Different OKR achievement from Employee A

### Employee C Selected
- [ ] Name in header matches Employee C
- [ ] Chart title includes Employee C's name
- [ ] employee_id in debug = Employee C's ID
- [ ] Different data from Employees A and B
- [ ] Appropriate message for limited data

### No Data Leakage
- [ ] No Employee A data when B is selected
- [ ] No Employee B data when C is selected
- [ ] No Employee C data when A is selected
- [ ] Console shows correct employee_id always
- [ ] performanceData array contains only selected employee's data
