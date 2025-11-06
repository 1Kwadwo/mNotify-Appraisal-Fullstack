# Design Document

## Overview

The email notification system will extend the existing notification infrastructure to send automated emails for appraisal workflow events. The system will integrate with Laravel's built-in notification system and provide configurable email templates for different stakeholder roles.

## Architecture

### Core Components

1. **Email Notification Service**: Extends existing NotificationService to handle email delivery
2. **Email Templates**: Laravel Mailable classes for different notification types
3. **User Seeder**: Database seeder to create the specified user accounts
4. **Email Queue System**: Asynchronous email processing using Laravel queues
5. **Email Tracking**: Database logging for email delivery status and analytics

### Integration Points

- **Existing NotificationService**: Will be enhanced to trigger email notifications
- **Appraisal Workflow**: Email triggers will be added to existing workflow transitions
- **User Management**: Integration with existing user roles and permissions
- **Database**: New tables for email logs and delivery tracking

## Components and Interfaces

### 1. Enhanced NotificationService

```php
class NotificationService
{
    // Existing methods remain unchanged
    
    // New email-specific methods
    public static function sendEmailNotification(User $user, string $notificationType, array $data)
    public static function sendAppraisalEmailUpdate(Appraisal $appraisal, string $event)
    public static function queueReminderEmails(array $appraisalIds)
}
```

### 2. Email Notification Classes

```php
// Base notification class
abstract class AppraisalEmailNotification extends Notification implements ShouldQueue
{
    protected $appraisal;
    protected $recipient;
    
    public function via($notifiable): array
    public function toMail($notifiable): MailMessage
    public function toDatabase($notifiable): array
}

// Specific notification types
class AppraisalSubmittedNotification extends AppraisalEmailNotification
class ManagerReviewRequiredNotification extends AppraisalEmailNotification
class HRReviewRequiredNotification extends AppraisalEmailNotification
class CEOReviewRequiredNotification extends AppraisalEmailNotification
class AppraisalCompletedNotification extends AppraisalEmailNotification
class AppraisalReminderNotification extends AppraisalEmailNotification
```

### 3. Email Templates (Blade Views)

```
resources/views/emails/appraisal/
├── layout.blade.php                 # Base email template
├── submitted.blade.php              # Employee submission confirmation
├── manager-review-required.blade.php # Manager review request
├── hr-review-required.blade.php     # HR review request
├── ceo-review-required.blade.php    # CEO review request
├── completed.blade.php              # Completion notification
└── reminder.blade.php               # Reminder emails
```

### 4. User Seeder Enhancement

```php
class SpecificUserSeeder extends Seeder
{
    public function run()
    {
        // Create the four specified users with proper roles
        $users = [
            ['email' => 'hr@mnotify.com', 'role' => 'hr'],
            ['email' => 'ronald@mnotify.com', 'role' => 'ceo'],
            ['email' => 'Michael.tutuani@mnotify.com', 'role' => 'manager'],
            ['email' => 'martina.ebbuah@mnotify.com', 'role' => 'employee']
        ];
    }
}
```

### 5. Email Tracking System

```php
class EmailLog extends Model
{
    protected $fillable = [
        'user_id', 'notification_type', 'email_address', 
        'status', 'sent_at', 'delivered_at', 'failed_at',
        'error_message', 'appraisal_id', 'retry_count'
    ];
}
```

## Data Models

### Email Log Table Structure

```sql
CREATE TABLE email_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    appraisal_id BIGINT NULL,
    notification_type VARCHAR(100) NOT NULL,
    email_address VARCHAR(255) NOT NULL,
    status ENUM('pending', 'sent', 'delivered', 'failed', 'bounced') DEFAULT 'pending',
    sent_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    failed_at TIMESTAMP NULL,
    error_message TEXT NULL,
    retry_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_appraisal_id (appraisal_id),
    INDEX idx_status (status),
    INDEX idx_notification_type (notification_type)
);
```

### Enhanced User Table

The existing users table will be populated with the specified accounts:

```sql
-- Users to be created
INSERT INTO users (name, email, role, department, created_at, updated_at) VALUES
('HR Administrator', 'hr@mnotify.com', 'hr', 'Human Resources', NOW(), NOW()),
('Ronald CEO', 'ronald@mnotify.com', 'ceo', 'Executive', NOW(), NOW()),
('Michael Tutuani', 'Michael.tutuani@mnotify.com', 'manager', 'Technology', NOW(), NOW()),
('Martina Ebbuah', 'martina.ebbuah@mnotify.com', 'employee', 'Technology', NOW(), NOW());
```

## Error Handling

### Email Delivery Failures

1. **Retry Logic**: Failed emails will be retried up to 3 times with exponential backoff
2. **Fallback Notifications**: Critical notifications will create in-app notifications if email fails
3. **Admin Alerts**: System administrators will be notified of persistent email failures
4. **Graceful Degradation**: System continues to function even if email service is unavailable

### Configuration Validation

1. **SMTP Settings**: Validate email configuration on application startup
2. **Template Validation**: Ensure all required email templates exist
3. **User Validation**: Verify recipient email addresses before sending

## Testing Strategy

### Unit Tests

1. **NotificationService Tests**: Test email triggering logic
2. **Email Template Tests**: Verify email content generation
3. **Queue Processing Tests**: Test asynchronous email processing
4. **Retry Logic Tests**: Validate failure handling and retries

### Integration Tests

1. **Workflow Integration**: Test email sending during appraisal status changes
2. **User Role Tests**: Verify correct recipients based on roles
3. **Email Delivery Tests**: Test actual email sending (using mail traps)
4. **Performance Tests**: Validate system performance with email processing

### Email Testing Tools

1. **MailHog/Mailpit**: Local email testing during development
2. **Mail Trap**: Staging environment email testing
3. **Queue Monitoring**: Test queue processing and job failures

## Configuration Requirements

### Environment Variables

```env
# Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.mnotify.com
MAIL_PORT=587
MAIL_USERNAME=noreply@mnotify.com
MAIL_PASSWORD=secure_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@mnotify.com
MAIL_FROM_NAME="mNotify Appraisal System"

# Queue Configuration (for async email processing)
QUEUE_CONNECTION=database
```

### Email Template Customization

Email templates will be configurable through:
1. **Blade Templates**: Customizable HTML/text email layouts
2. **Configuration Files**: Adjustable email subjects and content
3. **Localization**: Support for multiple languages if needed

## Security Considerations

1. **Email Content**: Sensitive appraisal data will not be included in email bodies
2. **Secure Links**: All email links will include secure tokens for authentication
3. **Rate Limiting**: Prevent email spam through rate limiting
4. **Data Privacy**: Comply with data protection regulations for email communications

## Performance Optimization

1. **Queue Processing**: All emails will be processed asynchronously
2. **Batch Processing**: Bulk notifications will be processed in batches
3. **Template Caching**: Email templates will be cached for performance
4. **Database Indexing**: Proper indexing on email logs for analytics queries