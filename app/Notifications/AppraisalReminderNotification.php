<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class AppraisalReminderNotification extends AppraisalEmailNotification
{
    private $reminderType;
    private $daysPending;

    /**
     * Create a new notification instance.
     */
    public function __construct($appraisal, $recipient = null, array $additionalData = [])
    {
        parent::__construct($appraisal, $recipient, $additionalData);
        
        $this->reminderType = $additionalData['reminder_type'] ?? 'general';
        $this->daysPending = $additionalData['days_pending'] ?? 0;
    }

    /**
     * Build the mail message for this notification.
     */
    protected function buildMailMessage(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject($this->getSubject())
            ->greeting($this->getGreeting($notifiable))
            ->line($this->getReminderMessage());

        // Add appraisal details
        $message->line("**Employee:** {$this->appraisal->user->name}")
            ->line("**Department:** {$this->appraisal->user->department}")
            ->line("**Period:** {$this->appraisal->period}")
            ->line("**Days Pending:** {$this->daysPending}");

        // Add status-specific information
        switch ($this->appraisal->status) {
            case 'submitted':
                $message->line("**Submitted:** {$this->appraisal->submitted_at->format('M d, Y \a\t g:i A')}")
                    ->line("This appraisal is waiting for manager review.");
                break;
            case 'manager_reviewed':
                $message->line("**Manager Review Completed:** {$this->appraisal->updated_at->format('M d, Y \a\t g:i A')}")
                    ->line("This appraisal is waiting for HR review.");
                break;
            case 'hr_reviewed':
                $message->line("**HR Review Completed:** {$this->appraisal->updated_at->format('M d, Y \a\t g:i A')}")
                    ->line("This appraisal is waiting for CEO final approval.");
                break;
        }

        return $message
            ->line("Please take action to keep the appraisal process moving forward.")
            ->action($this->getActionText(), $this->getActionUrl())
            ->lines($this->getFooterLines());
    }

    /**
     * Get the reminder message based on type and status.
     */
    private function getReminderMessage(): string
    {
        $baseMessage = "This is a reminder that you have a pending appraisal action.";
        
        switch ($this->reminderType) {
            case 'urgent':
                return "⚠️ URGENT: " . $baseMessage . " This item has been pending for {$this->daysPending} days.";
            case 'escalation':
                return "🔴 ESCALATION: " . $baseMessage . " This item requires immediate attention.";
            case 'final':
                return "🚨 FINAL REMINDER: " . $baseMessage . " Please complete this action today.";
            default:
                return $baseMessage;
        }
    }

    /**
     * Get the notification type for subject line.
     */
    protected function getNotificationType(): string
    {
        switch ($this->reminderType) {
            case 'urgent':
                return 'Urgent Reminder';
            case 'escalation':
                return 'Escalation Notice';
            case 'final':
                return 'Final Reminder';
            default:
                return 'Reminder';
        }
    }

    /**
     * Get the action button text for reminders.
     */
    protected function getActionText(): string
    {
        switch ($this->appraisal->status) {
            case 'submitted':
                return 'Complete Manager Review';
            case 'manager_reviewed':
                return 'Complete HR Review';
            case 'hr_reviewed':
                return 'Complete CEO Review';
            default:
                return parent::getActionText();
        }
    }

    /**
     * Determine if this reminder should be sent based on business rules.
     */
    public static function shouldSendReminder($appraisal, int $daysPending): bool
    {
        // Don't send reminders for completed appraisals
        if ($appraisal->status === 'completed') {
            return false;
        }

        // Send reminders based on days pending
        return match (true) {
            $daysPending >= 3 && $daysPending < 7 => true,  // First reminder after 3 days
            $daysPending >= 7 && $daysPending < 14 => true, // Urgent reminder after 7 days
            $daysPending >= 14 => true,                      // Final/escalation after 14 days
            default => false
        };
    }

    /**
     * Get the reminder type based on days pending.
     */
    public static function getReminderType(int $daysPending): string
    {
        return match (true) {
            $daysPending >= 14 => 'final',
            $daysPending >= 7 => 'urgent',
            default => 'general'
        };
    }
}