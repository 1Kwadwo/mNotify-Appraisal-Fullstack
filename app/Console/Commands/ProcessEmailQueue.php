<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ProcessEmailQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:process-queue {--timeout=300 : Maximum execution time in seconds}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process email queue with rate limiting to prevent SMTP issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $timeout = $this->option('timeout');
        
        $this->info('Starting email queue processing with rate limiting...');
        
        // Get configuration
        $batchSize = config('email_rate_limiting.batch_size', 5);
        $delayBetweenBatches = config('email_rate_limiting.delay_between_batches', 10);
        
        $this->info("Configuration: Batch size: {$batchSize}, Delay between batches: {$delayBetweenBatches}s");
        
        // Process the email queue with rate limiting
        $exitCode = Artisan::call('queue:work', [
            '--queue' => 'emails',
            '--sleep' => $delayBetweenBatches,
            '--tries' => config('email_rate_limiting.max_retries', 3),
            '--timeout' => $timeout,
            '--stop-when-empty' => true,
            '--verbose' => true,
        ]);
        
        if ($exitCode === 0) {
            $this->info('Email queue processing completed successfully.');
        } else {
            $this->error('Email queue processing failed with exit code: ' . $exitCode);
        }
        
        return $exitCode;
    }
}
