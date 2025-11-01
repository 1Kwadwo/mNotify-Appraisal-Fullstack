# Appraisal Workflow Changes

## Summary
Updated the appraisal workflow to follow the new process:
1. **Employee** submits appraisal → **Manager** reviews
2. **Manager** approves → **CEO** reviews  
3. **CEO** approves → **HR** reviews
4. **HR** approves → **Appraisal completed**

## Changes Made

### 1. ManagerReviewForm.php
- **Changed**: Manager approval now sends to CEO (`ceo_review` status)
- **Updated**: Success message now says "sent to CEO for review"

### 2. CEOReviewForm.php
- **Updated**: Now expects `ceo_review` status (comes from Manager)
- **Changed**: CEO approval now sends to HR (`hr_review` status)
- **Updated**: Success message says "sent to HR for final approval"

### 3. HRReviewForm.php
- **Updated**: HR is now the final approval step (`completed` status)
- **Enhanced**: HR completes the appraisal process and calculates final scores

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
draft → submitted → ceo_review → hr_review → completed
  ↑         ↑           ↑           ↑           ↑
Employee  Manager    Manager     CEO        HR Final
creates   reviews   approves   reviews    Approval
```

## Notification Flow

1. **Employee submits**: Employee gets confirmation, Manager gets review request
2. **Manager approves**: Employee gets update, CEO gets review request
3. **CEO approves**: Employee gets update, HR gets review request  
4. **HR approves**: 
   - Specific employee gets completion notification with final score
   - Appraisal process is completed
   - Manager gets final approval confirmation

## Key Benefits

1. **Updated Workflow**: New Employee → Manager → CEO → HR flow
2. **CEO Involvement**: CEO reviews appraisals after manager approval
3. **HR Final Authority**: HR has final approval and scoring authority
4. **Clear Chain**: Proper hierarchical review process
5. **Better Notifications**: All stakeholders get appropriate updates
6. **Proper Tracking**: All workflow steps are tracked and visible