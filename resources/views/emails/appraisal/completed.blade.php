@extends('emails.layout')

@section('content')
    <h2 class="greeting">Hello {{ $recipient->name }},</h2>
    
    <p class="content-text">
        Great news! Your appraisal has been completed and approved by all reviewers.
    </p>

    <div class="info-box">
        <h3 class="info-title">Appraisal Summary</h3>
        <div class="info-content">
            @if($recipient->role === 'employee')
            <strong>Your Performance Period:</strong> {{ $appraisal->appraisal_period ?? 'Current Quarter' }}<br>
            <strong>Completed:</strong> {{ $appraisal->ceo_reviewed_at->format('F j, Y \a\t g:i A') }}<br>
            @if(isset($appraisal->overall_score))
            <strong>Overall Rating:</strong> {{ number_format($appraisal->overall_score, 1) }}/5.0<br>
            @endif
            <strong>Manager:</strong> {{ $appraisal->user->manager->name ?? 'Not assigned' }}
            @else
            <strong>Employee:</strong> {{ $appraisal->user->name }}<br>
            <strong>Department:</strong> {{ $appraisal->user->department }}<br>
            <strong>Completed:</strong> {{ $appraisal->ceo_reviewed_at->format('F j, Y \a\t g:i A') }}<br>
            <strong>Period:</strong> {{ $appraisal->appraisal_period ?? 'Current Quarter' }}
            @endif
        </div>
    </div>

    @if($recipient->role === 'employee')
    <p class="content-text">
        Your appraisal has been reviewed and approved by your manager, HR, and executive leadership. 
        You can now view your complete performance evaluation and development recommendations.
    </p>

    <div class="button-container">
        <a href="{{ $actionUrl }}" class="cta-button">View Your Results</a>
    </div>

    <div class="info-box" style="background-color: #d4edda; border-left-color: #28a745;">
        <h3 class="info-title" style="color: #155724;">What's Next?</h3>
        <div class="info-content" style="color: #155724;">
            • Review your performance feedback and ratings<br>
            • Discuss development opportunities with your manager<br>
            • Set goals for the upcoming period<br>
            • Schedule follow-up meetings as recommended<br>
            • Access any assigned training resources
        </div>
    </div>

    <p class="content-text" style="font-size: 14px; color: #666;">
        <strong>Remember:</strong> This appraisal is a tool for your professional growth. 
        Use the feedback to enhance your performance and achieve your career goals.
    </p>
    @else
    <p class="content-text">
        The appraisal for {{ $appraisal->user->name }} has been successfully completed. 
        All review stages have been finished and the employee has been notified of the results.
    </p>

    <div class="button-container">
        <a href="{{ $actionUrl }}" class="cta-button">View Completed Appraisal</a>
    </div>

    <div class="info-box" style="background-color: #d4edda; border-left-color: #28a745;">
        <h3 class="info-title" style="color: #155724;">Process Complete</h3>
        <div class="info-content" style="color: #155724;">
            ✓ Employee self-assessment completed<br>
            ✓ Manager review completed<br>
            ✓ HR evaluation completed<br>
            ✓ CEO approval received<br>
            ✓ Employee notified of results
        </div>
    </div>

    <p class="content-text" style="font-size: 14px; color: #666;">
        <strong>Archive:</strong> This appraisal is now part of the employee's permanent record 
        and can be referenced for future performance discussions.
    </p>
    @endif

    <p class="content-text" style="font-size: 14px; color: #888; margin-top: 30px;">
        Questions about your appraisal results? Contact your manager or HR at 
        <a href="mailto:hr@mnotify.com" style="color: #667eea;">hr@mnotify.com</a>
    </p>
@endsection