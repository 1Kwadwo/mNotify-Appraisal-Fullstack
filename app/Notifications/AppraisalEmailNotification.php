<?php

namespace App\Notifications;

use App\Models\Appraisal;
use App\Models\User;
use App\Models\EmailLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

abstract class AppraisalEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $appraisal;
    protected $recipient;
    protected $additionalData;
    protected $emailLog;

    /**
     * Create a new notification instance.
     */
    public function __construct(Appraisal $appraisal, User $recipient = null, array $additionalData = [])
    {
        $this->appraisal = $appraisal;
        $this->recipient = $recipient;
        $this->additionalData = $additionalData;
        
        // Set queue connection for email processing
        $this->onQueue('emails');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Create email log entry before sending
        $this->createEmailLog($notifiable);
        
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        try {
            $mailMessage = $this->buildMailMessage($notifiable);
            
            // Email will be marked as sent via the sent() callback
            return $mailMessage;
        } catch (\Exception $e) {
            $this->markEmailAsFailed($e->getMessage());
            throw $e;
        }
    }

    /**
     * Build the mail message - to be implemented by child classes.
     */
    abstract protected function buildMailMessage(object $notifiable): MailMessage;

    /**
     * Get the array representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'appraisal_id' => $this->appraisal->id,
            'employee_name' => $this->appraisal->user->name,
            'employee_email' => $this->appraisal->user->email,
            'appraisal_id' => $this->appraisal->id,
            'status' => $this->appraisal->status,
            'notification_type' => class_basename(static::class),
            'additional_data' => $this->additionalData,
        ];
    }

    /**
     * Get the notification subject line.
     */
    protected function getSubject(): string
    {
        return sprintf(
            'Appraisal %s - %s',
            $this->getNotificationType(),
            $this->appraisal->user->name
        );
    }

    /**
     * Get the notification type for subject line.
     */
    abstract protected function getNotificationType(): string;

    /**
     * Get the action URL for the notification.
     */
    protected function getActionUrl(): string
    {
        $baseUrl = config('app.url');
        
        switch ($this->appraisal->status) {
            case 'submitted':
                return "{$baseUrl}/appraisals/{$this->appraisal->id}/manager-review";
            case 'manager_reviewed':
                return "{$baseUrl}/appraisals/{$this->appraisal->id}/hr-review";
            case 'hr_reviewed':
                return "{$baseUrl}/appraisals/{$this->appraisal->id}/ceo-review";
            case 'completed':
                return "{$baseUrl}/appraisals/{$this->appraisal->id}/view";
            default:
                return "{$baseUrl}/appraisals/{$this->appraisal->id}";
        }
    }

    /**
     * Get the action button text.
     */
    protected function getActionText(): string
    {
        switch ($this->appraisal->status) {
            case 'submitted':
                return 'Review Appraisal';
            case 'manager_reviewed':
                return 'HR Review';
            case 'hr_reviewed':
                return 'CEO Review';
            case 'completed':
                return 'View Appraisal';
            default:
                return 'View Appraisal';
        }
    }

    /**
     * Get common email greeting.
     */
    protected function getGreeting(object $notifiable): string
    {
        return "Hello {$notifiable->name},";
    }

    /**
     * Get common email footer lines.
     */
    protected function getFooterLines(): array
    {
        return [
            'If you have any questions about this appraisal, please contact HR.',
            'Thank you for using the mNotify Appraisal System.'
        ];
    }



    /**
     * Determine the time at which the job should timeout.
     */
    public function retryUntil(): \DateTime
    {
        return now()->addMinutes(30);
    }

    /**
     * Calculate the number of seconds to wait before retrying the job.
     */
    public function backoff(): array
    {
        return [30, 60, 180]; // 30 seconds, 1 minute, 3 minutes
    }

    /**
     * Create email log entry for tracking.
     */
    protected function createEmailLog(object $notifiable): void
    {
        try {
            $this->emailLog = EmailLog::create([
                'user_id' => $notifiable->id,
                'appraisal_id' => $this->appraisal->id,
                'notification_type' => class_basename(static::class),
                'email_address' => $notifiable->email,
                'status' => 'pending',
                'retry_count' => 0,
            ]);

            Log::info('Email log created', [
                'email_log_id' => $this->emailLog->id,
                'notification_type' => class_basename(static::class),
                'recipient_email' => $notifiable->email,
                'appraisal_id' => $this->appraisal->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create email log', [
                'notification_type' => class_basename(static::class),
                'recipient_email' => $notifiable->email,
                'appraisal_id' => $this->appraisal->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Mark email as sent in the log.
     */
    protected function markEmailAsSent(): void
    {
        if ($this->emailLog) {
            try {
                $this->emailLog->markAsSent();
                
                Log::info('Email marked as sent', [
                    'email_log_id' => $this->emailLog->id,
                    'notification_type' => class_basename(static::class),
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to mark email as sent', [
                    'email_log_id' => $this->emailLog->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Mark email as failed in the log.
     */
    protected function markEmailAsFailed(?string $errorMessage = null): void
    {
        if ($this->emailLog) {
            try {
                $this->emailLog->markAsFailed($errorMessage);
                
                Log::warning('Email marked as failed', [
                    'email_log_id' => $this->emailLog->id,
                    'notification_type' => class_basename(static::class),
                    'error_message' => $errorMessage,
                    'retry_count' => $this->emailLog->retry_count,
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to mark email as failed', [
                    'email_log_id' => $this->emailLog->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Handle successful email sending.
     */
    public function sent(object $notifiable, string $channel): void
    {
        if ($channel === 'mail') {
            $this->markEmailAsSent();
        }
    }

    /**
     * Handle notification failure with enhanced error tracking.
     */
    public function failed(\Throwable $exception): void
    {
        $errorMessage = $exception->getMessage();
        
        // Mark email as failed in the log
        $this->markEmailAsFailed($errorMessage);
        
        // Log detailed error information
        Log::error('Email notification failed', [
            'notification_class' => static::class,
            'appraisal_id' => $this->appraisal->id,
            'recipient_id' => $this->recipient?->id,
            'email_log_id' => $this->emailLog?->id,
            'error' => $errorMessage,
            'trace' => $exception->getTraceAsString(),
            'retry_count' => $this->emailLog?->retry_count ?? 0,
        ]);

        // Check if we should retry or alert administrators
        if ($this->emailLog && !$this->emailLog->canRetry()) {
            $this->alertAdministrators($errorMessage);
        }
    }

    /**
     * Alert administrators about persistent email failures.
     */
    protected function alertAdministrators(string $errorMessage): void
    {
        try {
            // Find HR users to alert
            $hrUsers = User::where('role', 'hr')->get();
            
            foreach ($hrUsers as $hrUser) {
                Log::critical('Email delivery failed after maximum retries', [
                    'notification_class' => static::class,
                    'appraisal_id' => $this->appraisal->id,
                    'failed_recipient_email' => $this->emailLog->email_address,
                    'error_message' => $errorMessage,
                    'retry_count' => $this->emailLog->retry_count,
                    'hr_user_notified' => $hrUser->email,
                ]);
                
                // Create in-app notification for HR
                \App\Models\Notification::create([
                    'user_id' => $hrUser->id,
                    'title' => 'Email Delivery Failure Alert',
                    'message' => "Email notification failed to deliver after multiple attempts. Recipient: {$this->emailLog->email_address}, Error: {$errorMessage}",
                    'type' => 'email_failure',
                    'is_read' => false,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to alert administrators about email failure', [
                'error' => $e->getMessage(),
                'original_email_error' => $errorMessage,
            ]);
        }
    }

    /**
     * Get retry delay based on attempt count.
     */
    public function retryDelay(): int
    {
        $retryCount = $this->emailLog?->retry_count ?? 0;
        
        // Exponential backoff: 30s, 2min, 8min
        return match($retryCount) {
            0 => 30,
            1 => 120,
            2 => 480,
            default => 900, // 15 minutes for any additional retries
        };
    }
}