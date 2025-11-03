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
                    <div class="px-6 py-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <h4 class="font-medium text-gray-900">{{ $template->name }}</h4>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($template->status === 'active') bg-green-100 text-green-800
                                        @elseif($template->status === 'expired') bg-red-100 text-red-800
                                        @elseif($template->status === 'scheduled') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($template->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">{{ $template->period }}</p>
                                @if($template->description)
                                    <p class="text-sm text-gray-500 mt-1">{{ $template->description }}</p>
                                @endif
                                <div class="text-xs text-gray-500 mt-2">
                                    <span>Start: {{ $template->start_date->format('M d, Y H:i') }}</span> • 
                                    <span>Deadline: {{ $template->deadline->format('M d, Y H:i') }}</span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    Submissions: {{ $template->employeeGoals->where('status', 'submitted')->count() }} submitted, 
                                    {{ $template->employeeGoals->where('status', 'draft')->count() }} drafts
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-2">
                                @if(!$template->is_published)
                                    <button wire:click="publishTemplate({{ $template->id }})" 
                                            wire:loading.attr="disabled"
                                            wire:loading.class="opacity-50 cursor-not-allowed"
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                        <span wire:loading.remove wire:target="publishTemplate">Publish & Activate</span>
                                        <span wire:loading wire:target="publishTemplate">Publishing...</span>
                                    </button>
                                @elseif($template->is_active)
                                    <button wire:click="deactivateTemplate({{ $template->id }})" 
                                            class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-sm">
                                        Deactivate
                                    </button>
                                @endif
                                
                                <a href="/goals/{{ $template->id }}/submissions" 
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                    View Submissions ({{ $template->employeeGoals->where('status', 'submitted')->count() }})
                                </a>
                                
                                @if($template->employeeGoals->count() === 0)
                                    <button wire:click="deleteTemplate({{ $template->id }})" 
                                            onclick="return confirm('Are you sure you want to delete this template?')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                        Delete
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