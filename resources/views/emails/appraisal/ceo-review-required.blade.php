@extends('emails.layout')

@section('content')
    <h2 class="greeting">Hello {{ $recipient->name }},</h2>
    
    <p class="content-text">
        An appraisal has completed all review stages and requires your final CEO approval.
    </p>

    <div class="info-box">
        <h3 class="info-title">Appraisal Summary</h3>
        <div class="info-content">
            <strong>Employee:</strong> {{ $appraisal->user->name }}<br>
            <strong>Department:</strong> {{ $appraisal->user->department }}<br>
            <strong>Manager:</strong> {{ $appraisal->user->manager->name ?? 'Not assigned' }}<br>
            <strong>HR Review Completed:</strong> {{ $appraisal->hr_reviewed_at->format('F j, Y \a\t g:i A') }}<br>
            <strong>Period:</strong> {{ $appraisal->appraisal_period ?? 'Current Quarter' }}<br>
            @if(isset($appraisal->overall_score))
            <strong>Overall Score:</strong> {{ number_format($appraisal->overall_score, 1) }}/5.0
            @endif
        </div>
    </div>

    <p class="content-text">
        This appraisal has been thoroughly reviewed by both the manager and HR team. 
        Your final approval will complete the appraisal process and enable implementation of recommendations.
    </p>

    <div class="button-container">
        <a href="{{ $actionUrl }}" class="cta-button">Review & Approve</a>
    </div>

    <div class="info-box" style="background-color: #f8d7da; border-left-color: #dc3545;">
        <h3 class="info-title" style="color: #721c24;">Executive Review Points</h3>
        <div class="info-content" style="color: #721c24;">
            • Strategic alignment with company objectives<br>
            • Leadership potential and succession planning<br>
            • High-impact development recommendations<br>
            • Compensation and promotion considerations<br>
            • Cross-departmental collaboration assessment
        </div>
    </div>

    <p class="content-text" style="font-size: 14px; color: #666;">
        <strong>Impact:</strong> Your approval will finalize this appraisal and trigger notifications to all stakeholders 
        about the completion and next steps.
    </p>

    <p class="content-text" style="font-size: 14px; color: #888; margin-top: 30px;">
        For executive-level questions or strategic considerations, please contact 
        <a href="mailto:hr@mnotify.com" style="color: #667eea;">hr@mnotify.com</a> 
        for additional context or documentation.
    </p>
@endsection