<div class="space-y-8">
    <!-- Manager Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Team Members</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $teamStats['total_team_members'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Pending Reviews</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $teamStats['pending_reviews'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Completed</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $teamStats['completed_appraisals'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Team Average</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($teamStats['average_team_score'], 1) }}/5.0</p>
                </div>
            </div>
        </div>
    </div>

    <!-- My Appraisal Section -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900">My Performance Appraisal</h2>
            @if($activeTemplate)
                <button wire:click="createAppraisal" 
                        class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm">
                    Start My Appraisal
                </button>
            @endif
        </div>
        
        @if($activeTemplate)
            <div class="px-6 py-4 bg-blue-50 border-b border-gray-200">
                <h3 class="font-semibold text-blue-900">Current Period: {{ $activeTemplate->name }}</h3>
                <p class="text-blue-700 text-sm">{{ $activeTemplate->period }} • Includes Part D: Managerial Skills (25%)</p>
            </div>
        @endif

        @if($myAppraisals->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($myAppraisals->take(3) as $appraisal)
                    <div class="px-6 py-4 flex justify-between items-center">
                        <div>
                            <h3 class="font-medium text-gray-900">{{ $appraisal->template->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $appraisal->template->period }}</p>
                            <div class="flex items-center space-x-4 mt-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    @if($appraisal->status === 'completed') bg-green-100 text-green-800
                                    @elseif($appraisal->status === 'draft') bg-gray-100 text-gray-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $appraisal->status)) }}
                                </span>
                                @if($appraisal->total_score)
                                    <span class="text-sm text-gray-600">
                                        Score: {{ number_format($appraisal->total_score, 1) }}/5.0
                                    </span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('appraisals.show', $appraisal->id) }}" 
                           class="text-orange-600 hover:text-orange-800 text-sm">
                            View →
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <p class="text-gray-500">No personal appraisals yet.</p>
            </div>
        @endif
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
                    class="text-orange-600 hover:text-orange-800 text-sm font-medium">
                🔄 Refresh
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
                                    <a href="{{ route('appraisals.show', $member['appraisal_id']) }}" 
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