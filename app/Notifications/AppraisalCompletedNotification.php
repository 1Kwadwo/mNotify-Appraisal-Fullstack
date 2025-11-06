<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class AppraisalCompletedNotification extends AppraisalEmailNotification
{
    /**
     * Build the mail message for this notification.
     */
    protected function buildMailMessage(object $notifiable): MailMessage
    {
        $isEmployee = $notifiable->id === $this->appraisal->user_id;
        
        $message = (new MailMessage)
            ->subject($this->getSubject())
            ->greeting($this->getGreeting($notifiable));

        if ($isEmployee) {
            $message->line("Your appraisal has been completed and is now available for review.")
                ->line("**Period:** {$this->appraisal->period}")
                ->line("**Final Rating:** {$this->appraisal->ceo_overall_rating}/5")
                ->line("**Completed:** {$this->appraisal->completed_at->format('M d, Y \a\t g:i A')}")
                ->line("You can now view your complete appraisal results and feedback.");
        } else {
            $message->line("The appraisal for {$this->appraisal->user->name} has been completed.")
                ->line("**Employee:** {$this->appraisal->user->name}")
                ->line("**Department:** {$this->appraisal->user->department}")
                ->line("**Period:** {$this->appraisal->period}")
                ->line("**Final Rating:** {$this->appraisal->ceo_overall_rating}/5")
                ->line("**Completed:** {$this->appraisal->completed_at->format('M d, Y \a\t g:i A')}")
                ->line("The appraisal process has been successfully completed.");
        }

        return $message
            ->action($this->getActionText(), $this->getActionUrl())
            ->lines($this->getFooterLines());
    }

    /**
     * Get the notification type for subject line.
     */
    protected function getNotificationType(): string
    {
        return 'Completed';
    }
}