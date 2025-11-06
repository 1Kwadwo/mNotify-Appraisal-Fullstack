<div class="space-y-8">
    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- Personal Actions Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Manager's Personal Appraisal -->
        @if($activeTemplate)
            @php
                $draftAppraisal = $myAppraisals->where('template_id', $activeTemplate->id)->where('status', 'draft')->first();
            @endphp
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">My Performance Review</h3>
                        <p class="text-sm text-gray-500">{{ $activeTemplate->name }}</p>
                    </div>
                </div>
                
                <p class="text-gray-600 mb-4">
                    @if($draftAppraisal)
                        Continue your draft performance review
                    @else
                        Complete your performance evaluation
                    @endif
                </p>
                
                <button wire:click="createAppraisal" 
                        class="w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-3 rounded-lg font-medium transition-colors">
                    @if($draftAppraisal)
                        Continue Review
                    @else
                        Start Review
                    @endif
                </button>
            </div>
        @endif

        <!-- Manager's OKR -->
        @if($activeGoalTemplate && $activeGoalTemplate->isAvailableForSubmission())
            @php
                $userGoal = $myGoals->where('goal_template_id', $activeGoalTemplate->id)->first();
            @endphp
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 1.414L10.586 9.5 9.293 8.207a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4a1 1 0 00-1.414-1.414L11 9.586z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">My OKR</h3>
                        <p class="text-sm text-gray-500">{{ $activeGoalTemplate->name }}</p>
                    </div>
                </div>
                
                @if($userGoal && $userGoal->status === 'submitted')
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                        <p class="text-green-800 text-sm font-medium">✓ Submitted {{ $userGoal->submitted_at->format('M d, Y') }}</p>
                    </div>
                @else
                    <p class="text-gray-600 mb-4">
                        @if($userGoal && $userGoal->status === 'draft')
                            Continue setting your quarterly objectives
                        @else
                            Set your quarterly objectives and key results
                        @endif
                    </p>
                    
                    <button wire:click="createGoal" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg font-medium transition-colors">
                        @if($userGoal && $userGoal->status === 'draft')
                            Continue OKR
                        @else
                            Set OKR
                        @endif
                    </button>
                @endif
            </div>
        @endif
    </div>

    <!-- Team Overview Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Team</p>
                    <p class="text-xl font-bold text-gray-900">{{ $teamStats['total_team_members'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Pending</p>
                    <p class="text-xl font-bold text-gray-900">{{ $teamStats['pending_reviews'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Complete</p>
                    <p class="text-xl font-bold text-gray-900">{{ $teamStats['completed_appraisals'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Average</p>
                    <p class="text-xl font-bold text-gray-900">{{ number_format($teamStats['average_team_score'], 1) }}</p>
                </div>
            </div>
        </div>
    </div>



    <!-- Pending Team Reviews -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                @if($pendingReviews->count() > 0)
                    <svg class="w-5 h-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                @endif
                Pending Team Reviews ({{ $pendingReviews->count() }})
            </h2>
            <button wire:click="refreshData" 
                    class="text-orange-600 hover:text-orange-800 text-sm font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Refresh
            </button>
        </div>
        
        @if($pendingReviews->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($pendingReviews as $review)
                    <div class="px-6 py-4 flex justify-between items-center bg-yellow-50">
                        <div>
                            <h3 class="font-medium text-gray-900">{{ $review->user->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $review->template->name }} • {{ $review->user->department }}</p>
                            <p class="text-xs text-gray-400">Submitted {{ $review->updated_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Needs Review
                            </span>
                            <a href="{{ route('appraisals.managerReview', $review->id) }}" 
                               class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1 rounded text-sm">
                                Review →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <p class="text-gray-500">No pending team reviews at this time.</p>
                <p class="text-sm text-gray-400 mt-2">Team members' submitted appraisals will appear here for your review.</p>
            </div>
        @endif
    </div>

    <!-- Team Overview -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Team Overview</h2>
        </div>
        
        @if($teamStats['team_members']->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($teamStats['team_members'] as $member)
                    <div class="px-6 py-4 flex justify-between items-center">
                        <div>
                            <h3 class="font-medium text-gray-900">{{ $member['name'] }}</h3>
                            <p class="text-sm text-gray-500">{{ $member['department'] }}</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                @if($member['latest_status'] === 'completed') bg-green-100 text-green-800
                                @elseif($member['latest_status'] === 'submitted') bg-yellow-100 text-yellow-800
                                @elseif($member['latest_status'] === 'draft') bg-gray-100 text-gray-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $member['latest_status'])) }}
                            </span>
                            @if($member['latest_score'])
                                <span class="text-sm text-gray-600">{{ number_format($member['latest_score'], 1) }}/5.0</span>
                            @endif
                            @if($member['appraisal_id'])
                                @if($member['latest_status'] === 'submitted')
                                    <a href="{{ route('appraisals.managerReview', $member['appraisal_id']) }}" 
                                       class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1 rounded text-sm font-medium">
                                        Review →
                                    </a>
                                @else
                                    <a href="{{ route('appraisals.view', $member['appraisal_id']) }}" 
                                       class="text-orange-600 hover:text-orange-800 text-sm">
                                        View →
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <p class="text-gray-500">No team members assigned.</p>
            </div>
        @endif
    </div>
</div>