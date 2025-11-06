<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class AppraisalSubmittedNotification extends AppraisalEmailNotification
{
    protected $context;

    /**
     * Create a new notification instance.
     */
    public function __construct($appraisal, $context = 'submitted')
    {
        parent::__construct($appraisal);
        $this->context = $context;
    }

    /**
     * Build the mail message for this notification.
     */
    protected function buildMailMessage(object $notifiable): MailMessage
    {
        if ($this->context === 'returned') {
            return $this->buildReturnedMessage($notifiable);
        }

        return (new MailMessage)
            ->subject($this->getSubject())
            ->greeting($this->getGreeting($notifiable))
            ->line("An appraisal has been submitted by {$this->appraisal->user->name} and requires your review.")
            ->line("**Employee:** {$this->appraisal->user->name}")
            ->line("**Department:** {$this->appraisal->user->department}")
            ->line("**Submitted:** " . ($this->appraisal->submitted_at ? $this->appraisal->submitted_at->format('M d, Y \a\t g:i A') : 'Recently'))
            ->action($this->getActionText(), $this->getActionUrl())
            ->lines($this->getFooterLines());
    }

    /**
     * Build the mail message for returned appraisals.
     */
    protected function buildReturnedMessage(object $notifiable): MailMessage
    {
        $returnedBy = $this->appraisal->returnedByManager ? $this->appraisal->returnedByManager->name : 'your manager';
        
        return (new MailMessage)
            ->subject("Appraisal Returned for Revision - {$this->appraisal->user->name}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your performance appraisal has been returned by {$returnedBy} for revision.")
            ->line("**Employee:** {$this->appraisal->user->name}")
            ->line("**Department:** {$this->appraisal->user->department}")
            ->line("**Period:** {$this->appraisal->period}")
            ->line("**Returned:** " . now()->format('M d, Y \a\t g:i A'))
            ->when($this->appraisal->manager_comments, function ($message) {
                return $message->line("**Feedback:** {$this->appraisal->manager_comments}");
            })
            ->line("Please review the feedback and make the necessary revisions before resubmitting.")
            ->action('Review and Edit Appraisal', route('appraisals.show', $this->appraisal->id))
            ->lines($this->getFooterLines());
    }

    /**
     * Get the notification type for subject line.
     */
    protected function getNotificationType(): string
    {
        return $this->context === 'returned' ? 'Returned for Revision' : 'Submitted for Review';
    }
}
