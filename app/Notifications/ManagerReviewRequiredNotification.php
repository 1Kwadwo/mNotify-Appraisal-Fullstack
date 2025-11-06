<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class ManagerReviewRequiredNotification extends AppraisalEmailNotification
{
    /**
     * Build the mail message for this notification.
     */
    protected function buildMailMessage(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->getSubject())
            ->greeting($this->getGreeting($notifiable))
            ->line("A new appraisal requires your managerial review.")
            ->line("**Employee:** {$this->appraisal->user->name}")
            ->line("**Department:** {$this->appraisal->user->department}")
            ->line("**Submitted:** " . ($this->appraisal->submitted_at ? $this->appraisal->submitted_at->format('M d, Y \a\t g:i A') : 'Recently'))
            ->line("Please review the employee's self-assessment and provide your managerial feedback.")
            ->action($this->getActionText(), $this->getActionUrl())
            ->lines($this->getFooterLines());
    }

    /**
     * Get the notification type for subject line.
     */
    protected function getNotificationType(): string
    {
        return 'Manager Review Required';
    }
}