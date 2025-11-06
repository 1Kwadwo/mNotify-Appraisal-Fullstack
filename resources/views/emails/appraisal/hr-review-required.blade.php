@extends('emails.layout')

@section('content')
    <h2 class="greeting">Hello {{ $recipient->name }},</h2>
    
    <p class="content-text">
        An appraisal has completed the manager review stage and is now ready for HR evaluation.
    </p>

    <div class="info-box">
        <h3 class="info-title">Appraisal Details</h3>
        <div class="info-content">
            <strong>Employee:</strong> {{ $appraisal->user->name }}<br>
            <strong>Department:</strong> {{ $appraisal->user->department }}<br>
            <strong>Manager:</strong> {{ $appraisal->user->manager->name ?? 'Not assigned' }}<br>
            <strong>Manager Review Completed:</strong> {{ $appraisal->manager_reviewed_at->format('F j, Y \a\t g:i A') }}<br>
            <strong>Period:</strong> {{ $appraisal->appraisal_period ?? 'Current Quarter' }}
        </div>
    </div>

    <p class="content-text">
        The manager has completed their evaluation. Please review both the employee's self-assessment 
        and the manager's evaluation to provide the HR perspective and recommendations.
    </p>

    <div class="button-container">
        <a href="{{ $actionUrl }}" class="cta-button">Start HR Review</a>
    </div>

    <div class="info-box" style="background-color: #d1ecf1; border-left-color: #17a2b8;">
        <h3 class="info-title" style="color: #0c5460;">HR Review Focus Areas</h3>
        <div class="info-content" style="color: #0c5460;">
            • Validate manager ratings and feedback quality<br>
            • Identify training and development needs<br>
            • Assess career progression opportunities<br>
            • Ensure compliance with company policies<br>
            • Prepare recommendations for final approval
        </div>
    </div>

    <p class="content-text" style="font-size: 14px; color: #666;">
        <strong>Next Steps:</strong> After your HR review, the appraisal will be forwarded to the CEO for final approval.
    </p>

    <p class="content-text" style="font-size: 14px; color: #888; margin-top: 30px;">
        For any questions about HR policies or evaluation criteria, please refer to the 
        <a href="#" style="color: #667eea;">HR Guidelines</a> or contact the HR team lead.
    </p>
@endsection