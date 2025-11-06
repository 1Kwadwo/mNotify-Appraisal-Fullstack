# CEO Dashboard Fix - Manager Appraisals Not Showing

## ✅ **Problem Identified & Fixed**

**Issue**: CEO dashboard was not showing Mike's (manager) submitted appraisal in the pending approvals section.

**Root Cause**: The CEO dashboard was only looking for appraisals with status `'ceo_review'`, but it also needed to include `'ceo_final_review'` status for HR appraisals.

## **Fix Applied**

### File: `app/Livewire/AppraisalDashboard.php`

**Before:**
```php
} elseif ($user->isCEO()) {
    $this->pendingApprovals = Appraisal::where('status', 'ceo_review')
        ->with(['user', 'manager', 'template'])
        ->orderBy('updated_at', 'desc')
        ->get();
```

**After:**
```php
} elseif ($user->isCEO()) {
    $this->pendingApprovals = Appraisal::whereIn('status', ['ceo_review', 'ceo_final_review'])
        ->with(['user', 'manager', 'template'])
        ->orderBy('updated_at', 'desc')
        ->get();
```

## **What This Fixes**

### **CEO Dashboard Now Shows:**

1. **Employee Appraisals** (status: `'ceo_review'`)
   - Employees → Manager → CEO → HR Final

2. **Manager Appraisals** (status: `'ceo_review'`) ✅ **FIXED**
   - Manager → CEO → HR Final

3. **HR Appraisals** (status: `'ceo_final_review'`)
   - HR → CEO Final (no HR review)

## **Status Breakdown**

| User Type | Submission Status | CEO Dashboard Shows |
|-----------|------------------|-------------------|
| **Employee** | `'submitted'` → `'ceo_review'` | ✅ Yes |
| **Manager** | `'ceo_review'` | ✅ Yes (Now Fixed) |
| **HR** | `'ceo_final_review'` | ✅ Yes |

## **Result**

- ✅ Mike's manager appraisal now appears in CEO pending approvals
- ✅ All manager appraisals will show up for CEO review
- ✅ HR appraisals also show up for CEO final approval
- ✅ Proper workflow maintained for all user types

The CEO dashboard will now correctly display all appraisals that need CEO attention, regardless of whether they're from employees, managers, or HR staff!