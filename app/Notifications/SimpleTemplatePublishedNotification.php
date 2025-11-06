<?php

namespace App\Notifications;

use App\Models\AppraisalTemplate;
use App\Models\EmailLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class SimpleTemplatePublishedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $template;
    protected $templateType;

    public function __construct($template, string $templateType = 'appraisal')
    {
        $this->template = $template;
        $this->templateType = $templateType;
        $this->onQueue('emails');
    }

    public function via(object $notifiable): array
    {
        // Create email log
        try {
            EmailLog::create([
                'user_id' => $notifiable->id,
                'appraisal_id' => null,
                'notification_type' => class_basename(static::class),
                'email_address' => $notifiable->email,
                'status' => 'pending',
                'retry_count' => 0,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create email log', [
                'error' => $e->getMessage(),
                'user_id' => $notifiable->id
            ]);
        }

        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $templateTypeLabel = $this->templateType === 'goal' ? 'Goal/OKR Form' : 'Performance Appraisal';
        $actionText = $this->templateType === 'goal' ? 'Set Your Goals' : 'Complete Appraisal';
        
        return (new MailMessage)
            ->subject("New {$templateTypeLabel} Available - {$this->template->name}")
            ->greeting("Hello {$notifiable->name},")
            ->line("A new {$templateTypeLabel} has been published and is now available for completion.")
            ->line("**Template:** {$this->template->name}")
            ->line("**Period:** {$this->template->period}")
            ->line("**Type:** {$templateTypeLabel}")
            ->line("Please log into the portal and complete your {$this->templateType} form as soon as possible.")
            ->line("**Deadline:** Please complete within the next 7 days")
            ->action($actionText, config('app.url'))
            ->line("If you have any questions, please contact your manager or HR.")
            ->line("Thank you for using the mNotify Appraisal System.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'template_id' => $this->template->id,
            'template_name' => $this->template->name,
            'template_type' => $this->templateType,
            'notification_type' => class_basename(static::class),
        ];
    }
}