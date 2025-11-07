<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">OKR (Objectives and Key Results) Management</h2>
            <p class="text-gray-600">Manage quarterly OKR templates and employee submissions</p>
        </div>
        <button wire:click="$toggle('showCreateForm')" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            {{ $showCreateForm ? 'Cancel' : 'Create OKR Template' }}
        </button>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('message') }}
        </div>
    @endif
    
    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- Create Goal Template Form -->
    @if($showCreateForm)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Create OKR Template</h3>
            
            <form wire:submit.prevent="createGoalTemplate" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Template Name *</label>
                        <input type="text" wire:model="name" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Q1 2025 OKR">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Period *</label>
                        <input type="text" wire:model="period" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Q1 2025">
                        @error('period') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                        <input type="datetime-local" wire:model="start_date" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deadline *</label>
                        <input type="datetime-local" wire:model="deadline" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('deadline') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea wire:model="description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Brief description of this OKR setting period..."></textarea>
                    @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Instructions for Employees</label>
                    <textarea wire:model="instructions" rows="4"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Provide clear instructions on how employees should set their OKR..."></textarea>
                    @error('instructions') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" wire:click="$set('showCreateForm', false)" 
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        Create Template
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Goal Templates List -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">OKR Templates</h3>
        </div>
        
        @if($templates->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($templates as $template)
                    <div class="px-4 sm:px-6 py-4">
                        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                    <h4 class="font-medium text-gray-900 break-words">{{ $template->name }}</h4>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap
                                        @if($template->status === 'active') bg-green-100 text-green-800
                                        @elseif($template->status === 'expired') bg-red-100 text-red-800
                                        @elseif($template->status === 'scheduled') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($template->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">{{ $template->period }}</p>
                                @if($template->description)
                                    <p class="text-sm text-gray-500 mt-1 break-words">{{ $template->description }}</p>
                                @endif
                                <div class="text-xs text-gray-500 mt-2 flex flex-col sm:flex-row sm:gap-2">
                                    <span>Start: {{ $template->start_date->format('M d, Y H:i') }}</span>
                                    <span class="hidden sm:inline">•</span>
                                    <span>Deadline: {{ $template->deadline->format('M d, Y H:i') }}</span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    Submissions: {{ $template->employeeGoals->where('status', 'submitted')->count() }} submitted, 
                                    {{ $template->employeeGoals->where('status', 'draft')->count() }} drafts
                                </div>
                            </div>
                            
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                @if(!$template->is_published)
                                    <button 
                                        wire:click="publishTemplate({{ $template->id }})" 
                                        wire:loading.attr="disabled"
                                        wire:target="publishTemplate({{ $template->id }})"
                                        class="bg-green-600 hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed text-white px-3 py-2 rounded text-sm flex items-center justify-center gap-2 whitespace-nowrap transition-all">
                                        <span wire:loading.remove wire:target="publishTemplate({{ $template->id }})">
                                            Publish & Activate
                                        </span>
                                        <span wire:loading wire:target="publishTemplate({{ $template->id }})" class="flex items-center gap-2">
                                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Publishing...
                                        </span>
                                    </button>
                                @elseif($template->is_active)
                                    <button 
                                        wire:click="deactivateTemplate({{ $template->id }})" 
                                        wire:loading.attr="disabled"
                                        wire:target="deactivateTemplate({{ $template->id }})"
                                        class="bg-yellow-600 hover:bg-yellow-700 disabled:opacity-50 text-white px-3 py-2 rounded text-sm whitespace-nowrap transition-all">
                                        <span wire:loading.remove wire:target="deactivateTemplate({{ $template->id }})">
                                            Deactivate
                                        </span>
                                        <span wire:loading wire:target="deactivateTemplate({{ $template->id }})">
                                            Deactivating...
                                        </span>
                                    </button>
                                @endif
                                
                                <a href="/goals/{{ $template->id }}/submissions" 
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-sm text-center whitespace-nowrap transition-all">
                                    View Submissions ({{ $template->employeeGoals->where('status', 'submitted')->count() }})
                                </a>
                                
                                @if($template->employeeGoals->count() === 0)
                                    <button 
                                        wire:click="deleteTemplate({{ $template->id }})" 
                                        wire:loading.attr="disabled"
                                        wire:target="deleteTemplate({{ $template->id }})"
                                        onclick="return confirm('Are you sure you want to delete this template?')"
                                        class="bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white px-3 py-2 rounded text-sm whitespace-nowrap transition-all">
                                        <span wire:loading.remove wire:target="deleteTemplate({{ $template->id }})">
                                            Delete
                                        </span>
                                        <span wire:loading wire:target="deleteTemplate({{ $template->id }})">
                                            Deleting...
                                        </span>
                                    </button>
                                @endif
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
                <p class="text-gray-500 mt-2">No OKR templates created yet.</p>
                <p class="text-sm text-gray-400">Create your first OKR template to get started.</p>
            </div>
        @endif
    </div>
</div>