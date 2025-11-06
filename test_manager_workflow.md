# Manager Appraisal Workflow Test

## What was changed:

### 1. AppraisalForm.php - submitAppraisal() method
- Added logic to check if the user is a manager or CEO
- If user is manager/CEO: status = 'ceo_review' (skips manager review)
- If user is regular employee: status = 'submitted' (goes to manager first)

### 2. NotificationService.php - sendAppraisalStatusUpdate() method
- Updated notification messages for 'ceo_review' status
- Different message for managers vs regular employees
- Added automatic notification to CEO when status becomes 'ceo_review'

## New Workflow:

### Regular Employee:
1. Employee submits → status: 'submitted' → Manager reviews
2. Manager approves → status: 'ceo_review' → CEO reviews  
3. CEO approves → status: 'hr_review' → HR reviews
4. HR approves → status: 'completed' → Done

### Manager/CEO Employee:
1. Manager submits → status: 'ceo_review' → CEO reviews (SKIPS manager review)
2. CEO approves → status: 'hr_review' → HR reviews
3. HR approves → status: 'completed' → Done

## Testing Steps:

1. **Test Regular Employee Workflow:**
   - Login as regular employee
   - Submit appraisal
   - Should see: "Appraisal submitted successfully! Your manager will be notified for review."
   - Status should be: 'submitted'
   - Manager should get notification

2. **Test Manager Workflow:**
   - Login as manager (user with isManager() = true)
   - Submit their own appraisal
   - Should see: "Appraisal submitted successfully! It has been sent directly to the CEO for review."
   - Status should be: 'ceo_review'
   - CEO should get notification
   - Manager should NOT see their own appraisal in their review queue

3. **Test CEO Workflow:**
   - Login as CEO (user with isCEO() = true)  
   - Submit their own appraisal
   - Should see: "Appraisal submitted successfully! It has been sent directly to the CEO for review."
   - Status should be: 'ceo_review'
   - CEO should get notification (to review their own appraisal)

## Key Benefits:

- Managers no longer need another manager to review their appraisals
- CEO gets direct access to manager appraisals
- Streamlined workflow for leadership positions
- Regular employees still get proper manager review
- No breaking changes to existing functionality