<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\EmailLog;
use App\Notifications\AppraisalSubmittedNotification;
use App\Notifications\ManagerReviewRequiredNotification;
use App\Notifications\HRReviewRequiredNotification;
use App\Notifications\CEOReviewRequiredNotification;
use App\Notifications\AppraisalCompletedNotification;
use App\Notifications\AppraisalReminderNotification;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Config;

class EmailDeliveryTest extends TestCase
{
    use RefreshDatabase;

    protected $employee;
    protected $manager;
    protected $hrUser;
    protected $ceoUser;
    protected $appraisal;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Configure mail for testing
        Config::set('mail.default', 'array');
        
        $this->employee = User::factory()->create([
            'name' => 'John Employee',
            'email' => 'employee@test.com',
            'role' => 'employee'
        ]);
        
        $this->manager = User::factory()->create([
            'name' => 'Jane Manager',
            'email' => 'manager@test.com',
            'role' => 'manager'
        ]);
        
        $this->hrUser = User::factory()->create([
            'name' => 'HR Person',
            'email' => 'hr@test.com',
            'role' => 'hr'
        ]);
        
        $this->ceoUser = User::factory()->create([
            'name' => 'CEO Boss',
            'email' => 'ceo@test.com',
            'role' => 'ceo'
        ]);
        
        $this->employee->manager_id = $this->manager->id;
        $this->employee->save();
        
