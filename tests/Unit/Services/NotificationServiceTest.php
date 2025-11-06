<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\EmailLog;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

class NotificationServiceTest extends TestCase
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
        
        $this->employee = User::factory()->create([
            'role' => 'employee',
            'email' => 'employee@test.com'
        ]);
        
        $this->manager = User::factory()->create([
            'role' => 'manager',
            'email' => 'manager@test.com'
        ]);
        
        $this->hrUser = User::factory()->create([
            'role' => 'hr',
            'email' => 'hr@test.com'
        ]);
        
        $this->ceoUser = User::factory()->create([
            'role' => 'ceo',
            'email' => 'ceo@test.com'
        ]);
        
        $this->employee->manager_id = $this->manager->id;
        $this->employee->save();
        
        $this->appraisal = Appraisal::factory()->create([
            'user_id' => $this->employee->id,
            'status' => 'submitted'
        ]);
    }

    public function test_send_email_notification_with_valid_type()
    {
        Notification::fake();
        
        $result = NotificationService::sendEmailNotification(
            $this->manager,
            'manager_review_required',
            ['appraisal' => $this->appraisal]
        );
        
        $this->assertTrue($result);
        
        Notification::assertSentTo(
            $this->manager,
            \App\Notifications\ManagerReviewRequiredNotification::class
        );
    }

    public function test_send_email_notification_with_invalid_type()
    {
        Notification::fake();
        
        $result = NotificationService::sendEmailNotification(
            $this->manager,
            'invalid_notification_type',
            ['appraisal' => $this->appraisal]
        );
        
        $this->assertFalse($result);
        
        Notification::assertNothingSent();
    }

    public function test_send_appraisal_email_update_for_submitted_status()
    {
        Notification::fake();
        
        $emailsSent = NotificationService::sendAppraisalEmailUpdate($this->appraisal, 'submitted');
        
        $this->assertGreaterThan(0, $emailsSent);
        
        // Should send to employee (confirmation) and manager (review request)
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\AppraisalSubmittedNotification::class
        );
        
        Notification::assertSentTo(
            $this->manager,
            \App\Notifications\ManagerReviewRequiredNotification::class
        );
    }

    public function test_send_appraisal_email_update_for_manager_completed()
    {
        Notification::fake();
        
        $emailsSent = NotificationService::sendAppraisalEmailUpdate($this->appraisal, 'manager_completed');
        
        $this->assertGreaterThan(0, $emailsSent);
        
        // Should send to HR for review
        Notification::assertSentTo(
            $this->hrUser,
            \App\Notifications\HRReviewRequiredNotification::class
        );
    }

    public function test_send_appraisal_email_update_for_completion()
    {
        Notification::fake();
        
        $emailsSent = NotificationService::sendAppraisalEmailUpdate($this->appraisal, 'hr_completed');
        
        $this->assertGreaterThan(0, $emailsSent);
        
        // Should send completion notification to employee and HR
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\AppraisalCompletedNotification::class
        );
        
        Notification::assertSentTo(
            $this->hrUser,
            \App\Notifications\AppraisalCompletedNotification::class
        );
    }

    public function test_queue_reminder_emails_for_draft_status()
    {
        Notification::fake();
        
        $draftAppraisal = Appraisal::factory()->create([
            'user_id' => $this->employee->id,
            'status' => 'draft'
        ]);
        
        $emailsQueued = NotificationService::queueReminderEmails([$draftAppraisal->id]);
        
        $this->assertEquals(1, $emailsQueued);
        
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\AppraisalReminderNotification::class
        );
    }

    public function test_queue_reminder_emails_for_submitted_status()
    {
        Notification::fake();
        
        $emailsQueued = NotificationService::queueReminderEmails([$this->appraisal->id]);
        
        $this->assertEquals(1, $emailsQueued);
        
        Notification::assertSentTo(
            $this->manager,
            \App\Notifications\AppraisalReminderNotification::class
        );
    }

    public function test_queue_reminder_emails_for_ceo_review_status()
    {
        Notification::fake();
        
        $ceoReviewAppraisal = Appraisal::factory()->create([
            'user_id' => $this->employee->id,
            'status' => 'ceo_review'
        ]);
        
        $emailsQueued = NotificationService::queueReminderEmails([$ceoReviewAppraisal->id]);
        
        $this->assertEquals(1, $emailsQueued);
        
        Notification::assertSentTo(
            $this->ceoUser,
            \App\Notifications\AppraisalReminderNotification::class
        );
    }

    public function test_queue_reminder_emails_for_hr_review_status()
    {
        Notification::fake();
        
        $hrReviewAppraisal = Appraisal::factory()->create([
            'user_id' => $this->employee->id,
            'status' => 'hr_review'
        ]);
        
        $emailsQueued = NotificationService::queueReminderEmails([$hrReviewAppraisal->id]);
        
        $this->assertEquals(1, $emailsQueued);
        
        Notification::assertSentTo(
            $this->hrUser,
            \App\Notifications\AppraisalReminderNotification::class
        );
    }

    public function test_send_manager_aware_notification_with_manager()
    {
        Notification::fake();
        
        $result = NotificationService::sendManagerAwareNotification($this->appraisal);
        
        $this->assertTrue($result);
        
        Notification::assertSentTo(
            $this->manager,
            \App\Notifications\ManagerReviewRequiredNotification::class
        );
    }

    public function test_send_manager_aware_notification_without_manager()
    {
        Notification::fake();
        
        // Remove manager assignment
        $this->employee->manager_id = null;
        $this->employee->save();
        
        $result = NotificationService::sendManagerAwareNotification($this->appraisal);
        
        $this->assertTrue($result);
        
        // Should escalate to CEO
        Notification::assertSentTo(
            $this->ceoUser,
            \App\Notifications\CEOReviewRequiredNotification::class
        );
    }

    public function test_send_manager_aware_notification_with_ceo_as_manager()
    {
        Notification::fake();
        
        // Assign CEO as manager
        $this->employee->manager_id = $this->ceoUser->id;
        $this->employee->save();
        
        $result = NotificationService::sendManagerAwareNotification($this->appraisal);
        
        $this->assertTrue($result);
        
        Notification::assertSentTo(
            $this->ceoUser,
            \App\Notifications\CEOReviewRequiredNotification::class
        );
    }

    public function test_get_email_delivery_stats()
    {
        // Create some email logs
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'delivered']);
        EmailLog::factory()->create(['status' => 'failed']);
        EmailLog::factory()->create(['status' => 'pending']);
        
        $stats = NotificationService::getEmailDeliveryStats();
        
        $this->assertArrayHasKey('total', $stats);
        $this->assertArrayHasKey('sent', $stats);
        $this->assertArrayHasKey('delivered', $stats);
        $this->assertArrayHasKey('failed', $stats);
        $this->assertArrayHasKey('pending', $stats);
        $this->assertArrayHasKey('success_rate', $stats);
        $this->assertArrayHasKey('failure_rate', $stats);
        
        $this->assertEquals(4, $stats['total']);
        $this->assertEquals(1, $stats['sent']);
        $this->assertEquals(1, $stats['delivered']);
        $this->assertEquals(1, $stats['failed']);
        $this->assertEquals(1, $stats['pending']);
    }

    public function test_get_retryable_failed_emails()
    {
        // Create failed emails with different retry counts
        EmailLog::factory()->create([
            'status' => 'failed',
            'retry_count' => 1,
            'user_id' => $this->employee->id,
            'appraisal_id' => $this->appraisal->id
        ]);
        
        EmailLog::factory()->create([
            'status' => 'failed',
            'retry_count' => 3, // Max retries reached
            'user_id' => $this->employee->id,
            'appraisal_id' => $this->appraisal->id
        ]);
        
        $retryableEmails = NotificationService::getRetryableFailedEmails();
        
        $this->assertCount(1, $retryableEmails);
        $this->assertEquals(1, $retryableEmails->first()->retry_count);
    }

    public function test_send_test_email_notification()
    {
        Notification::fake();
        
        $result = NotificationService::sendTestEmailNotification($this->employee, $this->appraisal);
        
        $this->assertTrue($result);
        
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\AppraisalSubmittedNotification::class
        );
    }

    public function test_get_appraisal_email_logs()
    {
        // Create email logs for the appraisal
        EmailLog::factory()->create([
            'appraisal_id' => $this->appraisal->id,
            'user_id' => $this->employee->id
        ]);
        
        EmailLog::factory()->create([
            'appraisal_id' => $this->appraisal->id,
            'user_id' => $this->manager->id
        ]);
        
        // Create email log for different appraisal
        $otherAppraisal = Appraisal::factory()->create();
        EmailLog::factory()->create([
            'appraisal_id' => $otherAppraisal->id,
            'user_id' => $this->employee->id
        ]);
        
        $logs = NotificationService::getAppraisalEmailLogs($this->appraisal->id);
        
        $this->assertCount(2, $logs);
        $logs->each(function ($log) {
            $this->assertEquals($this->appraisal->id, $log->appraisal_id);
        });
    }

    public function test_get_user_email_logs()
    {
        // Create email logs for the user
        EmailLog::factory()->count(3)->create([
            'user_id' => $this->employee->id
        ]);
        
        // Create email logs for different user
        EmailLog::factory()->create([
            'user_id' => $this->manager->id
        ]);
        
        $logs = NotificationService::getUserEmailLogs($this->employee->id);
        
        $this->assertCount(3, $logs);
        $logs->each(function ($log) {
            $this->assertEquals($this->employee->id, $log->user_id);
        });
    }
}