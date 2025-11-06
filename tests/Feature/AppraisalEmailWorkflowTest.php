<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\EmailLog;
use App\Services\NotificationService;
use App\Services\AppraisalWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

class AppraisalEmailWorkflowTest extends TestCase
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
            'name' => 'John Employee',
            'email' => 'employee@test.com',
            'role' => 'employee',
            'department' => 'Engineering'
        ]);
        
        $this->manager = User::factory()->create([
            'name' => 'Jane Manager',
            'email' => 'manager@test.com',
            'role' => 'manager',
            'department' => 'Engineering'
        ]);
        
        $this->hrUser = User::factory()->create([
            'name' => 'HR Person',
            'email' => 'hr@test.com',
            'role' => 'hr',
            'department' => 'Human Resources'
        ]);
        
        $this->ceoUser = User::factory()->create([
            'name' => 'CEO Boss',
            'email' => 'ceo@test.com',
            'role' => 'ceo',
            'department' => 'Executive'
        ]);
        
        // Set up manager relationship
        $this->employee->manager_id = $this->manager->id;
        $this->employee->save();
        
        $this->appraisal = Appraisal::factory()->create([
            'user_id' => $this->employee->id,
            'period' => '2024 Q1',
            'status' => 'draft'
        ]);
    }

    public function test_complete_email_workflow_from_submission_to_completion()
    {
        Notification::fake();
        
        // Step 1: Employee submits appraisal
        $this->appraisal->update(['status' => 'submitted', 'submitted_at' => now()]);
        NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'submitted');
        
        // Verify submission emails
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\AppraisalSubmittedNotification::class
        );
        
        Notification::assertSentTo(
            $this->manager,
            \App\Notifications\ManagerReviewRequiredNotification::class
        );
        
        // Step 2: Manager completes review
        $this->appraisal->update([
            'status' => 'hr_review',
            'manager_score' => 4.0,
            'manager_comments' => 'Good performance'
        ]);
        NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'hr_review');
        
        // Verify manager completion emails
        Notification::assertSentTo(
            $this->hrUser,
            \App\Notifications\HRReviewRequiredNotification::class
        );
        
        // Step 3: HR completes review
        $this->appraisal->update([
            'status' => 'completed',
            'hr_score' => 4.2,
            'hr_comments' => 'Excellent work',
            'total_score' => 4.1
        ]);
        NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'completed');
        
        // Verify completion emails
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\AppraisalCompletedNotification::class
        );
        
        Notification::assertSentTo(
            $this->hrUser,
            \App\Notifications\AppraisalCompletedNotification::class
        );
    }

    public function test_email_workflow_with_ceo_review_path()
    {
        Notification::fake();
        
        // Set up CEO as manager
        $this->employee->manager_id = $this->ceoUser->id;
        $this->employee->save();
        
        // Employee submits appraisal
        $this->appraisal->update(['status' => 'submitted', 'submitted_at' => now()]);
        NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'submitted');
        
        // Should send CEO review notification instead of manager
        Notification::assertSentTo(
            $this->ceoUser,
            \App\Notifications\CEOReviewRequiredNotification::class
        );
        
        // CEO completes review
        $this->appraisal->update([
            'status' => 'hr_review',
            'ceo_score' => 4.5,
            'ceo_comments' => 'Outstanding leadership'
        ]);
        NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'hr_review');
        
        // Should notify HR for final review
        Notification::assertSentTo(
            $this->hrUser,
            \App\Notifications\HRReviewRequiredNotification::class
        );
    }

    public function test_email_workflow_without_assigned_manager()
    {
        Notification::fake();
        
        // Remove manager assignment
        $this->employee->manager_id = null;
        $this->employee->save();
        
        // Employee submits appraisal
        $this->appraisal->update(['status' => 'submitted', 'submitted_at' => now()]);
        NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'submitted');
        
        // Should escalate to CEO when no manager assigned
        Notification::assertSentTo(
            $this->ceoUser,
            \App\Notifications\CEOReviewRequiredNotification::class
        );
    }

    public function test_reminder_email_workflow_for_different_statuses()
    {
        Notification::fake();
        
        // Test reminder for draft status
        $this->appraisal->update(['status' => 'draft']);
        NotificationService::sendAppraisalReminder($this->appraisal);
        
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\AppraisalReminderNotification::class
        );
        
        Notification::fake(); // Reset
        
        // Test reminder for submitted status
        $this->appraisal->update(['status' => 'submitted']);
        NotificationService::sendAppraisalReminder($this->appraisal);
        
        Notification::assertSentTo(
            $this->manager,
            \App\Notifications\AppraisalReminderNotification::class
        );
        
        Notification::fake(); // Reset
        
        // Test reminder for CEO review status
        $this->appraisal->update(['status' => 'ceo_review']);
        NotificationService::sendAppraisalReminder($this->appraisal);
        
        Notification::assertSentTo(
            $this->ceoUser,
            \App\Notifications\AppraisalReminderNotification::class
        );
        
        Notification::fake(); // Reset
        
        // Test reminder for HR review status
        $this->appraisal->update(['status' => 'hr_review']);
        NotificationService::sendAppraisalReminder($this->appraisal);
        
        Notification::assertSentTo(
            $this->hrUser,
            \App\Notifications\AppraisalReminderNotification::class
        );
    }

    public function test_bulk_reminder_email_workflow()
    {
        Notification::fake();
        
        // Create multiple appraisals in different states
        $draftAppraisal = Appraisal::factory()->create([
            'user_id' => $this->employee->id,
            'status' => 'draft'
        ]);
        
        $submittedAppraisal = Appraisal::factory()->create([
            'user_id' => User::factory()->create(['manager_id' => $this->manager->id])->id,
            'status' => 'submitted'
        ]);
        
        $hrReviewAppraisal = Appraisal::factory()->create([
            'user_id' => User::factory()->create()->id,
            'status' => 'hr_review'
        ]);
        
        // Send bulk reminders
        $emailsQueued = NotificationService::queueReminderEmails([
            $draftAppraisal->id,
            $submittedAppraisal->id,
            $hrReviewAppraisal->id
        ]);
        
        $this->assertEquals(3, $emailsQueued);
        
        // Verify reminders sent to appropriate recipients
        Notification::assertSentTo(
            $draftAppraisal->user,
            \App\Notifications\AppraisalReminderNotification::class
        );
        
        Notification::assertSentTo(
            $this->manager,
            \App\Notifications\AppraisalReminderNotification::class
        );
        
        Notification::assertSentTo(
            $this->hrUser,
            \App\Notifications\AppraisalReminderNotification::class
        );
    }

    public function test_email_logging_throughout_workflow()
    {
        // Enable actual email sending for logging test
        Notification::fake();
        
        // Submit appraisal and trigger emails
        $this->appraisal->update(['status' => 'submitted', 'submitted_at' => now()]);
        NotificationService::sendAppraisalEmailUpdate($this->appraisal, 'submitted');
        
        // Check that email logs were created
        $this->assertDatabaseHas('email_logs', [
            'user_id' => $this->employee->id,
            'appraisal_id' => $this->appraisal->id,
            'notification_type' => 'AppraisalSubmittedNotification',
            'email_address' => $this->employee->email,
            'status' => 'pending'
        ]);
        
        $this->assertDatabaseHas('email_logs', [
            'user_id' => $this->manager->id,
            'appraisal_id' => $this->appraisal->id,
            'notification_type' => 'ManagerReviewRequiredNotification',
            'email_address' => $this->manager->email,
            'status' => 'pending'
        ]);
        
        // Complete manager review
        $this->appraisal->update(['status' => 'hr_review']);
        NotificationService::sendAppraisalEmailUpdate($this->appraisal, 'manager_completed');
        
        // Check HR notification log
        $this->assertDatabaseHas('email_logs', [
            'user_id' => $this->hrUser->id,
            'appraisal_id' => $this->appraisal->id,
            'notification_type' => 'HRReviewRequiredNotification',
            'email_address' => $this->hrUser->email,
            'status' => 'pending'
        ]);
    }

    public function test_email_retry_logic_for_failed_deliveries()
    {
        // Create a failed email log
        $emailLog = EmailLog::factory()->create([
            'user_id' => $this->employee->id,
            'appraisal_id' => $this->appraisal->id,
            'notification_type' => 'AppraisalSubmittedNotification',
            'status' => 'failed',
            'retry_count' => 1,
            'error_message' => 'SMTP connection failed'
        ]);
        
        Notification::fake();
        
        // Retry failed emails
        $retriedCount = NotificationService::retryFailedEmails([$emailLog->id]);
        
        $this->assertEquals(1, $retriedCount);
        
        // Verify the email was resent
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\AppraisalSubmittedNotification::class
        );
        
        // Check that status was reset for retry
        $this->assertDatabaseHas('email_logs', [
            'id' => $emailLog->id,
            'status' => 'pending',
            'error_message' => null
        ]);
    }

    public function test_email_workflow_with_different_user_roles()
    {
        Notification::fake();
        
        // Test with manager as employee
        $managerEmployee = User::factory()->create([
            'role' => 'manager',
            'manager_id' => $this->ceoUser->id
        ]);
        
        $managerAppraisal = Appraisal::factory()->create([
            'user_id' => $managerEmployee->id,
            'status' => 'submitted'
        ]);
        
        NotificationService::sendAppraisalStatusUpdate($managerAppraisal, 'submitted');
        
        // Manager's appraisal should go directly to CEO
        Notification::assertSentTo(
            $this->ceoUser,
            \App\Notifications\CEOReviewRequiredNotification::class
        );
        
        Notification::fake(); // Reset
        
        // Test with CEO as employee (self-review)
        $ceoAppraisal = Appraisal::factory()->create([
            'user_id' => $this->ceoUser->id,
            'status' => 'submitted'
        ]);
        
        NotificationService::sendAppraisalStatusUpdate($ceoAppraisal, 'submitted');
        
        // CEO's appraisal should go to HR directly
        Notification::assertSentTo(
            $this->hrUser,
            \App\Notifications\HRReviewRequiredNotification::class
        );
    }

    public function test_returned_appraisal_email_workflow()
    {
        Notification::fake();
        
        // Submit appraisal
        $this->appraisal->update(['status' => 'submitted']);
        
        // Manager returns appraisal
        $this->appraisal->update([
            'status' => 'returned',
            'manager_comments' => 'Please provide more details in the goals section.'
        ]);
        
        NotificationService::sendAppraisalStatusUpdate($this->appraisal, 'returned');
        
        // Should send returned notification to employee
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\AppraisalSubmittedNotification::class,
            function ($notification) {
                return $notification->context === 'returned';
            }
        );
    }

    public function test_email_delivery_statistics_tracking()
    {
        // Create email logs with various statuses
        EmailLog::factory()->create(['status' => 'sent', 'appraisal_id' => $this->appraisal->id]);
        EmailLog::factory()->create(['status' => 'delivered', 'appraisal_id' => $this->appraisal->id]);
        EmailLog::factory()->create(['status' => 'failed', 'appraisal_id' => $this->appraisal->id]);
        EmailLog::factory()->create(['status' => 'pending', 'appraisal_id' => $this->appraisal->id]);
        
        $stats = NotificationService::getEmailDeliveryStats();
        
        $this->assertArrayHasKey('total', $stats);
        $this->assertArrayHasKey('success_rate', $stats);
        $this->assertArrayHasKey('failure_rate', $stats);
        $this->assertEquals(4, $stats['total']);
        $this->assertEquals(1, $stats['sent']);
        $this->assertEquals(1, $stats['delivered']);
        $this->assertEquals(1, $stats['failed']);
        $this->assertEquals(1, $stats['pending']);
    }

    public function test_appraisal_specific_email_logs_retrieval()
    {
        // Create email logs for this appraisal
        EmailLog::factory()->count(3)->create(['appraisal_id' => $this->appraisal->id]);
        
        // Create email logs for other appraisals
        $otherAppraisal = Appraisal::factory()->create();
        EmailLog::factory()->count(2)->create(['appraisal_id' => $otherAppraisal->id]);
        
        $logs = NotificationService::getAppraisalEmailLogs($this->appraisal->id);
        
        $this->assertCount(3, $logs);
        $logs->each(function ($log) {
            $this->assertEquals($this->appraisal->id, $log->appraisal_id);
        });
    }

    public function test_user_specific_email_logs_retrieval()
    {
        // Create email logs for this user
        EmailLog::factory()->count(5)->create(['user_id' => $this->employee->id]);
        
        // Create email logs for other users
        EmailLog::factory()->count(3)->create(['user_id' => $this->manager->id]);
        
        $logs = NotificationService::getUserEmailLogs($this->employee->id, 10);
        
        $this->assertCount(5, $logs);
        $logs->each(function ($log) {
            $this->assertEquals($this->employee->id, $log->user_id);
        });
    }
}