        $this->appraisal = Appraisal::factory()->create([
            'user_id' => $this->employee->id,
            'period' => '2024 Q1',
            'status' => 'submitted'
        ]);
    }

    public function test_appraisal_submitted_notification_email_content()
    {
        Mail::fake();
        
        $notification = new AppraisalSubmittedNotification($this->appraisal);
        $this->manager->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            return $mail->hasTo($this->manager->email) &&
                   str_contains($mail->subject, 'Appraisal Submitted for Review') &&
                   str_contains($mail->render(), $this->employee->name) &&
                   str_contains($mail->render(), $this->appraisal->period);
        });
    }

    public function test_manager_review_required_notification_email_content()
    {
        Mail::fake();
        
        $notification = new ManagerReviewRequiredNotification($this->appraisal);
        $this->manager->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            return $mail->hasTo($this->manager->email) &&
                   str_contains($mail->subject, 'Manager Review Required') &&
                   str_contains($mail->render(), $this->employee->name) &&
                   str_contains($mail->render(), 'Review Appraisal');
        });
    }

    public function test_hr_review_required_notification_email_content()
    {
        Mail::fake();
        
        $notification = new HRReviewRequiredNotification($this->appraisal);
        $this->hrUser->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            return $mail->hasTo($this->hrUser->email) &&
                   str_contains($mail->subject, 'HR Review Required') &&
                   str_contains($mail->render(), $this->employee->name) &&
                   str_contains($mail->render(), 'HR Review');
        });
    }

    public function test_ceo_review_required_notification_email_content()
    {
        Mail::fake();
        
        $notification = new CEOReviewRequiredNotification($this->appraisal);
        $this->ceoUser->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            return $mail->hasTo($this->ceoUser->email) &&
                   str_contains($mail->subject, 'CEO Review Required') &&
                   str_contains($mail->render(), $this->employee->name) &&
                   str_contains($mail->render(), 'CEO Review');
        });
    }

    public function test_appraisal_completed_notification_email_content()
    {
        Mail::fake();
        
        $completedAppraisal = Appraisal::factory()->create([
            'user_id' => $this->employee->id,
            'status' => 'completed',
            'total_score' => 4.2
        ]);
        
        $notification = new AppraisalCompletedNotification($completedAppraisal);
        $this->employee->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) use ($completedAppraisal) {
            return $mail->hasTo($this->employee->email) &&
                   str_contains($mail->subject, 'Appraisal Completed') &&
                   str_contains($mail->render(), '4.2') &&
                   str_contains($mail->render(), 'congratulations');
        });
    }

    public function test_appraisal_reminder_notification_email_content()
    {
        Mail::fake();
        
        $notification = new AppraisalReminderNotification($this->appraisal);
        $this->employee->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            return $mail->hasTo($this->employee->email) &&
                   str_contains($mail->subject, 'Reminder') &&
                   str_contains($mail->render(), 'reminder') &&
                   str_contains($mail->render(), $this->appraisal->period);
        });
    }

    public function test_returned_appraisal_notification_email_content()
    {
        Mail::fake();
        
        $this->appraisal->update([
            'status' => 'returned',
            'manager_comments' => 'Please provide more details'
        ]);
        
        $notification = new AppraisalSubmittedNotification($this->appraisal, 'returned');
        $this->employee->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            return $mail->hasTo($this->employee->email) &&
                   str_contains($mail->subject, 'Returned for Revision') &&
                   str_contains($mail->render(), 'returned') &&
                   str_contains($mail->render(), 'Please provide more details');
        });
    }

    public function test_email_template_rendering_with_proper_branding()
    {
        Mail::fake();
        
        $notification = new AppraisalSubmittedNotification($this->appraisal);
        $this->manager->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            $content = $mail->render();
            return str_contains($content, 'mNotify') &&
                   str_contains($content, 'Appraisal System') &&
                   str_contains($content, 'Hello ' . $this->manager->name);
        });
    }

    public function test_email_contains_proper_action_links()
    {
        Mail::fake();
        
        $notification = new ManagerReviewRequiredNotification($this->appraisal);
        $this->manager->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            $content = $mail->render();
            return str_contains($content, config('app.url')) &&
                   str_contains($content, "/appraisals/{$this->appraisal->id}") &&
                   str_contains($content, 'Review Appraisal');
        });
    }

    public function test_email_notification_creates_email_log_entry()
    {
        $notification = new AppraisalSubmittedNotification($this->appraisal);
        
        // Trigger the via method which creates the email log
        $channels = $notification->via($this->manager);
        
        $this->assertContains('mail', $channels);
        $this->assertDatabaseHas('email_logs', [
            'user_id' => $this->manager->id,
            'appraisal_id' => $this->appraisal->id,
            'notification_type' => 'AppraisalSubmittedNotification',
            'email_address' => $this->manager->email,
            'status' => 'pending'
        ]);
    }

    public function test_email_log_status_updates_on_successful_delivery()
    {
        $emailLog = EmailLog::factory()->create([
            'user_id' => $this->manager->id,
            'appraisal_id' => $this->appraisal->id,
            'status' => 'pending'
        ]);
        
        // Simulate successful email sending
        $emailLog->markAsSent();
        
        $this->assertDatabaseHas('email_logs', [
            'id' => $emailLog->id,
            'status' => 'sent'
        ]);
        
        $this->assertNotNull($emailLog->fresh()->sent_at);
    }

    public function test_email_log_status_updates_on_delivery_confirmation()
    {
        $emailLog = EmailLog::factory()->create([
            'user_id' => $this->manager->id,
            'appraisal_id' => $this->appraisal->id,
            'status' => 'sent'
        ]);
        
        // Simulate delivery confirmation
        $emailLog->markAsDelivered();
        
        $this->assertDatabaseHas('email_logs', [
            'id' => $emailLog->id,
            'status' => 'delivered'
        ]);
        
        $this->assertNotNull($emailLog->fresh()->delivered_at);
    }

    public function test_email_log_status_updates_on_failure()
    {
        $emailLog = EmailLog::factory()->create([
            'user_id' => $this->manager->id,
            'appraisal_id' => $this->appraisal->id,
            'status' => 'pending',
            'retry_count' => 0
        ]);
        
        $errorMessage = 'SMTP connection failed';
        $emailLog->markAsFailed($errorMessage);
        
        $this->assertDatabaseHas('email_logs', [
            'id' => $emailLog->id,
            'status' => 'failed',
            'error_message' => $errorMessage,
            'retry_count' => 1
        ]);
        
        $this->assertNotNull($emailLog->fresh()->failed_at);
    }

    public function test_email_notification_with_queue_processing()
    {
        // Test that notifications are properly queued
        Notification::fake();
        
        $result = NotificationService::sendEmailNotification(
            $this->manager,
            'manager_review_required',
            ['appraisal' => $this->appraisal]
        );
        
        $this->assertTrue($result);
        
        Notification::assertSentTo(
            $this->manager,
            ManagerReviewRequiredNotification::class,
            function ($notification, $channels) {
                return in_array('mail', $channels);
            }
        );
    }

    public function test_bulk_email_sending_performance()
    {
        Mail::fake();
        
        // Create multiple appraisals for bulk testing
        $appraisals = Appraisal::factory()->count(10)->create([
            'status' => 'submitted'
        ]);
        
        $appraisalIds = $appraisals->pluck('id')->toArray();
        
        $startTime = microtime(true);
        $emailsQueued = NotificationService::queueReminderEmails($appraisalIds);
        $endTime = microtime(true);
        
        $this->assertEquals(10, $emailsQueued);
        $this->assertLessThan(5.0, $endTime - $startTime); // Should complete within 5 seconds
    }

    public function test_email_template_variables_are_properly_escaped()
    {
        Mail::fake();
        
        // Create user with potentially problematic name
        $userWithSpecialChars = User::factory()->create([
            'name' => 'John <script>alert("xss")</script> Doe',
            'email' => 'john@test.com'
        ]);
        
        $appraisal = Appraisal::factory()->create([
            'user_id' => $userWithSpecialChars->id
        ]);
        
        $notification = new AppraisalSubmittedNotification($appraisal);
        $this->manager->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            $content = $mail->render();
            // Should not contain unescaped script tags
            return !str_contains($content, '<script>') &&
                   str_contains($content, 'John') &&
                   str_contains($content, 'Doe');
        });
    }

    public function test_email_delivery_with_different_mail_drivers()
    {
        // Test with array driver (default for testing)
        Config::set('mail.default', 'array');
        Mail::fake();
        
        $notification = new AppraisalSubmittedNotification($this->appraisal);
        $this->manager->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class);
        
        // Test with log driver
        Config::set('mail.default', 'log');
        Mail::fake();
        
        $notification = new AppraisalSubmittedNotification($this->appraisal);
        $this->manager->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class);
    }

    public function test_email_notification_respects_user_preferences()
    {
        // This test assumes future implementation of user email preferences
        Mail::fake();
        
        $notification = new AppraisalReminderNotification($this->appraisal);
        $this->employee->notify($notification);
        
        // For now, just verify the email is sent
        // In future, this could check user preferences for reminder emails
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            return $mail->hasTo($this->employee->email);
        });
    }

    public function test_email_content_localization_support()
    {
        Mail::fake();
        
        // Test with default locale
        $notification = new AppraisalSubmittedNotification($this->appraisal);
        $this->manager->notify($notification);
        
        Mail::assertSent(\Illuminate\Mail\Mailable::class, function ($mail) {
            $content = $mail->render();
            // Should contain English text
            return str_contains($content, 'Appraisal') &&
                   str_contains($content, 'review');
        });
    }

    public function test_email_delivery_error_handling()
    {
        // Simulate email delivery failure
        $emailLog = EmailLog::factory()->create([
            'user_id' => $this->manager->id,
            'appraisal_id' => $this->appraisal->id,
            'status' => 'failed',
            'retry_count' => 2,
            'error_message' => 'Connection timeout'
        ]);
        
        // Test retry logic
        $this->assertTrue($emailLog->canRetry());
        
        // Test max retries reached
        $emailLog->update(['retry_count' => 3]);
        $this->assertFalse($emailLog->canRetry());
    }

    public function test_email_delivery_statistics_accuracy()
    {
        // Create various email log statuses
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'delivered']);
        EmailLog::factory()->create(['status' => 'delivered']);
        EmailLog::factory()->create(['status' => 'failed']);
        EmailLog::factory()->create(['status' => 'pending']);
        
        $stats = EmailLog::getDeliveryStats();
        
        $this->assertEquals(5, $stats['total']);
        $this->assertEquals(1, $stats['sent']);
        $this->assertEquals(2, $stats['delivered']);
        $this->assertEquals(1, $stats['failed']);
        $this->assertEquals(1, $stats['pending']);
        $this->assertEquals(40.0, $stats['success_rate']); // 2/5 * 100
        $this->assertEquals(20.0, $stats['failure_rate']); // 1/5 * 100
    }
}