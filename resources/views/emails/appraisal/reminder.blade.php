@extends('emails.layout')

@section('content')
    <h2 class="greeting">Hello {{ $recipient->name }},</h2>
    
    <p class="content-text">
        This is a friendly reminder that you have a pending appraisal action that requires your attention.
    </p>

    <div class="info-box" style="background-color: #fff3cd; border-left-color: #ffc107;">
        <h3 class="info-title" style="color: #856404;">Pending Action</h3>
        <div class="info-content" style="color: #856404;">
            <strong>Employee:</strong> {{ $appraisal->user->name }}<br>
            <strong>Department:</strong> {{ $appraisal->user->department }}<br>
            <strong>Action Required:</strong> {{ $actionType }}<br>
            <strong>Pending Since:</strong> {{ $pendingSince->format('F j, Y') }}<br>
            <strong>Days Pending:</strong> {{ $daysPending }} days
        </div>
    </div>

    @if($actionType === 'Manager Review')
    <p class="content-text">
        The employee has submitted their self-assessment and is waiting for your manager review. 
        Timely feedback helps maintain momentum in the appraisal process.
    </p>
    @elseif($actionType === 'HR Review')
    <p class="content-text">
        The manager review has been completed and the appraisal is ready for HR evaluation. 
        Your review will help ensure comprehensive employee development planning.
    </p>
    @elseif($actionType === 'CEO Approval')
    <p class="content-text">
        This appraisal has completed all review stages and requires your final executive approval 
        to complete the process.
    </p>
    @else
    <p class="content-text">
        Please complete your pending appraisal action to keep the performance review process on track.
    </p>
    @endif

    <div class="button-container">
        <a href="{{ $actionUrl }}" class="cta-button">Complete Action Now</a>
    </div>

    @if($daysPending >= 5)
    <div class="info-box" style="background-color: #f8d7da; border-left-color: #dc3545;">
        <h3 class="info-title" style="color: #721c24;">Urgent: Extended Delay</h3>
        <div class="info-content" style="color: #721c24;">
            This action has been pending for {{ $daysPending }} days. Extended delays can impact:
            <br>• Employee development planning
            <br>• Performance improvement initiatives  
            <br>• Team productivity and morale
            <br>• Compliance with review schedules
        </div>
    </div>
    @endif

    <p class="content-text" style="font-size: 14px; color: #666;">
        <strong>Need Help?</strong> If you're experiencing difficulties or need additional information 
        to complete your review, please don't hesitate to reach out for assistance.
    </p>

    <p class="content-text" style="font-size: 14px; color: #888; margin-top: 30px;">
        Contact HR at <a href="mailto:hr@mnotify.com" style="color: #667eea;">hr@mnotify.com</a> 
        if you need support or have questions about the appraisal process.
    </p>

    <p class="content-text" style="font-size: 12px; color: #aaa; margin-top: 20px; font-style: italic;">
        You are receiving this reminder because you have a pending action in the appraisal system. 
        Reminders are sent every 3 business days until the action is completed.
    </p>
@endsection