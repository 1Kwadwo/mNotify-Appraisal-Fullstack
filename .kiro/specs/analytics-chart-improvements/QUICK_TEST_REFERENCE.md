# Quick Test Reference Card

## 🚀 Quick Start Commands

### 1. Get Test Employees
```bash
php artisan test:employee-isolation report
```
**Output**: List of employees grouped by data availability

### 2. Verify Employee Data
```bash
php artisan test:employee-isolation verify --employee1=<ID>
```
**Output**: Employee details and performance summary

### 3. Compare Two Employees
```bash
php artisan test:employee-isolation compare --employee1=<ID1> --employee2=<ID2>
```
**Output**: Side-by-side comparison with isolation verification

### 4. Validate Trend Calculation
```bash
php artisan test:employee-isolation trend --employee1=<ID>
```
**Output**: Expected trend indicators for UI comparison

---

## 📋 Test Checklist

### For Each Employee Selection:
- [ ] Name in header matches
- [ ] Chart title includes employee name
- [ ] Summary stats are unique
- [ ] Trend indicators are correct
- [ ] No other employee data visible
- [ ] Console shows correct employee_id

### When Switching Employees:
- [ ] All metrics update
- [ ] Charts re-render
- [ ] No visual artifacts
- [ ] Network requests made
- [ ] Fresh data loaded

---

## 🔍 Browser Console Commands

```javascript
// Get component
const comp = Livewire.all()[0];

// Check employee ID
comp.get('employeeId')

// Check performance data
comp.get('performanceData')

// Check selected employee
comp.get('selectedEmployee')

// Check trend indicators
comp.get('trendIndicators')
```

---

## 📊 Test Employees Template

Fill in after running report command:

```
Employee A (4+ quarters):
  ID: ____
  Name: ________________
  Quarters: ____________

Employee B (2 quarters):
  ID: ____
  Name: ________________
  Quarters: ____________

Employee C (1 quarter):
  ID: ____
  Name: ________________
  Quarters: ____________
```

---

## ✅ Quick Validation

### Data Isolation Check:
1. Select Employee A → Note score: ____
2. Select Employee B → Note score: ____
3. Scores different? [ ] Yes [ ] No
4. Select Employee A again → Score matches step 1? [ ] Yes [ ] No

### Trend Validation:
1. Run: `php artisan test:employee-isolation trend --employee1=<ID>`
2. Compare output with UI display
3. Direction matches? [ ] Yes [ ] No
4. Change value matches? [ ] Yes [ ] No
5. Context text matches? [ ] Yes [ ] No

---

## 🐛 Common Issues

| Issue | Check |
|-------|-------|
| Same data for all employees | Verify employee_id in performanceData |
| Trends don't update | Check trendIndicators in console |
| Old data persists | Monitor Network tab for new requests |
| Charts don't update | Check for JavaScript errors in console |

---

## 📸 Screenshot Checklist

- [ ] test1_employee_a_initial.png
- [ ] test2_employee_b_switched.png
- [ ] test3_employee_a_no_cache.png
- [ ] test4_employee_b_2quarters.png
- [ ] test5_employee_c_1quarter.png
- [ ] test6_rapid_switching.png
- [ ] test7_line_chart.png
- [ ] test7_bar_chart.png
- [ ] test8_console_validation.png
- [ ] test9_after_refresh.png
- [ ] test10_employee_a_trends.png
- [ ] test10_employee_b_trends.png

---

## 📁 Key Files

- **Test Script**: `EMPLOYEE_DATA_ISOLATION_TEST.md`
- **Testing Guide**: `TESTING_GUIDE.md`
- **Implementation**: `TASK_8_IMPLEMENTATION.md`
- **Helper Class**: `tests/Manual/EmployeeDataIsolationHelper.php`
- **Command**: `app/Console/Commands/TestEmployeeDataIsolation.php`

---

## 🎯 Success Criteria

- [ ] All 10 test cases passed
- [ ] No data leakage detected
- [ ] Trends calculated correctly per employee
- [ ] Charts update smoothly
- [ ] No console errors
- [ ] All screenshots captured
- [ ] Results documented

---

## 💡 Pro Tips

1. **Clear browser cache** before starting tests
2. **Use incognito mode** to avoid cached data
3. **Keep console open** throughout testing
4. **Take notes** as you test
5. **Test in multiple browsers** if possible
6. **Use the helper commands** to verify expected values
7. **Compare screenshots** to spot differences

---

## 📞 Need Help?

1. Check `TESTING_GUIDE.md` for detailed instructions
2. Review `EMPLOYEE_DATA_ISOLATION_TEST.md` for test cases
3. Use helper commands to verify data
4. Check browser console for errors
5. Review implementation files for validation logic

---

**Remember**: Take your time and be thorough. The goal is to ensure employee data is properly isolated!
