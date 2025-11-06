<?php

namespace App\Notifications;

use App\Models\AppraisalTemplate;
use App\Models\GoalTemplate;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;

class TemplatePublishedNotification extends AppraisalEmailNotification
{
    protected $template;
    protected $templateType;

    /**
     * Create a new notification instance.
     */
    public function __construct(AppraisalTemplate|GoalTemplate $template, string $templateType = 'appraisal')
    {
        $this->template = $template;
        $this->templateType = $templateType;
        
        // Queue emails for reliable delivery
        $this->onQueue('emails');
    }
    
    /**
     * Get the number of times the job may be attempted.
     */
    public function tries(): int
    {
        return config('email_rate_limiting.max_retries', 3);
    }
    
    /**
     * Calculate the number of seconds to wait before retrying the job.
     */
    public function backoff(): array
    {
        return [5, 15, 30]; // Wait 5s, then 15s, then 30s between retries
    }

    /**
     * Build the mail message for this notification.
     */
    protected function buildMailMessage(object $notifiable): MailMessage
    {
        $templateTypeLabel = $this->templateType === 'goal' ? 'Goal/OKR Form' : 'Performance Appraisal';
        $actionText = $this->templateType === 'goal' ? 'Set Your Goals' : 'Complete Appraisal';
        $actionUrl = $this->templateType === 'goal' 
            ? route('goals.form') 
            : route('appraisals.create', ['template' => $this->template->id]);

        // Customize message for CEO
        $isCEO = $notifiable->role === 'ceo';
        
        $mailMessage = (new MailMessage)
            ->subject($this->getSubject())
            ->greeting($this->getGreeting($notifiable));
            
        if ($isCEO) {
            // CEO gets an informational notification
            $mailMessage
                ->line("**HR Notification:** A new {$templateTypeLabel} has been published by HR.")
                ->line("**Template:** {$this->template->name}")
                ->line("**Period:** {$this->template->period}")
                ->line("**Type:** {$templateTypeLabel}")
                ->line("This is an informational notification to keep you updated on HR activities.")
                ->line("All employees and managers have been notified to complete their {$this->templateType} forms.")
                ->line("**Employee Deadline:** 7 days from publication")
                ->action('View HR Dashboard', route('dashboard'))
                ->line("You can monitor completion progress through the HR dashboard.");
        } else {
            // Regular employees/managers get action-required notification
            $mailMessage
                ->line("A new {$templateTypeLabel} has been published and is now available for completion.")
                ->line("**Template:** {$this->template->name}")
                ->line("**Period:** {$this->template->period}")
                ->line("**Type:** {$templateTypeLabel}")
                ->line("Please log into the portal and complete your {$this->templateType} form as soon as possible.")
                ->line("**Deadline:** Please complete within the next 7 days")
                ->action($actionText, $actionUrl)
                ->line("If you have any questions about this {$this->templateType}, please contact your manager or HR.");
        }
        
        return $mailMessage->lines($this->getFooterLines());
    }

    /**
     * Get the notification type for subject line.
     */
    protected function getNotificationType(): string
    {
        $type = $this->templateType === 'goal' ? 'Goal Form' : 'Appraisal Form';
        return "New {$type} Available";
    }

    /**
     * Get the array representation of the notification for database storage.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'template_id' => $this->template->id,
            'template_name' => $this->template->name,
            'template_period' => $this->template->period,
            'template_type' => $this->templateType,
            'notification_type' => class_basename(static::class),
            'action_required' => true,
            'deadline' => now()->addDays(7)->toDateString(),
        ];
    }

    /**
     * Override the appraisal property for compatibility with base class
     */
    public function __get($property)
    {
        if ($property === 'appraisal') {
            // Return a mock object with required properties for base class compatibility
            return (object) [
                'id' => $this->template->id,
                'user' => (object) ['name' => 'Template User', 'email' => 'template@example.com'],
                'status' => 'template_published'
            ];
        }
        
        return $this->$property ?? null;
    }

    /**
     * Override the getSubject method to avoid using appraisal->user
     */
    protected function getSubject(): string
    {
        return sprintf(
            'New %s Available - %s',
            $this->templateType === 'goal' ? 'Goal Form' : 'Appraisal Form',
            $this->template->name
        );
    }

    /**
     * Create email log entry for tracking.
     */
    protected function createEmailLog(object $notifiable): void
    {
        try {
            $this->emailLog = \App\Models\EmailLog::create([
                'user_id' => $notifiable->id,
                'appraisal_id' => null, // No specific appraisal for template notifications
                'notification_type' => class_basename(static::class),
                'email_address' => $notifiable->email,
                'status' => 'pending',
                'retry_count' => 0,
            ]);

            \Illuminate\Support\Facades\Log::info('Template notification email log created', [
                'email_log_id' => $this->emailLog->id,
                'notification_type' => class_basename(static::class),
                'recipient_email' => $notifiable->email,
                'template_id' => $this->template->id,
                'template_type' => $this->templateType,
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to create template notification email log', [
                'notification_type' => class_basename(static::class),
                'recipient_email' => $notifiable->email,
                'template_id' => $this->template->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}