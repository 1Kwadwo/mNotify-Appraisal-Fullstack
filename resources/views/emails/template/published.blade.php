@extends('emails.layout')

@section('content')
<div class="email-content">
    <h2>New {{ $templateType === 'goal' ? 'Goal/OKR Form' : 'Performance Appraisal' }} Available</h2>
    
    <p>Hello {{ $user->name }},</p>
    
    <p>A new {{ $templateType === 'goal' ? 'Goal/OKR form' : 'performance appraisal' }} has been published and is now available for completion.</p>
    
    <div class="details-box">
        <h3>Form Details:</h3>
        <ul>
            <li><strong>Template:</strong> {{ $template->name }}</li>
            <li><strong>Period:</strong> {{ $template->period }}</li>
            <li><strong>Type:</strong> {{ $templateType === 'goal' ? 'Goal/OKR Form' : 'Performance Appraisal' }}</li>
            <li><strong>Deadline:</strong> {{ now()->addDays(7)->format('M d, Y') }}</li>
        </ul>
    </div>
    
    <p>Please log into the portal and complete your {{ $templateType }} form as soon as possible.</p>
    
    <div class="action-button">
        <a href="{{ $actionUrl }}" class="btn btn-primary">
            {{ $templateType === 'goal' ? 'Set Your Goals' : 'Complete Appraisal' }}
        </a>
    </div>
    
    <p class="note">
        <strong>Important:</strong> Please complete this form within 7 days of receiving this notification.
    </p>
    
    <p>If you have any questions about this {{ $templateType }}, please contact your manager or HR.</p>
    
    <p>Thank you for your participation in our performance management process.</p>
</div>
@endsection