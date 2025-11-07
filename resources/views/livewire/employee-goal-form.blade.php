<div class="max-w-6xl mx-auto py-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-orange-50 to-orange-100 border border-orange-200 rounded-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $goalTemplate->name }}</h1>
                <p class="text-gray-700">{{ $goalTemplate->period }} - OKR (Objectives and Key Results) Setting</p>
                <p class="text-sm text-gray-600">Deadline: {{ $goalTemplate->deadline->format('M d, Y H:i') }}</p>
            </div>
            <div class="text-right">
                <div class="bg-white rounded-lg p-3 shadow-sm">
                    @if($isReadOnly)
                        <div class="text-lg font-bold text-green-600">Submitted</div>
                        <div class="text-sm text-gray-600">{{ $employeeGoal->submitted_at->format('M d, Y') }}</div>
                    @else
                        <div class="text-lg font-bold text-orange-600">Draft</div>
                        <div class="text-sm text-gray-600">Auto-saved</div>
                    @endif
                </div>
            </div>
        </div>
        
        @if($goalTemplate->instructions)
            <div class="mt-4 bg-white rounded-lg p-4 border border-orange-200">
                <h3 class="font-semibold text-gray-900 mb-2">Instructions:</h3>
                <p class="text-gray-800">{{ $goalTemplate->instructions }}</p>
            </div>
        @endif
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <p class="text-green-800 font-medium">{{ session('message') }}</p>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded-r-lg">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-red-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="text-red-800">{{ session('error') }}</div>
            </div>
        </div>
    @endif

    <!-- OKR Table Form -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-orange-50">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-900">2025 Staff OKR (Objectives and Key Results) Work Plan</h2>
                <div class="text-right">
                    <div class="text-sm text-gray-500 mb-1">Total Weight</div>
                    <div class="text-xl font-semibold {{ $this->totalWeightage == 100 ? 'text-green-600' : 'text-orange-600' }}">
                        {{ $this->totalWeightage }}%
                        @if($this->totalWeightage == 100)
                            <svg class="inline w-5 h-5 text-green-500 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-orange-600 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold border-r border-orange-500 w-1/3">Objective</th>
                        <th class="px-4 py-3 text-left font-semibold border-r border-orange-500 w-1/3">Key Results</th>
                        <th class="px-4 py-3 text-center font-semibold border-r border-orange-500 w-20">Assessment Weightage</th>
                        <th class="px-4 py-3 text-center font-semibold w-24">Rating (1-5)</th>
                        @if(!$isReadOnly)
                            <th class="px-4 py-3 text-center font-semibold w-16">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($goalItems as $index => $goal)
                        <tr class="border-b border-gray-200 {{ $index % 2 == 0 ? 'bg-gray-50' : 'bg-white' }} hover:bg-orange-50">
                            <!-- Key Result (SMART Goal) -->
                            <td class="px-4 py-4 border-r border-gray-200 align-top">
                                <textarea wire:model="goalItems.{{ $index }}.title" 
                                          {{ $isReadOnly ? 'readonly' : '' }}
                                          rows="4"
                                          class="w-full border-0 bg-transparent resize-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm"
                                          placeholder="Enter your SMART goal (Specific, Measurable, Achievable, Relevant, Time-bound)"></textarea>
                                @error("goalItems.{$index}.title") 
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div> 
                                @enderror
                            </td>
                            
                            <!-- Action Items/Initiatives -->
                            <td class="px-4 py-4 border-r border-gray-200 align-top">
                                <textarea wire:model="goalItems.{{ $index }}.description" 
                                          {{ $isReadOnly ? 'readonly' : '' }}
                                          rows="4"
                                          class="w-full border-0 bg-transparent resize-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm"
                                          placeholder="List specific actions and initiatives you will take to achieve this goal"></textarea>
                                @error("goalItems.{$index}.description") 
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div> 
                                @enderror
                            </td>
                            
                            <!-- Weight (%) -->
                            <td class="px-4 py-4 border-r border-gray-200 align-top text-center">
                                <div class="relative">
                                    <input type="number" wire:model="goalItems.{{ $index }}.weightage" 
                                           {{ $isReadOnly ? 'readonly' : '' }}
                                           class="w-16 text-center border-0 bg-transparent focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm font-semibold" 
                                           min="0" max="100" step="1" placeholder="10">
                                    <span class="text-xs text-gray-500">%</span>
                                </div>
                                @error("goalItems.{$index}.weightage") 
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div> 
                                @enderror
                            </td>
                            
                            <!-- Success Metrics -->
                            <td class="px-4 py-4 align-top {{ !$isReadOnly ? 'border-r border-gray-200' : '' }}">
                                <textarea wire:model="goalItems.{{ $index }}.success_criteria" 
                                          {{ $isReadOnly ? 'readonly' : '' }}
                                          rows="4"
                                          class="w-full border-0 bg-transparent resize-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm"
                                          placeholder="Define measurable outcomes and KPIs that will indicate successful achievement"></textarea>
                                @error("goalItems.{$index}.success_criteria") 
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div> 
                                @enderror
                            </td>
                            
                            <!-- Actions -->
                            @if(!$isReadOnly)
                                <td class="px-4 py-4 align-top text-center">
                                    @if(count($goalItems) > 1)
                                        <button wire:click="removeGoalItem({{ $index }})" 
                                                class="text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-50"
                                                title="Remove this OKR">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Add OKR Button -->
        @if(!$isReadOnly)
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <button wire:click="addGoalItem" 
                        class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg font-medium text-sm">
                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Add New OKR
                </button>
            </div>
        @endif
    </div>

    <!-- Action Buttons -->
    @if(!$isReadOnly)
        <div class="flex justify-between items-center mt-8">
            <a href="{{ route('dashboard') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                ← Back to Dashboard
            </a>
            
            <div class="flex space-x-3">
                <button wire:click="saveDraft" 
                        wire:loading.attr="disabled"
                        class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                    <span wire:loading.remove wire:target="saveDraft">Save Draft</span>
                    <span wire:loading wire:target="saveDraft">Saving...</span>
                </button>
                
                <button wire:click="submitGoals" 
                        wire:loading.attr="disabled"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                    <span wire:loading.remove wire:target="submitGoals">Submit OKR to HR</span>
                    <span wire:loading wire:target="submitGoals">Submitting...</span>
                </button>
            </div>
        </div>
    @else
        <div class="flex justify-center mt-8">
            <a href="{{ route('dashboard') }}" 
               class="bg-orange-600 hover:bg-orange-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                ← Back to Dashboard
            </a>
        </div>
    @endif
</div>