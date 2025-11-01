<div class="max-w-6xl mx-auto py-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-blue-900">{{ $goalTemplate->name }}</h1>
                <p class="text-blue-700">{{ $goalTemplate->period }} - Goal Setting</p>
                <p class="text-sm text-blue-600">Deadline: {{ $goalTemplate->deadline->format('M d, Y H:i') }}</p>
            </div>
            <div class="text-right">
                <div class="bg-white rounded-lg p-3 shadow-sm">
                    @if($isReadOnly)
                        <div class="text-lg font-bold text-green-600">Submitted</div>
                        <div class="text-sm text-gray-600">{{ $employeeGoal->submitted_at->format('M d, Y') }}</div>
                    @else
                        <div class="text-lg font-bold text-blue-600">Draft</div>
                        <div class="text-sm text-gray-600">Auto-saved</div>
                    @endif
                </div>
            </div>
        </div>
        
        @if($goalTemplate->instructions)
            <div class="mt-4 bg-white rounded-lg p-4 border border-blue-200">
                <h3 class="font-semibold text-blue-900 mb-2">Instructions:</h3>
                <p class="text-blue-800">{{ $goalTemplate->instructions }}</p>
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

    <!-- Goals Form -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-blue-50">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-blue-900">Your Quarterly Goals</h2>
                <div class="text-right">
                    <div class="text-sm text-gray-500 mb-1">Total Weightage</div>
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

        <div class="p-6">
            @foreach($goalItems as $index => $goal)
                <div class="border border-gray-200 rounded-lg p-6 mb-6 {{ $index % 2 == 0 ? 'bg-gray-50' : 'bg-white' }}">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Goal {{ $index + 1 }}</h3>
                        @if(!$isReadOnly && count($goalItems) > 1)
                            <button wire:click="removeGoalItem({{ $index }})" 
                                    class="text-red-600 hover:text-red-800 font-medium text-sm">
                                Remove Goal
                            </button>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Goal Title -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Goal Title *</label>
                            <input type="text" wire:model="goalItems.{{ $index }}.title" 
                                   {{ $isReadOnly ? 'readonly' : '' }}
                                   class="w-full border-gray-300 rounded-md {{ $isReadOnly ? 'bg-gray-100' : 'focus:border-blue-500 focus:ring-blue-500' }}"
                                   placeholder="Enter a clear, specific goal title">
                            @error("goalItems.{$index}.title") <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Category and Priority -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                            <select wire:model="goalItems.{{ $index }}.category" 
                                    {{ $isReadOnly ? 'disabled' : '' }}
                                    class="w-full border-gray-300 rounded-md {{ $isReadOnly ? 'bg-gray-100' : 'focus:border-blue-500 focus:ring-blue-500' }}">
                                <option value="Performance">Performance</option>
                                <option value="Development">Development</option>
                                <option value="Innovation">Innovation</option>
                                <option value="Leadership">Leadership</option>
                                <option value="Other">Other</option>
                            </select>
                            @error("goalItems.{$index}.category") <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Priority *</label>
                            <select wire:model="goalItems.{{ $index }}.priority" 
                                    {{ $isReadOnly ? 'disabled' : '' }}
                                    class="w-full border-gray-300 rounded-md {{ $isReadOnly ? 'bg-gray-100' : 'focus:border-blue-500 focus:ring-blue-500' }}">
                                <option value="High">High Priority</option>
                                <option value="Medium">Medium Priority</option>
                                <option value="Low">Low Priority</option>
                            </select>
                            @error("goalItems.{$index}.priority") <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Target Date and Weightage -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Target Date *</label>
                            <input type="date" wire:model="goalItems.{{ $index }}.target_date" 
                                   {{ $isReadOnly ? 'readonly' : '' }}
                                   class="w-full border-gray-300 rounded-md {{ $isReadOnly ? 'bg-gray-100' : 'focus:border-blue-500 focus:ring-blue-500' }}">
                            @error("goalItems.{$index}.target_date") <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Weightage (%) <span class="text-gray-400 text-sm">(Optional)</span></label>
                            <div class="relative">
                                <input type="number" wire:model="goalItems.{{ $index }}.weightage" 
                                       {{ $isReadOnly ? 'readonly' : '' }}
                                       class="w-full border-gray-300 rounded-md {{ $isReadOnly ? 'bg-gray-100' : 'focus:border-blue-500 focus:ring-blue-500' }} pr-8" 
                                       min="0" max="100" step="0.1" placeholder="Optional">
                                <span class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm">%</span>
                            </div>
                            @error("goalItems.{$index}.weightage") <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Goal Description *</label>
                            <textarea wire:model="goalItems.{{ $index }}.description" 
                                      {{ $isReadOnly ? 'readonly' : '' }}
                                      rows="3"
                                      class="w-full border-gray-300 rounded-md {{ $isReadOnly ? 'bg-gray-100' : 'focus:border-blue-500 focus:ring-blue-500' }}"
                                      placeholder="Provide a detailed description of what you want to achieve..."></textarea>
                            @error("goalItems.{$index}.description") <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Success Criteria -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Success Criteria *</label>
                            <textarea wire:model="goalItems.{{ $index }}.success_criteria" 
                                      {{ $isReadOnly ? 'readonly' : '' }}
                                      rows="3"
                                      class="w-full border-gray-300 rounded-md {{ $isReadOnly ? 'bg-gray-100' : 'focus:border-blue-500 focus:ring-blue-500' }}"
                                      placeholder="How will you measure success? What specific outcomes will indicate goal achievement?"></textarea>
                            @error("goalItems.{$index}.success_criteria") <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Add Goal Button -->
            @if(!$isReadOnly)
                <div class="text-center mb-6">
                    <button wire:click="addGoalItem" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
                        <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Another Goal
                    </button>
                </div>
            @endif

            <!-- Weightage is now optional -->
        </div>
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
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                    <span wire:loading.remove wire:target="saveDraft">Save Draft</span>
                    <span wire:loading wire:target="saveDraft">Saving...</span>
                </button>
                
                <button wire:click="submitGoals" 
                        wire:loading.attr="disabled"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                    <span wire:loading.remove wire:target="submitGoals">Submit Goals to HR</span>
                    <span wire:loading wire:target="submitGoals">Submitting...</span>
                </button>
            </div>
        </div>
    @else
        <div class="flex justify-center mt-8">
            <a href="{{ route('dashboard') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                ← Back to Dashboard
            </a>
        </div>
    @endif
</div>