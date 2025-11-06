<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class HRReviewRequiredNotification extends AppraisalEmailNotification
{
    /**
     * Build the mail message for this notification.
     */
    protected function buildMailMessage(object $notifiable): MailMessage
    {
        $managerName = $this->appraisal->manager ? $this->appraisal->manager->name : 'Manager';
        
        return (new MailMessage)
            ->subject($this->getSubject())
            ->greeting($this->getGreeting($notifiable))
            ->line("An appraisal has been reviewed by the manager and now requires HR review.")
            ->line("**Employee:** {$this->appraisal->user->name}")
            ->line("**Manager:** {$managerName}")
            ->line("**Department:** {$this->appraisal->user->department}")
            ->line("**Manager Rating:** {$this->appraisal->manager_overall_rating}/5")
            ->line("Please review the manager's assessment and provide HR recommendations.")
            ->action($this->getActionText(), $this->getActionUrl())
            ->lines($this->getFooterLines());
    }

    /**
     * Get the notification type for subject line.
     */
    protected function getNotificationType(): string
    {
        return 'HR Review Required';
    }
}