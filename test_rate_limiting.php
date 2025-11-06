<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AppraisalTemplate;
use App\Models\User;
use App\Services\NotificationService;

try {
    // Create a test template
    $template = AppraisalTemplate::create([
        'name' => 'Rate Limited Test Template',
        'period' => '2024 Q4 Rate Limited',
        'kpi_weight' => 60,
        'competency_weight' => 40,
        'is_active' => false,
        'is_published' => false
    ]);

    echo "Template created with ID: {$template->id}\n";

    // Send notifications with rate limiting
    echo "Sending notifications with rate limiting...\n";
    $result = NotificationService::sendAppraisalTemplatePublishedNotifications($template);
    echo "Notification service returned: {$result} emails queued\n";

    // Check jobs count
    $jobsCount = \Illuminate\Support\Facades\DB::table('jobs')->count();
    echo "Jobs in queue: {$jobsCount}\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}