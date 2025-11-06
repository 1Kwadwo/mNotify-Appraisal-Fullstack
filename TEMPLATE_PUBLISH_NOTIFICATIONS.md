# Template Publish Email Notifications

## 📧 **New Feature: Email Notifications for Template Publishing**

When HR/Managers publish appraisal templates or goal forms, all employees now receive email notifications to complete them.

## 🚀 **How It Works**

### **1. Appraisal Templates**
When HR publishes an appraisal template:
- All employees and managers receive email notifications
- Email includes template details, deadline (7 days), and direct link
- In-app notifications are also created
- Email logs are tracked for delivery monitoring

### **2. Goal/OKR Templates**  
When HR publishes a goal template:
- All employees receive email notifications
- Email includes goal form details and deadline
- Direct link to goal setting form
- Tracked delivery and notifications

## 🔧 **New Functionality Added**

### **Models Updated:**
- `AppraisalTemplate` - Added publish fields and methods
- `GoalTemplate` - Added publish fields and methods  
- `EmailLog` - Tracks template notification emails

### **New Notification Class:**
- `TemplatePublishedNotification` - Handles both appraisal and goal notifications

### **New Service Methods:**
- `NotificationService::sendAppraisalTemplatePublishedNotifications()`
- `NotificationService::sendGoalFormPublishedNotifications()`
- `NotificationService::sendTemplatePublishedNotificationsToDepartment()`

### **UI Updates:**
- HR Template Manager now has "📧 Publish & Notify" buttons
- Published status indicators
- Unpublish functionality

## 📋 **Database Changes**

### **New Fields Added:**
```sql
-- appraisal_templates table
is_published (boolean)
published_at (timestamp)
published_by (user_id)
publish_message (text)

-- goal_templates table  
published_at (timestamp)
published_by (user_id)
publish_message (text)
```

## 🧪 **Testing the Feature**

### **Login Credentials:**
- **HR:** `hr@mnotify.com` / `password`
- **Employee:** `martina.ebbuah@mnotify.com` / `password`
- **Manager:** `Michael.tutuani@mnotify.com` / `password`

### **Test Steps:**
1. Login as HR (`hr@mnotify.com`)
2. Go to Template Management
3. Create a new appraisal template
4. Click "📧 Publish & Notify" button
5. Check that all employees receive emails
6. Login as employee to see in-app notification
7. Check email logs in Email Management section

## 📧 **Email Content**

The notification emails include:
- **Subject:** "New Appraisal Form Available - [Employee Name]"
- **Template details:** Name, period, type
- **Deadline:** 7 days from publication
- **Action button:** Direct link to complete form
- **Instructions:** Clear guidance on next steps

## 🔍 **Monitoring & Tracking**

- All template notification emails are logged in `email_logs` table
- Delivery status tracking (pending, sent, delivered, failed)
- Email analytics available in HR dashboard
- Failed email retry functionality
- Administrator alerts for persistent failures

## 🎯 **Benefits**

1. **Automated Communication** - No manual email sending required
2. **Consistent Messaging** - Standardized notification format
3. **Delivery Tracking** - Monitor who received notifications
4. **Deadline Management** - Clear 7-day completion window
5. **Direct Access** - One-click links to forms
6. **Audit Trail** - Complete record of when templates were published

This feature ensures that when templates are published, all relevant employees are immediately notified and can take action, improving completion rates and process efficiency.