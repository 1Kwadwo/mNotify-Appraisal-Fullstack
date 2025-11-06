<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class CEOReviewRequiredNotification extends AppraisalEmailNotification
{
    /**
     * Build the mail message for this notification.
     */
    protected function buildMailMessage(object $notifiable): MailMessage
    {
        $managerName = $this->appraisal->manager ? $this->appraisal->manager->name : 'Manager';
        $hrName = $this->appraisal->hr ? $this->appraisal->hr->name : 'HR';
        
        return (new MailMessage)
            ->subject($this->getSubject())
            ->greeting($this->getGreeting($notifiable))
            ->line("An appraisal has completed HR review and requires your final CEO approval.")
            ->line("**Employee:** {$this->appraisal->user->name}")
            ->line("**Manager:** {$managerName}")
            ->line("**HR Reviewer:** {$hrName}")
            ->line("**Department:** {$this->appraisal->user->department}")
            ->line("**Manager Rating:** {$this->appraisal->manager_overall_rating}/5")
            ->line("**HR Rating:** {$this->appraisal->hr_overall_rating}/5")
            ->when($this->appraisal->promotion_recommendation, function ($message) {
                return $message->line("**HR Recommendation:** Promotion recommended");
            })
            ->line("Please provide your final review and approval.")
            ->action($this->getActionText(), $this->getActionUrl())
            ->lines($this->getFooterLines());
    }

    /**
     * Get the notification type for subject line.
     */
    protected function getNotificationType(): string
    {
        return 'CEO Review Required';
    }
}