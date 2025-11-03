<div>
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

    @if(auth()->user()->isEmployee())
    <!-- Employee Hero Section -->
    @if($activeTemplate)
        @php
            $draftAppraisal = $userAppraisals->where('template_id', $activeTemplate->id)->where('status', 'draft')->first();
        @endphp
        
        <!-- Always show the orange Create/Continue button -->
        <div class="bg-gradient-to-r from-orange-50 to-orange-100 border border-orange-200 rounded-lg p-8 text-center">
            <div class="max-w-md mx-auto">
                <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-orange-900 mb-2">
                    @if($draftAppraisal)
                        Continue Your Performance Review
                    @else
                        Ready for Your Performance Review?
                    @endif
                </h2>
                <p class="text-orange-700 mb-6">{{ $activeTemplate->name }} ({{ $activeTemplate->period }})</p>
                
                <button wire:click="createAppraisal" 
                        class="bg-orange-600 hover:bg-orange-700 text-white px-8 py-4 rounded-lg font-semibold text-lg shadow-lg transition-all transform hover:scale-105">
                    <svg class="w-6 h-6 inline mr-3" fill="currentColor" viewBox="0 0 20 20">
                        @if($draftAppraisal)
                            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                        @else
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                        @endif
                    </svg>
                    @if($draftAppraisal)
                        Continue Draft
                    @else
                        Start New Appraisal
                    @endif
                </button>
                
                <p class="text-sm text-orange-600 mt-4">
                    @if($draftAppraisal)
                        Continue working on your draft appraisal
                    @else
                        Create a fresh performance evaluation
                    @endif
                </p>
            </div>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
            <div class="w-16 h-16 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-yellow-900 mb-2">No Active Appraisal Period</h2>
            <p class="text-yellow-800">Please contact HR - no appraisal template is currently available.</p>
        </div>
    @endif

    <!-- OKR Setting Section for Employees -->
    @if($activeGoalTemplate && $activeGoalTemplate->isAvailableForSubmission())
        @php
            $userGoal = $userGoals->where('goal_template_id', $activeGoalTemplate->id)->first();
        @endphp
        
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-8 text-center mt-6">
            <div class="max-w-md mx-auto">
                <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 1.414L10.586 9.5 9.293 8.207a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4a1 1 0 00-1.414-1.414L11 9.586z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-blue-900 mb-2">
                    @if($userGoal && $userGoal->status === 'submitted')
                        OKR Submitted Successfully
                    @elseif($userGoal && $userGoal->status === 'draft')
                        Continue Your OKR Setting
                    @else
                        Set Your Quarterly OKR (Objectives and Key Results)
                    @endif
                </h2>
                <p class="text-blue-700 mb-6">{{ $activeGoalTemplate->name }} ({{ $activeGoalTemplate->period }})</p>
                
                @if($userGoal && $userGoal->status === 'submitted')
                    <div class="bg-green-100 border border-green-300 rounded-lg p-4 mb-4">
                        <p class="text-green-800 font-medium">✅ OKR submitted on {{ $userGoal->submitted_at->format('M d, Y') }}</p>
                        <p class="text-green-700 text-sm">HR will review your OKR and provide feedback.</p>
                    </div>
                    <button wire:click="accessGoalForm" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
                        View Submitted OKR
                    </button>
                @else
                    <button wire:click="accessGoalForm" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-lg font-semibold text-lg shadow-lg transition-all transform hover:scale-105">
                        <svg class="w-6 h-6 inline mr-3" fill="currentColor" viewBox="0 0 20 20">
                            @if($userGoal && $userGoal->status === 'draft')
                                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                            @else
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                            @endif
                        </svg>
                        @if($userGoal && $userGoal->status === 'draft')
                            Continue OKR Setting
                        @else
                            Start OKR Setting
                        @endif
                    </button>
                @endif
                
                <p class="text-sm text-blue-600 mt-4">
                    Deadline: {{ $activeGoalTemplate->deadline->format('M d, Y H:i') }}
                    @if($activeGoalTemplate->deadline->diffInDays(now()) <= 3)
                        <span class="text-red-600 font-medium">⚠️ Due soon!</span>
                    @endif
                </p>
                
                @if($activeGoalTemplate->instructions)
                    <div class="mt-4 text-left bg-white rounded-lg p-4 border border-blue-200">
                        <h4 class="font-semibold text-blue-900 mb-2">Instructions:</h4>
                        <p class="text-sm text-blue-800">{{ $activeGoalTemplate->instructions }}</p>
                    </div>
                @endif
            </div>
        </div>
    @elseif($activeGoalTemplate && $activeGoalTemplate->isExpired())
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 text-center mt-6">
            <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-red-900 mb-2">OKR Setting Period Ended</h3>
            <p class="text-red-700">{{ $activeGoalTemplate->name }} deadline has passed ({{ $activeGoalTemplate->deadline->format('M d, Y') }})</p>
        </div>
    @endif
