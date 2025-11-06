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
            $existingAppraisal = $userAppraisals->where('template_id', $activeTemplate->id)->first();
            $draftAppraisal = $userAppraisals->where('template_id', $activeTemplate->id)->where('status', 'draft')->first();
        @endphp
        
        <!-- STANDALONE PERFORMANCE REVIEW CARD - COMPLETELY INDEPENDENT -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl border border-orange-200 overflow-hidden mb-16 transform hover:scale-[1.02] transition-all duration-300">
            <div class="bg-gradient-to-r from-orange-300 via-orange-400 to-orange-500 px-6 py-4 cursor-pointer" wire:click="createAppraisal">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mr-3 shadow-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">
                                @if($existingAppraisal && $existingAppraisal->status !== 'draft')
                                    View Your Review
                                @elseif($draftAppraisal)
                                    Continue Your Review
                                @else
                                    Performance Review
                                @endif
                            </h3>
                            <p class="text-orange-50 text-sm font-medium">{{ $activeTemplate->name }} • {{ $activeTemplate->period }}</p>
                        </div>
                    </div>
                    @if($existingAppraisal && $existingAppraisal->status !== 'draft')
                        <div class="text-right">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-white/20 backdrop-blur-sm text-white shadow-lg">
                                @if($existingAppraisal->status === 'submitted') 
                                    <div class="w-1.5 h-1.5 bg-yellow-300 rounded-full mr-1.5 animate-pulse"></div>
                                    Under Review
                                @elseif($existingAppraisal->status === 'ceo_review') 
                                    <div class="w-1.5 h-1.5 bg-purple-300 rounded-full mr-1.5 animate-pulse"></div>
                                    CEO Review
                                @elseif($existingAppraisal->status === 'hr_final_review') 
                                    <div class="w-1.5 h-1.5 bg-blue-300 rounded-full mr-1.5 animate-pulse"></div>
                                    HR Review
                                @elseif($existingAppraisal->status === 'completed') 
                                    <div class="w-1.5 h-1.5 bg-green-300 rounded-full mr-1.5"></div>
                                    Completed
                                @endif
                            </span>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="px-6 py-4 bg-gradient-to-b from-white to-orange-50/70 cursor-pointer" wire:click="createAppraisal">
                <div class="flex items-center justify-between">
                    <div class="flex-1 mr-4">
                        <p class="text-gray-600 font-medium text-sm">
                            @if($existingAppraisal && $existingAppraisal->status !== 'draft')
                                Review your submitted performance evaluation
                            @elseif($draftAppraisal)
                                Continue working on your performance evaluation
                            @else
                                Start your performance evaluation for this period
                            @endif
                        </p>
                    </div>
                
                <button wire:click="createAppraisal" 
                        class="bg-gradient-to-r from-orange-400 to-orange-500 hover:from-orange-500 hover:to-orange-600 text-white px-4 py-2 rounded-lg text-sm font-bold transition-all duration-300 inline-flex items-center shadow-lg hover:shadow-xl transform hover:scale-105">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($existingAppraisal && $existingAppraisal->status !== 'draft')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 616 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        @elseif($draftAppraisal)
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        @endif
                    </svg>
                    @if($existingAppraisal && $existingAppraisal->status !== 'draft')
                        View Review
                    @elseif($draftAppraisal)
                        Continue Review
                    @else
                        Start Review
                    @endif
                </button>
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

    <!-- COMPLETELY SEPARATE OKR SECTION - INDEPENDENT FROM APPRAISAL -->
    @if($activeGoalTemplate && $activeGoalTemplate->isAvailableForSubmission())
        @php
            $userGoal = $userGoals->where('goal_template_id', $activeGoalTemplate->id)->first();
        @endphp
        
        <!-- STANDALONE OKR CARD - NO CONNECTION TO APPRAISAL CARD -->
        <div class="mt-16 bg-white rounded-2xl shadow-lg hover:shadow-xl border border-gray-200 overflow-hidden transform hover:scale-[1.02] transition-all duration-300">
            <!-- Compact Header -->
            <div class="bg-gradient-to-r from-slate-600 to-slate-700 px-6 py-4 cursor-pointer" wire:click="accessGoalForm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mr-3 shadow-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">
                                @if($userGoal && $userGoal->status === 'submitted')
                                    OKR Submitted
                                @elseif($userGoal && $userGoal->status === 'draft')
                                    Continue OKR
                                @else
                                    Quarterly OKR
                                @endif
                            </h3>
                            <p class="text-slate-100 text-sm font-medium">{{ $activeGoalTemplate->name }} • {{ $activeGoalTemplate->period }}</p>
                        </div>
                    </div>
                    @if($userGoal && $userGoal->status === 'submitted')
                        <div class="text-right">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-white/20 backdrop-blur-sm text-white shadow-lg">
                                <div class="w-1.5 h-1.5 bg-green-300 rounded-full mr-1.5 animate-pulse"></div>
                                Submitted
                            </span>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Compact Content Area -->
            <div class="px-6 py-4 bg-gradient-to-b from-white to-slate-50/30 cursor-pointer" wire:click="accessGoalForm">
                @if($userGoal && $userGoal->status === 'submitted')
                    <div class="flex items-center justify-between">
                        <div class="flex items-center text-sm text-gray-700">
                            <div class="w-6 h-6 bg-green-100 rounded-lg flex items-center justify-center mr-3 shadow-sm">
                                <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="font-bold">Submitted {{ $userGoal->submitted_at->format('M d, Y') }}</span>
                                <span class="block text-xs text-gray-500">HR will review and provide feedback</span>
                            </div>
                        </div>
                        <button wire:click="accessGoalForm" 
                                class="bg-gradient-to-r from-slate-600 to-slate-700 hover:from-slate-700 hover:to-slate-800 text-white px-4 py-2 rounded-lg text-sm font-bold transition-all duration-300 inline-flex items-center shadow-lg hover:shadow-xl transform hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 616 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View
                        </button>
                    </div>
                @else
                    <div class="flex items-center justify-between">
                        <div class="flex-1 mr-6">
                            <p class="text-gray-700 font-medium text-base">
                                @if($userGoal && $userGoal->status === 'draft')
                                    Continue setting your objectives and key results
                                @else
                                    Set your objectives and key results for this quarter
                                @endif
                            </p>
                            <div class="flex items-center text-sm text-gray-500 mt-2">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Due: {{ $activeGoalTemplate->deadline->format('M d, Y') }}</span>
                                @if($activeGoalTemplate->deadline->diffInDays(now()) <= 3)
                                    <span class="ml-2 text-red-600 font-bold bg-red-50 px-2 py-1 rounded-lg">• Due soon!</span>
                                @endif
                            </div>
                        </div>
                        <button wire:click="accessGoalForm" 
                                class="bg-gradient-to-r from-slate-600 to-slate-700 hover:from-slate-700 hover:to-slate-800 text-white px-6 py-3 rounded-xl text-base font-bold transition-all duration-300 inline-flex items-center shadow-lg hover:shadow-xl transform hover:scale-105">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($userGoal && $userGoal->status === 'draft')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                @endif
                            </svg>
                            @if($userGoal && $userGoal->status === 'draft')
                                Continue
                            @else
                                Start
                            @endif
                        </button>
                    </div>
                @endif
                
                @if($activeGoalTemplate->instructions)
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-semibold text-blue-900 mb-1">Instructions</h4>
                                <p class="text-sm text-blue-800">{{ $activeGoalTemplate->instructions }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @elseif($activeGoalTemplate && $activeGoalTemplate->isExpired())
        <!-- STANDALONE EXPIRED OKR CARD - COMPLETELY SEPARATE -->
        <div class="mt-16 bg-gradient-to-r from-red-500 to-red-600 border border-red-200 rounded-2xl p-8 text-center shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300">
            <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-white mb-3">OKR Setting Period Ended</h3>
            <p class="text-white/90 text-lg">{{ $activeGoalTemplate->name }} deadline has passed ({{ $activeGoalTemplate->deadline->format('M d, Y') }})</p>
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
                            @if($appraisal->status === 'draft' && $appraisal->user_id === auth()->id())
                                <a href="{{ route('appraisals.show', $appraisal->id) }}" 
                                   class="text-orange-600 hover:text-orange-700 font-medium transition-colors">
                                    Continue Editing →
                                </a>
                            @else
                                <a href="{{ route('appraisals.view', $appraisal->id) }}" 
                                   class="text-orange-600 hover:text-orange-700 font-medium transition-colors">
                                    View Details →
                                </a>
                            @endif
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