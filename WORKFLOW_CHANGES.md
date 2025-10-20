# Appraisal Workflow Changes

## Summary
Updated the appraisal workflow to follow the correct process:
1. **Employee** submits appraisal → **Manager** reviews
2. **Manager** approves → **HR** reviews
3. **HR** approves → **CEO** reviews
4. **CEO** approves → **All employees** get notified

## Changes Made

### 1. ManagerReviewForm.php
- **Changed**: Manager approval now sends to HR (`manager_review` status)
- **Updated**: Success message now says "sent to HR for review"

### 2. HRReviewForm.php
- **Changed**: HR approval now sends to CEO (`ceo_review` status)
- **Updated**: Success message says "sent to CEO for final approval"

### 3. CEOReviewForm.php
- **Updated**: Now expects `ceo_review` status (comes from HR)
- **Added**: NotificationService import
- **Enhanced**: `sendApprovalNotifications()` method now:
  - Sends notification to the specific employee whose appraisal was approved
  - Sends bulk notifications to all employees who submitted appraisals
  - Sends notification to the manager
- **Added**: `sendBulkCEOApprovalNotifications()` method for bulk employee notifications

### 4. AppraisalDashboard.php
- **Updated**: CEO pending approvals now look for `ceo_review` status

### 5. NotificationService.php
- **Updated**: `sendAppraisalStatusUpdate()` method:
  - Added proper messages for all workflow steps
  - Enhanced "completed" message to include CEO approval and final score
- **Updated**: `sendCEOApprovalNotificationToAllEmployees()` method to include all statuses

### 6. Status Display Updates
- **QuickActions.php**: Updated activity descriptions to show proper workflow
- **QuarterlyAppraisalManager.php**: Updated status map to include all workflow steps
- **AlertBanner.php**: Updated to handle proper HR review alerts and CEO approval tracking

## New Workflow Status Flow

```
draft → submitted → manager_review → hr_review → ceo_review → completed
  ↑         ↑            ↑             ↑           ↑           ↑
Employee  Manager     Manager       HR        HR         CEO Final
creates   reviews    approves    reviews   approves    Approval
```

## Notification Flow

1. **Employee submits**: Employee gets confirmation, Manager gets review request
2. **Manager approves**: Employee gets update, HR gets review request
3. **HR approves**: Employee gets update, CEO gets review request  
4. **CEO approves**: 
   - Specific employee gets completion notification with final score
   - All employees with submitted appraisals get general CEO approval update
   - Manager gets approval confirmation

## Key Benefits

1. **Complete Workflow**: Proper Employee → Manager → HR → CEO flow
2. **Better Notifications**: All employees know when CEO completes appraisal reviews
3. **Clear Responsibilities**: Each role has clear review responsibilities
4. **Proper Tracking**: All workflow steps are tracked and visible