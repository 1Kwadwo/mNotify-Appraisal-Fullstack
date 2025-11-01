<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Goal Submissions</h2>
            <p class="text-gray-600">{{ $goalTemplate->name }} - {{ $goalTemplate->period }}</p>
        </div>
        <a href="{{ route('dashboards.hr', ['tab' => 'goals']) }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
            ← Back to Goal Management
        </a>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Submitted Goals</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $submittedGoals->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Draft Goals</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $draftGoals->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Employees</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $submittedGoals->count() + $draftGoals->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Submitted Goals -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Submitted Goals</h3>
        </div>
        
        @if($submittedGoals->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($submittedGoals as $employeeGoal)
                    <div class="px-6 py-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <h4 class="font-medium text-gray-900">{{ $employeeGoal->user->name }}</h4>
                                    <span class="text-sm text-gray-500">{{ $employeeGoal->user->email }}</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Submitted
                                    </span>
                                </div>
                                <div class="text-sm text-gray-600 mt-1">
                                    <span>{{ $employeeGoal->goalItems->count() }} goals</span> • 
                                    <span>Submitted: {{ $employeeGoal->submitted_at->format('M d, Y H:i') }}</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-2">
                                <button wire:click="viewGoalDetails({{ $employeeGoal->id }})" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                    View Goals
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-gray-500 mt-2">No goals submitted yet.</p>
            </div>
        @endif
    </div>

    <!-- Draft Goals (for reference) -->
    @if($draftGoals->count() > 0)
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Draft Goals (Not Submitted)</h3>
            </div>
            
            <div class="divide-y divide-gray-200">
                @foreach($draftGoals as $employeeGoal)
                    <div class="px-6 py-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <h4 class="font-medium text-gray-900">{{ $employeeGoal->user->name }}</h4>
                                    <span class="text-sm text-gray-500">{{ $employeeGoal->user->email }}</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Draft
                                    </span>
                                </div>
                                <div class="text-sm text-gray-600 mt-1">
                                    <span>{{ $employeeGoal->goalItems->count() }} goals</span> • 
                                    <span>Last updated: {{ $employeeGoal->updated_at->format('M d, Y H:i') }}</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-2">
                                <button wire:click="viewGoalDetails({{ $employeeGoal->id }})" 
                                        class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm">
                                    View Draft
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Goal Details Modal -->
    @if($showGoalDetails && $selectedGoal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">
                        {{ $selectedGoal->user->name }}'s Goals - {{ $goalTemplate->period }}
                    </h3>
                    <button wire:click="closeGoalDetails" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-6">
                    @foreach($selectedGoal->goalItems as $index => $goal)
                        <div class="border border-gray-200 rounded-lg p-4 {{ $index % 2 == 0 ? 'bg-gray-50' : 'bg-white' }}">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Goal {{ $index + 1 }}: {{ $goal->title }}</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <strong class="text-gray-700">Category:</strong>
                                    <span class="ml-2">{{ $goal->category }}</span>
                                </div>
                                <div>
                                    <strong class="text-gray-700">Priority:</strong>
                                    <span class="ml-2">{{ $goal->priority }}</span>
                                </div>
                                <div>
                                    <strong class="text-gray-700">Target Date:</strong>
                                    <span class="ml-2">{{ $goal->target_date ? $goal->target_date->format('M d, Y') : 'Not specified' }}</span>
                                </div>
                                @if($goal->weightage)
                                    <div>
                                        <strong class="text-gray-700">Weightage:</strong>
                                        <span class="ml-2">{{ $goal->weightage }}%</span>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="mt-4">
                                <strong class="text-gray-700">Description:</strong>
                                <p class="mt-1 text-gray-600">{{ $goal->description }}</p>
                            </div>
                            
                            <div class="mt-4">
                                <strong class="text-gray-700">Success Criteria:</strong>
                                <p class="mt-1 text-gray-600">{{ $goal->success_criteria }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeGoalDetails" 
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Simplified HR view - no approval/revision needed -->
</div>