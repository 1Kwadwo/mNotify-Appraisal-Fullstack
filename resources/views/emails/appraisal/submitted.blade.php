@extends('emails.layout')

@section('content')
    <h2 class="greeting">Hello {{ $recipient->name }},</h2>
    
    <p class="content-text">
        An appraisal has been submitted and is now ready for your review.
    </p>

    <div class="info-box">
        <h3 class="info-title">Appraisal Details</h3>
        <div class="info-content">
            <strong>Employee:</strong> {{ $appraisal->user->name }}<br>
            <strong>Department:</strong> {{ $appraisal->user->department }}<br>
            <strong>Submitted:</strong> {{ $appraisal->submitted_at->format('F j, Y \a\t g:i A') }}<br>
            <strong>Period:</strong> {{ $appraisal->appraisal_period ?? 'Current Quarter' }}
        </div>
    </div>

    <p class="content-text">
        As the assigned manager, please review the employee's self-assessment and provide your evaluation. 
        Your timely review helps ensure the appraisal process stays on track.
    </p>

    <div class="button-container">
        <a href="{{ $actionUrl }}" class="cta-button">Review Appraisal</a>
    </div>

    <p class="content-text" style="font-size: 14px; color: #666;">
        <strong>Next Steps:</strong><br>
        1. Click the button above to access the appraisal<br>
        2. Review the employee's self-assessment<br>
        3. Complete your manager evaluation<br>
        4. Submit your review to proceed to HR
    </p>

    <p class="content-text" style="font-size: 14px; color: #888; margin-top: 30px;">
        If you have any questions about the appraisal process, please contact HR at 
        <a href="mailto:hr@mnotify.com" style="color: #667eea;">hr@mnotify.com</a>
    </p>
@endsection