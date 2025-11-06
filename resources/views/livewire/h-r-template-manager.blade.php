<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Quarterly Appraisal Templates</h2>
            <p class="text-gray-600">Manage quarterly performance review templates</p>
        </div>
        <button wire:click="$toggle('showCreateForm')" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            {{ $showCreateForm ? 'Cancel' : 'Create New Quarter' }}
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

    <!-- Create Template Form -->
    @if($showCreateForm)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Create Quarterly Template</h3>
            
            <form wire:submit.prevent="createTemplate" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Template Name *</label>
                        <input type="text" wire:model="name" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Q4 2024 Performance Review">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Period *</label>
                        <input type="text" wire:model="period" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Q4 2024">
                        @error('period') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">KPI Weight (%) *</label>
                        <input type="number" wire:model="kpi_weight" min="0" max="100" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('kpi_weight') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Competency Weight (%) *</label>
                        <input type="number" wire:model="competency_weight" min="0" max="100" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('competency_weight') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" wire:model="is_active" 
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label class="ml-2 block text-sm text-gray-700">
                        Set as active template (employees can start appraisals)
                    </label>
                </div>

                <div class="flex space-x-3">
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        Create Template
                    </button>
                    <button type="button" wire:click="$set('showCreateForm', false)" 
                            class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Templates List -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold">Existing Templates</h3>
        </div>
        
        @if($templates->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($templates as $template)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <h4 class="font-medium text-gray-900">{{ $template->name }}</h4>
                                    @if($template->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500">{{ $template->period }}</p>
                                <div class="text-xs text-gray-400 mt-1">
                                    KPI: {{ $template->kpi_weight }}% • Competencies: {{ $template->competency_weight }}%
                                    • Created: {{ $template->created_at->format('M d, Y') }}
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $template->appraisals()->count() }} appraisals created
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-2">
                                <!-- Publish/Unpublish Button -->
                                @if($template->is_published)
                                    <button wire:click="unpublishTemplate({{ $template->id }})" 
                                            onclick="return confirm('Are you sure you want to unpublish this template? Employees will no longer receive notifications about it.')"
                                            class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1 rounded text-sm">
                                        Unpublish
                                    </button>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        Published
                                    </span>
                                @else
                                    <button wire:click="publishTemplate({{ $template->id }})" 
                                            onclick="return confirm('Are you sure you want to publish this template? All employees will receive email notifications to complete their appraisals.')"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                        📧 Publish & Notify
                                    </button>
                                @endif

                                @if($template->is_active)
                                    <button wire:click="deactivateTemplate({{ $template->id }})" 
                                            onclick="return confirm('Are you sure you want to deactivate this template? This will make it unavailable for new appraisals.')"
                                            class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1 rounded text-sm">
                                        Deactivate
                                    </button>
                                @else
                                    <button wire:click="toggleActive({{ $template->id }})" 
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                        Activate
                                    </button>
                                @endif
                                
                                @if($template->appraisals()->count() === 0)
                                    <button wire:click="deleteTemplate({{ $template->id }})" 
                                            onclick="return confirm('Are you sure you want to delete this template?')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                        Delete
                                    </button>
                                @else
                                    <span class="text-sm text-gray-500 italic">
                                        Cannot delete ({{ $template->appraisals()->count() }} appraisals exist)
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <p class="text-gray-500">No templates created yet.</p>
            </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="font-medium text-blue-900 mb-2">Quick Actions</h3>
        <div class="space-y-2 text-sm text-blue-800">
            <p>• <strong>Active Template:</strong> Only one template can be active at a time</p>
            <p>• <strong>Employee Access:</strong> Employees can only start appraisals for active templates</p>
            <p>• <strong>Quarterly Cycle:</strong> Create templates for each quarter (Q1, Q2, Q3, Q4)</p>
            <p>• <strong>Weight Distribution:</strong> KPI + Competency weights must equal 100%</p>
        </div>
    </div>
</div>