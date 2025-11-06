@extends('emails.layout')

@section('content')
    <h2 class="greeting">Hello {{ $recipient->name }},</h2>
    
    <p class="content-text">
        A new appraisal requires your manager review and evaluation.
    </p>

    <div class="info-box">
        <h3 class="info-title">Appraisal Details</h3>
        <div class="info-content">
            <strong>Employee:</strong> {{ $appraisal->user->name }}<br>
            <strong>Department:</strong> {{ $appraisal->user->department }}<br>
            <strong>Employee ID:</strong> {{ $appraisal->user->id }}<br>
            <strong>Submitted:</strong> {{ $appraisal->submitted_at->format('F j, Y \a\t g:i A') }}<br>
            <strong>Period:</strong> {{ $appraisal->appraisal_period ?? 'Current Quarter' }}
        </div>
    </div>

    <p class="content-text">
        The employee has completed their self-assessment including KPIs, competencies, and goals. 
        Please review their submission and provide your manager evaluation.
    </p>

    <div class="button-container">
        <a href="{{ $actionUrl }}" class="cta-button">Start Manager Review</a>
    </div>

    <div class="info-box" style="background-color: #fff3cd; border-left-color: #ffc107;">
        <h3 class="info-title" style="color: #856404;">Review Guidelines</h3>
        <div class="info-content" style="color: #856404;">
            • Evaluate employee performance against set KPIs<br>
            • Assess competency levels and provide constructive feedback<br>
            • Review goal achievements and set new objectives<br>
            • Provide overall rating and development recommendations
        </div>
    </div>

    <p class="content-text" style="font-size: 14px; color: #666;">
        <strong>Important:</strong> Please complete your review within 3 business days to keep the appraisal process on schedule.
    </p>

    <p class="content-text" style="font-size: 14px; color: #888; margin-top: 30px;">
        Need assistance? Contact HR at 
        <a href="mailto:hr@mnotify.com" style="color: #667eea;">hr@mnotify.com</a> or 
        call the HR helpline for support.
    </p>
@endsection