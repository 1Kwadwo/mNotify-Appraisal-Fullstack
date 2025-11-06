<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\EmailLog;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EmailLogTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $appraisal;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->appraisal = Appraisal::factory()->create(['user_id' => $this->user->id]);
    }

    public function test_email_log_belongs_to_user()
    {
        $emailLog = EmailLog::factory()->create([
            'user_id' => $this->user->id,
            'appraisal_id' => $this->appraisal->id
        ]);
        
        $this->assertInstanceOf(User::class, $emailLog->user);
        $this->assertEquals($this->user->id, $emailLog->user->id);
    }

    public function test_email_log_belongs_to_appraisal()
    {
        $emailLog = EmailLog::factory()->create([
            'user_id' => $this->user->id,
            'appraisal_id' => $this->appraisal->id
        ]);
        
        $this->assertInstanceOf(Appraisal::class, $emailLog->appraisal);
        $this->assertEquals($this->appraisal->id, $emailLog->appraisal->id);
    }

    public function test_failed_scope()
    {
        EmailLog::factory()->create(['status' => 'failed']);
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'failed']);
        
        $failedEmails = EmailLog::failed()->get();
        
        $this->assertCount(2, $failedEmails);
        $failedEmails->each(function ($email) {
            $this->assertEquals('failed', $email->status);
        });
    }

    public function test_sent_scope()
    {
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'failed']);
        EmailLog::factory()->create(['status' => 'sent']);
        
        $sentEmails = EmailLog::sent()->get();
        
        $this->assertCount(2, $sentEmails);
        $sentEmails->each(function ($email) {
            $this->assertEquals('sent', $email->status);
        });
    }

    public function test_delivered_scope()
    {
        EmailLog::factory()->create(['status' => 'delivered']);
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'delivered']);
        
        $deliveredEmails = EmailLog::delivered()->get();
        
        $this->assertCount(2, $deliveredEmails);
        $deliveredEmails->each(function ($email) {
            $this->assertEquals('delivered', $email->status);
        });
    }

    public function test_pending_scope()
    {
        EmailLog::factory()->create(['status' => 'pending']);
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'pending']);
        
        $pendingEmails = EmailLog::pending()->get();
        
        $this->assertCount(2, $pendingEmails);
        $pendingEmails->each(function ($email) {
            $this->assertEquals('pending', $email->status);
        });
    }

    public function test_by_notification_type_scope()
    {
        EmailLog::factory()->create(['notification_type' => 'AppraisalSubmittedNotification']);
        EmailLog::factory()->create(['notification_type' => 'ManagerReviewRequiredNotification']);
        EmailLog::factory()->create(['notification_type' => 'AppraisalSubmittedNotification']);
        
        $submittedNotifications = EmailLog::byNotificationType('AppraisalSubmittedNotification')->get();
        
        $this->assertCount(2, $submittedNotifications);
        $submittedNotifications->each(function ($email) {
            $this->assertEquals('AppraisalSubmittedNotification', $email->notification_type);
        });
    }

    public function test_can_retry_returns_true_for_failed_email_with_low_retry_count()
    {
        $emailLog = EmailLog::factory()->create([
            'status' => 'failed',
            'retry_count' => 2
        ]);
        
        $this->assertTrue($emailLog->canRetry());
    }

    public function test_can_retry_returns_false_for_failed_email_with_max_retry_count()
    {
        $emailLog = EmailLog::factory()->create([
            'status' => 'failed',
            'retry_count' => 3
        ]);
        
        $this->assertFalse($emailLog->canRetry());
    }

    public function test_can_retry_returns_false_for_sent_email()
    {
        $emailLog = EmailLog::factory()->create([
            'status' => 'sent',
            'retry_count' => 1
        ]);
        
        $this->assertFalse($emailLog->canRetry());
    }

    public function test_mark_as_sent_updates_status_and_timestamp()
    {
        $emailLog = EmailLog::factory()->create([
            'status' => 'pending',
            'sent_at' => null
        ]);
        
        $emailLog->markAsSent();
        
        $this->assertEquals('sent', $emailLog->fresh()->status);
        $this->assertNotNull($emailLog->fresh()->sent_at);
    }

    public function test_mark_as_delivered_updates_status_and_timestamp()
    {
        $emailLog = EmailLog::factory()->create([
            'status' => 'sent',
            'delivered_at' => null
        ]);
        
        $emailLog->markAsDelivered();
        
        $this->assertEquals('delivered', $emailLog->fresh()->status);
        $this->assertNotNull($emailLog->fresh()->delivered_at);
    }

    public function test_mark_as_failed_updates_status_timestamp_and_retry_count()
    {
        $emailLog = EmailLog::factory()->create([
            'status' => 'pending',
            'failed_at' => null,
            'retry_count' => 0,
            'error_message' => null
        ]);
        
        $errorMessage = 'SMTP connection failed';
        $emailLog->markAsFailed($errorMessage);
        
        $fresh = $emailLog->fresh();
        $this->assertEquals('failed', $fresh->status);
        $this->assertNotNull($fresh->failed_at);
        $this->assertEquals(1, $fresh->retry_count);
        $this->assertEquals($errorMessage, $fresh->error_message);
    }

    public function test_get_delivery_stats_returns_correct_statistics()
    {
        // Create email logs with different statuses
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'delivered']);
        EmailLog::factory()->create(['status' => 'delivered']);
        EmailLog::factory()->create(['status' => 'delivered']);
        EmailLog::factory()->create(['status' => 'failed']);
        EmailLog::factory()->create(['status' => 'pending']);
        
        $stats = EmailLog::getDeliveryStats();
        
        $this->assertEquals(7, $stats['total']);
        $this->assertEquals(2, $stats['sent']);
        $this->assertEquals(3, $stats['delivered']);
        $this->assertEquals(1, $stats['failed']);
        $this->assertEquals(1, $stats['pending']);
        $this->assertEquals(42.86, $stats['success_rate']); // 3/7 * 100
        $this->assertEquals(14.29, $stats['failure_rate']); // 1/7 * 100
    }

    public function test_get_delivery_stats_handles_empty_database()
    {
        $stats = EmailLog::getDeliveryStats();
        
        $this->assertEquals(0, $stats['total']);
        $this->assertEquals(0, $stats['sent']);
        $this->assertEquals(0, $stats['delivered']);
        $this->assertEquals(0, $stats['failed']);
        $this->assertEquals(0, $stats['pending']);
        $this->assertEquals(0, $stats['success_rate']);
        $this->assertEquals(0, $stats['failure_rate']);
    }

    public function test_email_log_casts_datetime_fields()
    {
        $emailLog = EmailLog::factory()->create([
            'sent_at' => '2024-01-01 12:00:00',
            'delivered_at' => '2024-01-01 12:05:00',
            'failed_at' => null
        ]);
        
        $this->assertInstanceOf(\Carbon\Carbon::class, $emailLog->sent_at);
        $this->assertInstanceOf(\Carbon\Carbon::class, $emailLog->delivered_at);
        $this->assertNull($emailLog->failed_at);
    }

    public function test_email_log_casts_retry_count_as_integer()
    {
        $emailLog = EmailLog::factory()->create(['retry_count' => '2']);
        
        $this->assertIsInt($emailLog->retry_count);
        $this->assertEquals(2, $emailLog->retry_count);
    }
}