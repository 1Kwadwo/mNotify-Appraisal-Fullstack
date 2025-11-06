<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Email Rate Limiting Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration controls the rate limiting for email notifications
    | to prevent overwhelming email providers like Gmail SMTP.
    |
    */

    'batch_size' => env('EMAIL_BATCH_SIZE', 5),
    
    'delay_between_batches' => env('EMAIL_DELAY_BETWEEN_BATCHES', 10), // seconds
    
    'delay_between_emails' => env('EMAIL_DELAY_BETWEEN_EMAILS', 2), // seconds
    
    'max_retries' => env('EMAIL_MAX_RETRIES', 3),
    
    'retry_delay' => env('EMAIL_RETRY_DELAY', 5), // seconds
    
    'queue_delay_min' => env('EMAIL_QUEUE_DELAY_MIN', 1), // seconds
    
    'queue_delay_max' => env('EMAIL_QUEUE_DELAY_MAX', 10), // seconds
    
    /*
    |--------------------------------------------------------------------------
    | Provider Specific Limits
    |--------------------------------------------------------------------------
    |
    | Different email providers have different rate limits.
    | Gmail: ~100 emails per day for free accounts, ~2000 for paid
    | SendGrid: Varies by plan
    | Mailgun: Varies by plan
    |
    */
    
    'providers' => [
        'gmail' => [
            'daily_limit' => env('GMAIL_DAILY_LIMIT', 100),
            'hourly_limit' => env('GMAIL_HOURLY_LIMIT', 10),
            'batch_size' => env('GMAIL_BATCH_SIZE', 3),
            'delay_between_batches' => env('GMAIL_DELAY_BETWEEN_BATCHES', 15),
        ],
        
        'sendgrid' => [
            'daily_limit' => env('SENDGRID_DAILY_LIMIT', 40000),
            'hourly_limit' => env('SENDGRID_HOURLY_LIMIT', 1000),
            'batch_size' => env('SENDGRID_BATCH_SIZE', 10),
            'delay_between_batches' => env('SENDGRID_DELAY_BETWEEN_BATCHES', 5),
        ],
    ],
];