@else
    <!-- Non-Employee Dashboard -->
    <div class="space-y-6">
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-orange-600 mb-4">My Performance Reviews</h2>
            <p class="text-gray-600">Track your appraisal progress and achievements</p>
        </div>

        <!-- Active Template Info -->
        @if($activeTemplate)
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <h3 class="font-semibold text-orange-900">Current Appraisal Period</h3>
                <p class="text-orange-700">{{ $activeTemplate->name }} ({{ $activeTemplate->period }})</p>
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-yellow-800">No active appraisal template available.</p>
            </div>
        @endif

        <!-- Pending Approvals (for Managers, HR, CEO) -->
        @if($pendingApprovals->count() > 0)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-orange-600">Pending Approvals</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($pendingApprovals as $appraisal)
                        <div class="px-6 py-4 flex justify-between items-center hover:bg-gray-50 transition-colors">
                            <div>
                                <h3 class="font-medium text-gray-900">{{ $appraisal->user->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $appraisal->template->name }}</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mt-1">
                                    {{ ucfirst(str_replace('_', ' ', $appraisal->status)) }}
                                </span>
                            </div>
                            @if(auth()->user()->isHR() && $appraisal->status === 'hr_review')
                                <a href="{{ route('appraisals.hrReview', $appraisal->id) }}" 
                                   class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    HR Review →
                                </a>
                            @elseif(auth()->user()->isCEO() && $appraisal->status === 'ceo_review')
                                <a href="{{ route('appraisals.ceoReview', $appraisal->id) }}" 
                                   class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    CEO Review →
                                </a>
                            @elseif(auth()->user()->isManager() && $appraisal->status === 'submitted')
                                <a href="{{ route('appraisals.show', $appraisal->id) }}" 
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    Manager Review →
                                </a>
                            @else
                                <a href="{{ route('appraisals.show', $appraisal->id) }}" 
                                   class="text-orange-600 hover:text-orange-700 font-medium transition-colors">
                                    View Details →
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- User's Appraisals -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-orange-600">My Appraisals</h2>
            </div>
            
            @if($userAppraisals->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($userAppraisals as $appraisal)
                        <div class="px-6 py-4 flex justify-between items-center hover:bg-gray-50 transition-colors">
                            <div>
                                <h3 class="font-medium text-gray-900">{{ $appraisal->template->name }}</h3>
                                <p class="text-sm text-orange-600 font-medium">{{ $appraisal->template->period }}</p>
                                <div class="flex items-center space-x-4 mt-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                        @if($appraisal->status === 'completed') bg-green-100 text-green-800
                                        @elseif($appraisal->status === 'submitted') bg-blue-100 text-blue-800
                                        @elseif($appraisal->status === 'manager_review') bg-purple-100 text-purple-800
                                        @elseif($appraisal->status === 'hr_review') bg-indigo-100 text-indigo-800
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
                               class="text-orange-600 hover:text-orange-700 font-medium transition-colors">
                                View Details →
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="px-6 py-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-gray-500 mt-2">No appraisals found.</p>
                    <p class="text-sm text-gray-400">Your completed appraisals will appear here.</p>
                </div>
            @endif
        </div>
    </div>
    @endif
</div>