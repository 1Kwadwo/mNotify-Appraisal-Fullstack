<?php

namespace App\Livewire;

use App\Models\EmailLog;
use App\Models\User;
use App\Models\Appraisal;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Livewire\Component;
use Livewire\WithPagination;

class EmailManagement extends Component
{
    use WithPagination;

    public $activeSection = 'analytics';
    public $testEmailAddress = '';
    public $testEmailResult = '';
    public $bulkResendType = 'failed';
    public $bulkResendDateRange = '7';
    public $selectedEmailLogs = [];
    public $selectAll = false;

    // Email configuration test
    public $emailConfig = [
        'host' => '',
        'port' => '',
        'username' => '',
        'encryption' => '',
        'from_address' => '',
        'from_name' => '',
    ];

    public function mount()
    {
        $this->loadEmailConfig();
    }

    public function switchSection($section)
    {
        $this->activeSection = $section;
        $this->resetPage();
    }

    private function loadEmailConfig()
    {
        $this->emailConfig = [
            'host' => config('mail.mailers.smtp.host', ''),
            'port' => config('mail.mailers.smtp.port', ''),
            'username' => config('mail.mailers.smtp.username', ''),
            'encryption' => config('mail.mailers.smtp.encryption', ''),
            'from_address' => config('mail.from.address', ''),
            'from_name' => config('mail.from.name', ''),
        ];
    }

    public function testEmailConfiguration()
    {
        $this->validate([
            'testEmailAddress' => 'required|email',
        ]);

        try {
            // Send a test email
            Mail::raw('This is a test email from the mNotify Appraisal System. If you receive this, your email configuration is working correctly.', function ($message) {
                $message->to($this->testEmailAddress)
                        ->subject('Email Configuration Test - mNotify Appraisal System');
            });

            $this->testEmailResult = 'success';
            session()->flash('message', 'Test email sent successfully to ' . $this->testEmailAddress);
        } catch (\Exception $e) {
            $this->testEmailResult = 'error';
            session()->flash('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }

    public function bulkResendEmails()
    {
        $query = EmailLog::query();

        // Filter by type
        if ($this->bulkResendType === 'failed') {
            $query->where('status', 'failed')->where('retry_count', '<', 3);
        } elseif ($this->bulkResendType === 'pending') {
            $query->where('status', 'pending');
        }

        // Filter by date range
        if ($this->bulkResendDateRange !== 'all') {
            $query->where('created_at', '>=', now()->subDays((int) $this->bulkResendDateRange));
        }

        $emailLogs = $query->get();
        $resendCount = 0;

        foreach ($emailLogs as $emailLog) {
            if ($emailLog->canRetry() || $emailLog->status === 'pending') {
                // Reset status to pending for retry
                $emailLog->update([
                    'status' => 'pending',
                    'error_message' => null,
                ]);
                $resendCount++;
            }
        }

        session()->flash('message', "Queued {$resendCount} emails for resending.");
    }

    public function resendSelectedEmails()
    {
        if (empty($this->selectedEmailLogs)) {
            session()->flash('error', 'Please select emails to resend.');
            return;
        }

        $resendCount = 0;
        foreach ($this->selectedEmailLogs as $emailLogId) {
            $emailLog = EmailLog::find($emailLogId);
            if ($emailLog && ($emailLog->canRetry() || $emailLog->status === 'pending')) {
                $emailLog->update([
                    'status' => 'pending',
                    'error_message' => null,
                ]);
                $resendCount++;
            }
        }

        $this->selectedEmailLogs = [];
        $this->selectAll = false;
        session()->flash('message', "Queued {$resendCount} emails for resending.");
    }

    public function toggleSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedEmailLogs = $this->getEmailLogs()->pluck('id')->toArray();
        } else {
            $this->selectedEmailLogs = [];
        }
    }

    public function updatedSelectAll()
    {
        $this->toggleSelectAll();
    }

    private function getEmailLogs()
    {
        return EmailLog::with(['user', 'appraisal'])
            ->where('status', 'failed')
            ->orderBy('failed_at', 'desc')
            ->paginate(20);
    }

    public function deleteEmailLog($emailLogId)
    {
        $emailLog = EmailLog::find($emailLogId);
        if ($emailLog) {
            $emailLog->delete();
            session()->flash('message', 'Email log deleted successfully.');
        }
    }

    public function clearOldLogs()
    {
        $deletedCount = EmailLog::where('created_at', '<', now()->subDays(90))->delete();
        session()->flash('message', "Deleted {$deletedCount} old email logs (older than 90 days).");
    }

    public function sendTestNotification()
    {
        $this->validate([
            'testEmailAddress' => 'required|email',
        ]);

        try {
            // Find a user to use for the test
            $user = User::where('email', $this->testEmailAddress)->first();
            if (!$user) {
                // Create a temporary user for testing
                $user = new User([
                    'name' => 'Test User',
                    'email' => $this->testEmailAddress,
                ]);
            }

            // Find an appraisal to use for the test (or create a mock one)
            $appraisal = Appraisal::first();
            if (!$appraisal) {
                session()->flash('error', 'No appraisals found in the system to use for testing.');
                return;
            }

            // Send a test appraisal notification
            if (NotificationService::sendTestEmailNotification($user, $appraisal)) {
                session()->flash('message', 'Test appraisal notification sent successfully to ' . $this->testEmailAddress);
            } else {
                session()->flash('error', 'Failed to send test notification. Check the logs for details.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to send test notification: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $emailLogs = null;
        if ($this->activeSection === 'logs') {
            $emailLogs = $this->getEmailLogs();
        }

        return view('livewire.email-management', [
            'emailLogs' => $emailLogs,
        ]);
    }
}