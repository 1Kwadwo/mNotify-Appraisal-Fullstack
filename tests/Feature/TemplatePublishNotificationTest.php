<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\AppraisalTemplate;
use App\Models\GoalTemplate;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

class TemplatePublishNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected $hrUser;
    protected $employee;
    protected $manager;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->hrUser = User::factory()->create(['role' => 'hr']);
        $this->employee = User::factory()->create(['role' => 'employee']);
        $this->manager = User::factory()->create(['role' => 'manager']);
    }

    public function test_appraisal_template_publish_sends_notifications()
    {
        Notification::fake();
        
        $template = AppraisalTemplate::factory()->create([
            'name' => 'Q4 2024 Performance Review',
            'period' => 'Q4 2024',
            'is_published' => false
        ]);
        
        $emailsSent = NotificationService::sendAppraisalTemplatePublishedNotifications($template);
        
        $this->assertGreaterThan(0, $emailsSent);
        
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\TemplatePublishedNotification::class
        );
        
        Notification::assertSentTo(
            $this->manager,
            \App\Notifications\TemplatePublishedNotification::class
        );
    }

    public function test_goal_template_publish_sends_notifications()
    {
        Notification::fake();
        
        $template = GoalTemplate::factory()->create([
            'name' => 'Q1 2025 Goals',
            'period' => 'Q1 2025',
            'is_published' => false
        ]);
        
        $emailsSent = NotificationService::sendGoalFormPublishedNotifications($template);
        
        $this->assertGreaterThan(0, $emailsSent);
        
        Notification::assertSentTo(
            $this->employee,
            \App\Notifications\TemplatePublishedNotification::class
        );
    }
}