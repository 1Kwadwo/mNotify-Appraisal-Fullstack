<?php

namespace Tests\Unit\Notifications;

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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

class AppraisalEmailNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $appraisal;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'employee'
        ]);
        
        $this->appraisal = Appraisal::factory()->submitted()->create([
            'user_id' => $this->user->id
        ]);
    }

    public function test_appraisal_submitted_notification_creates_email_log()
    {
        $notification = new AppraisalSubmittedNotification($this->appraisal);
        
        // Test that via() method includes mail and database channels
        $channels = $notification->via($this->user);
        
        $this->assertContains('mail', $channels);
        $this->assertContains('database', $channels);
        
        // Check that email log was created
        $this->assertDatabaseHas('email_logs', [
            'user_id' => $this->user->id,
            'appraisal_id' => $this->appraisal->id,
            'notification_type' => 'AppraisalSubmittedNotification',
            'email_address' => $this->user->email,
            'status' => 'pending'
        ]);
    }

    public function test_appraisal_submitted_notification_mail_content()
    {
        $notification = new AppraisalSubmittedNotification($this->appraisal);
        $mailMessage = $notification->toMail($this->user);
        
        $this->assertStringContainsString('Appraisal Submitted for Review', $mailMessage->subject);
        $this->assertStringContainsString($this->appraisal->user->name, $mailMessage->introLines[0]);
        $this->assertStringContainsString($this->appraisal->user->name, $mailMessage->introLines[2]);
    }

    public function test_manager_review_required_notification_content()
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $notification = new ManagerReviewRequiredNotification($this->appraisal);
        $mailMessage = $notification->toMail($manager);
        
        $this->assertStringContainsString('Manager Review Required', $mailMessage->subject);
        $this->assertStringContainsString($this->appraisal->user->name, $mailMessage->introLines[0]);
    }

    public function test_hr_review_required_notification_content()
    {
        $hrUser = User::factory()->create(['role' => 'hr']);
        $notification = new HRReviewRequiredNotification($this->appraisal);
        $mailMessage = $notification->toMail($hrUser);
        
        $this->assertStringContainsString('HR Review Required', $mailMessage->subject);
        $this->assertStringContainsString($this->appraisal->user->name, $mailMessage->introLines[0]);
    }

    public function test_ceo_review_required_notification_content()
    {
        $ceoUser = User::factory()->create(['role' => 'ceo']);
        $notification = new CEOReviewRequiredNotification($this->appraisal);
        $mailMessage = $notification->toMail($ceoUser);
        
        $this->assertStringContainsString('CEO Review Required', $mailMessage->subject);
        $this->assertStringContainsString($this->appraisal->user->name, $mailMessage->introLines[0]);
    }

    public function test_appraisal_completed_notification_content()
    {
        $completedAppraisal = Appraisal::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'completed',
            'total_score' => 4.2
        ]);
        
        $notification = new AppraisalCompletedNotification($completedAppraisal);
        $mailMessage = $notification->toMail($this->user);
        
        $this->assertStringContainsString('Appraisal Completed', $mailMessage->subject);
        $this->assertStringContainsString('4.2', $mailMessage->introLines[0]);
    }

    public function test_appraisal_reminder_notification_content()
    {
        $notification = new AppraisalReminderNotification($this->appraisal);
        $mailMessage = $notification->toMail($this->user);
        
        $this->assertStringContainsString('Reminder', $mailMessage->subject);
        $this->assertStringContainsString('reminder', strtolower($mailMessage->introLines[0]));
    }

    public function test_notification_to_array_structure()
    {
        $notification = new AppraisalSubmittedNotification($this->appraisal);
        $array = $notification->toArray($this->user);
        
        $this->assertArrayHasKey('appraisal_id', $array);
        $this->assertArrayHasKey('employee_name', $array);
        $this->assertArrayHasKey('employee_email', $array);
        $this->assertArrayHasKey('status', $array);
        $this->assertArrayHasKey('notification_type', $array);
        
        $this->assertEquals($this->appraisal->id, $array['appraisal_id']);
        $this->assertEquals($this->user->name, $array['employee_name']);
        $this->assertEquals($this->user->email, $array['employee_email']);
    }

    public function test_notification_action_url_generation()
    {
        $submittedAppraisal = Appraisal::factory()->create(['status' => 'submitted']);
        $notification = new AppraisalSubmittedNotification($submittedAppraisal);
        
        $reflection = new \ReflectionClass($notification);
        $method = $reflection->getMethod('getActionUrl');
        $method->setAccessible(true);
        
        $url = $method->invoke($notification);
        $this->assertStringContainsString("/appraisals/{$submittedAppraisal->id}/manager-review", $url);
    }

    public function test_notification_handles_different_appraisal_statuses()
    {
        $statuses = ['submitted', 'manager_reviewed', 'hr_reviewed', 'completed'];
        
        foreach ($statuses as $status) {
            $appraisal = Appraisal::factory()->create(['status' => $status]);
            $notification = new AppraisalSubmittedNotification($appraisal);
            
            $reflection = new \ReflectionClass($notification);
            $method = $reflection->getMethod('getActionUrl');
            $method->setAccessible(true);
            
            $url = $method->invoke($notification);
            $this->assertNotEmpty($url);
            $this->assertStringContainsString(config('app.url'), $url);
        }
    }

    public function test_returned_appraisal_notification_content()
    {
        $notification = new AppraisalSubmittedNotification($this->appraisal, 'returned');
        $mailMessage = $notification->toMail($this->user);
        
        $this->assertStringContainsString('Returned for Revision', $mailMessage->subject);
        $this->assertStringContainsString('returned', $mailMessage->introLines[0]);
    }
}