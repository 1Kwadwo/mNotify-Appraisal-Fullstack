<div class="min-h-screen bg-gray-50">
    <!-- Custom Professional Styles -->
    <style>
        .mnotify-gradient {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ff8c42 100%);
        }
        .mnotify-shadow {
            box-shadow: 0 4px 12px -2px rgba(255, 107, 53, 0.08);
        }
        .section-card {
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
        }
        .section-card:hover {
            border-color: #ff6b35;
            box-shadow: 0 4px 12px -2px rgba(255, 107, 53, 0.1);
        }
        .section-card.active {
            border-color: #ff6b35;
            background-color: #fff7ed;
        }
        .table-row:hover {
            background-color: #fafafa;
        }
        .input-focus:focus {
            border-color: #ff6b35;
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
        }
        .progress-bar {
            background: linear-gradient(90deg, #ff6b35 0%, #f7931e 100%);
        }
        .status-indicator {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .btn-primary {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            border: none;
            color: white;
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px -2px rgba(255, 107, 53, 0.3);
        }
        .btn-secondary {
            background: white;
            border: 1px solid #d1d5db;
            color: #374151;
            transition: all 0.2s ease;
        }
        .btn-secondary:hover {
            border-color: #ff6b35;
            color: #ff6b35;
        }
    </style>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Professional Header -->
        <div class="bg-white rounded-lg shadow-sm border mb-8">
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 mnotify-gradient rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-semibold text-gray-900">Performance Appraisal</h1>
                            <p class="text-gray-600">{{ $appraisal->template->name }} - {{ $appraisal->template->period }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-4 lg:mt-0">
                        <div class="bg-gray-50 rounded-lg p-4 border">
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">{{ $appraisal->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $appraisal->user->department ?? 'N/A' }}</p>
                                <div class="mt-2">
                                    <span class="status-indicator
                                        @if($appraisal->status === 'draft') bg-gray-100 text-gray-700
                                        @elseif($appraisal->status === 'submitted') bg-blue-100 text-blue-700
                                        @else bg-yellow-100 text-yellow-700 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $appraisal->status)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Status and Action Bar -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <!-- Status Badge -->
                    <div class="mb-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <span class="status-indicator {{ $this->getStatusBadgeClass() }}">
                                    {{ $this->getStatusText() }}
                                </span>
                                @if($appraisal->returned_to_employee_at)
                                    <span class="text-sm text-gray-500">
                                        Returned on {{ $appraisal->returned_to_employee_at->format('M j, Y \a\t g:i A') }}
                                    </span>
                                @endif
                            </div>
                            @if(!$isReadOnly)
                                <div class="text-sm text-gray-600">
                                    <span class="font-medium">Progress:</span> 
                                    <span class="font-semibold text-orange-600">{{ $this->getOverallProgress() }}%</span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Workflow Status Message -->
                        @if($this->getWorkflowStatusMessage())
                            <div class="mt-3 p-3 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg">
                                <p class="text-blue-800 text-sm">{{ $this->getWorkflowStatusMessage() }}</p>
                                @if($appraisal->return_reason)
                                    <div class="mt-2 p-2 bg-orange-50 border border-orange-200 rounded">
                                        <p class="text-sm font-medium text-orange-800">Feedback from manager:</p>
                                        <p class="text-sm text-orange-700 mt-1">{{ $appraisal->return_reason }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    @if(!$isReadOnly && ($appraisal->status === 'draft' || $appraisal->status === 'returned'))
                        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                            <div class="flex items-center space-x-6">
                                <div class="text-sm text-gray-500">
                                    Auto-save: 
                                    <span class="font-medium 
                                        @if($autoSaveStatus === 'saved') text-green-600
                                        @elseif($autoSaveStatus === 'saving') text-yellow-600
                                        @else text-red-600 @endif">
                                        {{ ucfirst($autoSaveStatus) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <button wire:click="saveDraft" 
                                        wire:loading.attr="disabled"
                                        wire:loading.class="opacity-50"
                                        class="btn-secondary px-4 py-2 rounded-lg font-medium">
                                    <svg wire:loading.remove wire:target="saveDraft" class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                                    </svg>
                                    <svg wire:loading wire:target="saveDraft" class="animate-spin w-4 h-4 mr-2 inline" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span wire:loading.remove wire:target="saveDraft">Save Draft</span>
                                    <span wire:loading wire:target="saveDraft">Saving...</span>
                                </button>
                                
                                @if($this->isReadyForSubmission())
                                    <button wire:click="submitAppraisal" 
                                            wire:loading.attr="disabled"
                                            wire:loading.class="opacity-50"
                                            class="btn-primary px-6 py-2 rounded-lg font-medium">
                                        <svg wire:loading.remove wire:target="submitAppraisal" class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                        </svg>
                                        <span wire:loading.remove wire:target="submitAppraisal">
                                            @if($appraisal->status === 'returned') Re-submit Appraisal @else Submit Appraisal @endif
                                        </span>
                                        <span wire:loading wire:target="submitAppraisal">Submitting...</span>
                                    </button>
                                @else
                                    <div class="text-sm text-gray-500 bg-gray-100 px-3 py-2 rounded-lg">
                                        Complete all sections to submit
                                    </div>
                                @endif
                            </div>
                        </div>
                    @elseif($isReadOnly)
                        <div class="text-center py-4">
                            <div class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                This appraisal is read-only
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Manager Review Actions -->
        @if(Auth::user()->isManager() || Auth::user()->isHR() || Auth::user()->isCEO())
            @livewire('manager-review-actions', ['appraisal' => $appraisal], key('manager-actions-'.$appraisal->id))
        @endif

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
                    <div class="text-red-800">{!! session('error') !!}</div>
                </div>
            </div>
        @endif

        <!-- Professional Section Navigation -->
        <div class="bg-white rounded-lg shadow-sm border mb-8 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Appraisal Sections</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Part A: KPIs -->
                <button wire:click="switchSection('part-a')" 
                        class="section-card p-4 rounded-lg text-left
                        @if($currentSection === 'part-a') active @endif">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 bg-blue-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm">
                            A
                        </div>
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                            {{ $this->isManager ? '45%' : '60%' }}
                        </span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Key Performance Indicators</h3>
                    <p class="text-sm text-gray-600 mb-3">Objectives and measurable results</p>
                    @php $kpiStatus = $this->getSectionCompletionStatus('kpi'); @endphp
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="progress-bar h-2 rounded-full transition-all duration-300" 
                             style="width: {{ $kpiStatus['progress'] }}%"></div>
                    </div>
                    <div class="text-xs text-gray-500 mt-1">{{ $kpiStatus['progress'] }}% complete</div>
                </button>
                
                <!-- Part B: Competencies -->
                <button wire:click="switchSection('part-b')" 
                        class="section-card p-4 rounded-lg text-left
                        @if($currentSection === 'part-b') active @endif">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 bg-green-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm">
                            B
                        </div>
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                            {{ $this->isManager ? '30%' : '40%' }}
                        </span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Core Competencies</h3>
                    <p class="text-sm text-gray-600 mb-3">Professional skills and behaviors</p>
                    @php $compStatus = $this->getSectionCompletionStatus('competency'); @endphp
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="progress-bar h-2 rounded-full transition-all duration-300" 
                             style="width: {{ $compStatus['progress'] }}%"></div>
                    </div>
                    <div class="text-xs text-gray-500 mt-1">{{ $compStatus['progress'] }}% complete</div>
                </button>
                
                <!-- Part C: Training -->
                <button wire:click="switchSection('part-c')" 
                        class="section-card p-4 rounded-lg text-left
                        @if($currentSection === 'part-c') active @endif">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 bg-yellow-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm">
                            C
                        </div>
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                            Development
                        </span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Training & Development</h3>
                    <p class="text-sm text-gray-600 mb-3">Professional growth areas</p>
                    @php $trainStatus = $this->getSectionCompletionStatus('training'); @endphp
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="progress-bar h-2 rounded-full transition-all duration-300" 
                             style="width: {{ $trainStatus['progress'] }}%"></div>
                    </div>
                    <div class="text-xs text-gray-500 mt-1">{{ $trainStatus['progress'] }}% complete</div>
                </button>
                
                <!-- Part D: Managerial (if manager) -->
                @if($this->isManager)
                    <button wire:click="switchSection('part-d')" 
                            class="section-card p-4 rounded-lg text-left
                            @if($currentSection === 'part-d') active @endif">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-8 h-8 bg-purple-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm">
                                D
                            </div>
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                25%
                            </span>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-1">Managerial Skills</h3>
                        <p class="text-sm text-gray-600 mb-3">Leadership capabilities</p>
                        @php $mgmtStatus = $this->getSectionCompletionStatus('managerial'); @endphp
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="progress-bar h-2 rounded-full transition-all duration-300" 
                                 style="width: {{ $mgmtStatus['progress'] }}%"></div>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">{{ $mgmtStatus['progress'] }}% complete</div>
                    </button>
                @endif

                <!-- Part E: Goals & Objectives -->
                <button wire:click="switchSection('part-e')" 
                        class="section-card p-4 rounded-lg text-left
                        @if($currentSection === 'part-e') active @endif">
                    
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 bg-indigo-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm">
                            E
                        </div>
                        <span class="text-xs text-gray-500">{{ count($goalsData) }} goals</span>
                    </div>
                    
                    <h3 class="font-semibold text-gray-900 mb-1">Goals & Objectives</h3>
                    <p class="text-sm text-gray-600 mb-3">Quarterly goal achievements</p>
                    @php $goalsStatus = $this->getGoalsCompletionStatus(); @endphp
                    
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="progress-bar h-2 rounded-full transition-all duration-300" 
                             style="width: {{ $goalsStatus['progress'] }}%"></div>
                    </div>
                    <div class="text-xs text-gray-500 mt-1">{{ $goalsStatus['progress'] }}% complete</div>
                </button>
            </div>
        </div>

        <!-- Professional Section Content -->
        <div class="bg-white rounded-lg shadow-sm border overflow-hidden">    
        <!-- Part A: KPIs -->
            @if($currentSection === 'part-a')
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-semibold">A</span>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">Key Performance Indicators</h2>
                                <p class="text-gray-600">Define and assess your key objectives and results</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500 mb-1">Total Weightage</div>
                            <div class="text-xl font-semibold {{ $this->kpiWeightageTotal == 100 ? 'text-green-600' : 'text-orange-600' }}">
                                {{ $this->kpiWeightageTotal }}%
                                @if($this->kpiWeightageTotal == 100)
                                    <svg class="inline w-5 h-5 text-green-500 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Professional KPI Table -->
                    <div class="overflow-hidden rounded-lg border border-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Objective</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Key Results</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Assessment</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Weightage (%)</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Rating</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($this->kpiData as $index => $row)
                                        <tr class="table-row">
                                            <td class="px-4 py-3">
                                                <textarea wire:model="kpiData.{{ $index }}.objective" 
                                                        class="w-full border-gray-300 rounded-md input-focus resize-none text-sm @if($isReadOnly) bg-gray-50 @endif" 
                                                        rows="3" 
                                                        placeholder="Enter your key objective..."
                                                        @if($isReadOnly) readonly @endif></textarea>
                                            </td>
                                            <td class="px-4 py-3">
                                                <textarea wire:model="kpiData.{{ $index }}.key_results" 
                                                        class="w-full border-gray-300 rounded-md input-focus resize-none text-sm @if($isReadOnly) bg-gray-50 @endif" 
                                                        rows="3" 
                                                        placeholder="Describe measurable results..."
                                                        @if($isReadOnly) readonly @endif></textarea>
                                            </td>
                                            <td class="px-4 py-3">
                                                <textarea wire:model="kpiData.{{ $index }}.assessment_of_performance" 
                                                        class="w-full border-gray-300 rounded-md input-focus resize-none text-sm @if($isReadOnly) bg-gray-50 @endif" 
                                                        rows="3" 
                                                        placeholder="Assess your performance..."
                                                        @if($isReadOnly) readonly @endif></textarea>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="relative">
                                                    <input type="number" wire:model="kpiData.{{ $index }}.weightage" 
                                                           class="w-full border-gray-300 rounded-md input-focus text-sm pr-8 @if($isReadOnly) bg-gray-50 @endif" 
                                                           min="0" max="100" step="0.1" placeholder="0.0"
                                                           @if($isReadOnly) readonly @endif>
                                                    <span class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm">%</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <select wire:model="kpiData.{{ $index }}.rating" 
                                                        class="w-full border-gray-300 rounded-md input-focus text-sm @if($isReadOnly) bg-gray-50 @endif"
                                                        @if($isReadOnly) disabled @endif>
                                                    <option value="">Select Rating</option>
                                                    <option value="1">1 - Needs Improvement</option>
                                                    <option value="2">2 - Below Expectations</option>
                                                    <option value="3">3 - Meets Expectations</option>
                                                    <option value="4">4 - Exceeds Expectations</option>
                                                    <option value="5">5 - Outstanding</option>
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                @if(count($this->kpiData) > 1 && !$isReadOnly)
                                                    <button wire:click="removeKpiRow({{ $index }})" 
                                                            class="inline-flex items-center px-3 py-1 border border-red-300 rounded-md text-sm text-red-700 bg-red-50 hover:bg-red-100 transition-colors">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        Remove
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mt-4 flex justify-between items-center">
                        @if(!$isReadOnly)
                            <button wire:click="addKpiRow" 
                                    class="btn-primary px-4 py-2 rounded-lg font-medium">
                                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add New KPI
                            </button>
                        @else
                            <div></div>
                        @endif
                        
                        <div class="flex items-center space-x-4">
                            <div class="text-sm text-gray-600">
                                Progress: <span class="font-semibold">{{ $this->getSectionCompletionStatus('kpi')['progress'] }}%</span>
                            </div>
                            @if($this->kpiWeightageTotal != 100)
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg px-3 py-2">
                                    <p class="text-yellow-800 text-sm font-medium">
                                        Weightage must total 100% (currently {{ $this->kpiWeightageTotal }}%)
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Part B: Competencies -->
            @if($currentSection === 'part-b')
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-semibold">B</span>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">Core Competencies</h2>
                                <p class="text-gray-600">Evaluate your professional skills and behaviors</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500 mb-1">Total Weightage</div>
                            <div class="text-xl font-semibold {{ $this->competencyWeightageTotal == 100 ? 'text-green-600' : 'text-orange-600' }}">
                                {{ $this->competencyWeightageTotal }}%
                                @if($this->competencyWeightageTotal == 100)
                                    <svg class="inline w-5 h-5 text-green-500 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Professional Competency Table -->
                    <div class="overflow-hidden rounded-lg border border-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Competency</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Description</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Self Assessment</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Weightage (%)</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Rating</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($this->competencyData as $index => $row)
                                        <tr class="table-row">
                                            <td class="px-4 py-3">
                                                <input type="text" wire:model="competencyData.{{ $index }}.competency_name" 
                                                       class="w-full border-gray-300 rounded-md input-focus text-sm" 
                                                       placeholder="Enter competency name...">
                                            </td>
                                            <td class="px-4 py-3">
                                                <textarea wire:model="competencyData.{{ $index }}.description" 
                                                        class="w-full border-gray-300 rounded-md input-focus resize-none text-sm" 
                                                        rows="3" 
                                                        placeholder="Describe the competency..."></textarea>
                                            </td>
                                            <td class="px-4 py-3">
                                                <textarea wire:model="competencyData.{{ $index }}.self_assessment" 
                                                        class="w-full border-gray-300 rounded-md input-focus resize-none text-sm" 
                                                        rows="3" 
                                                        placeholder="Assess your competency level..."></textarea>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="relative">
                                                    <input type="number" wire:model="competencyData.{{ $index }}.weightage" 
                                                           class="w-full border-gray-300 rounded-md input-focus text-sm pr-8" 
                                                           min="0" max="100" step="0.1" placeholder="0.0">
                                                    <span class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm">%</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <select wire:model="competencyData.{{ $index }}.rating" 
                                                        class="w-full border-gray-300 rounded-md input-focus text-sm">
                                                    <option value="">Select Rating</option>
                                                    <option value="1">1 - Needs Improvement</option>
                                                    <option value="2">2 - Below Expectations</option>
                                                    <option value="3">3 - Meets Expectations</option>
                                                    <option value="4">4 - Exceeds Expectations</option>
                                                    <option value="5">5 - Outstanding</option>
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                @if(count($this->competencyData) > 1)
                                                    <button wire:click="removeCompetencyRow({{ $index }})" 
                                                            class="inline-flex items-center px-3 py-1 border border-red-300 rounded-md text-sm text-red-700 bg-red-50 hover:bg-red-100 transition-colors">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        Remove
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mt-4 flex justify-between items-center">
                        <button wire:click="addCompetencyRow" 
                                class="btn-primary px-4 py-2 rounded-lg font-medium">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add New Competency
                        </button>
                        
                        <div class="flex items-center space-x-4">
                            <div class="text-sm text-gray-600">
                                Progress: <span class="font-semibold">{{ $this->getSectionCompletionStatus('competency')['progress'] }}%</span>
                            </div>
                            @if($this->competencyWeightageTotal != 100)
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg px-3 py-2">
                                    <p class="text-yellow-800 text-sm font-medium">
                                        Weightage must total 100% (currently {{ $this->competencyWeightageTotal }}%)
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Part C: Training -->
            @if($currentSection === 'part-c')
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-yellow-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-semibold">C</span>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">Training & Development Needs</h2>
                                <p class="text-gray-600">Identify areas for professional growth and development</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Professional Training Table -->
                    <div class="overflow-hidden rounded-lg border border-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Skill Area</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Current Level</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Target Level</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Priority</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Deadline</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($this->trainingData as $index => $row)
                                        <tr class="table-row">
                                            <td class="px-4 py-3">
                                                <input type="text" wire:model="trainingData.{{ $index }}.skill_area" 
                                                       class="w-full border-gray-300 rounded-md input-focus text-sm" 
                                                       placeholder="Enter skill area...">
                                            </td>
                                            <td class="px-4 py-3">
                                                <select wire:model="trainingData.{{ $index }}.current_level" 
                                                        class="w-full border-gray-300 rounded-md input-focus text-sm">
                                                    <option value="">Select Level</option>
                                                    <option value="Beginner">Beginner</option>
                                                    <option value="Intermediate">Intermediate</option>
                                                    <option value="Advanced">Advanced</option>
                                                    <option value="Expert">Expert</option>
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                <select wire:model="trainingData.{{ $index }}.target_level" 
                                                        class="w-full border-gray-300 rounded-md input-focus text-sm">
                                                    <option value="">Select Level</option>
                                                    <option value="Beginner">Beginner</option>
                                                    <option value="Intermediate">Intermediate</option>
                                                    <option value="Advanced">Advanced</option>
                                                    <option value="Expert">Expert</option>
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                <select wire:model="trainingData.{{ $index }}.priority" 
                                                        class="w-full border-gray-300 rounded-md input-focus text-sm">
                                                    <option value="High">High Priority</option>
                                                    <option value="Medium">Medium Priority</option>
                                                    <option value="Low">Low Priority</option>
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="date" wire:model="trainingData.{{ $index }}.deadline" 
                                                       class="w-full border-gray-300 rounded-md input-focus text-sm">
                                            </td>
                                            <td class="px-4 py-3">
                                                @if(count($this->trainingData) > 1)
                                                    <button wire:click="removeTrainingRow({{ $index }})" 
                                                            class="inline-flex items-center px-3 py-1 border border-red-300 rounded-md text-sm text-red-700 bg-red-50 hover:bg-red-100 transition-colors">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        Remove
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mt-4 flex justify-between items-center">
                        <button wire:click="addTrainingRow" 
                                class="btn-primary px-4 py-2 rounded-lg font-medium">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Training Need
                        </button>
                        
                        <div class="text-sm text-gray-600">
                            Progress: <span class="font-semibold">{{ $this->getSectionCompletionStatus('training')['progress'] }}%</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Part D: Managerial Skills (if manager) -->
            @if($currentSection === 'part-d' && $this->isManager)
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-semibold">D</span>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">Managerial Skills</h2>
                                <p class="text-gray-600">Evaluate your leadership and management capabilities</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500 mb-1">Total Weightage</div>
                            <div class="text-xl font-semibold {{ $this->managerialWeightageTotal == 100 ? 'text-green-600' : 'text-orange-600' }}">
                                {{ $this->managerialWeightageTotal }}%
                                @if($this->managerialWeightageTotal == 100)
                                    <svg class="inline w-5 h-5 text-green-500 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Professional Managerial Table -->
                    <div class="overflow-hidden rounded-lg border border-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Skill</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Description</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Self Assessment</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Weightage (%)</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Rating</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($this->managerialData as $index => $row)
                                        <tr class="table-row">
                                            <td class="px-4 py-3">
                                                <input type="text" wire:model="managerialData.{{ $index }}.skill" 
                                                       class="w-full border-gray-300 rounded-md input-focus text-sm" 
                                                       placeholder="Enter managerial skill...">
                                            </td>
                                            <td class="px-4 py-3">
                                                <textarea wire:model="managerialData.{{ $index }}.description" 
                                                        class="w-full border-gray-300 rounded-md input-focus resize-none text-sm" 
                                                        rows="3" 
                                                        placeholder="Describe the skill..."></textarea>
                                            </td>
                                            <td class="px-4 py-3">
                                                <textarea wire:model="managerialData.{{ $index }}.self_assessment" 
                                                        class="w-full border-gray-300 rounded-md input-focus resize-none text-sm" 
                                                        rows="3" 
                                                        placeholder="Assess your skill level..."></textarea>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="relative">
                                                    <input type="number" wire:model="managerialData.{{ $index }}.weightage" 
                                                           class="w-full border-gray-300 rounded-md input-focus text-sm pr-8" 
                                                           min="0" max="100" step="0.1" placeholder="0.0">
                                                    <span class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm">%</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <select wire:model="managerialData.{{ $index }}.rating" 
                                                        class="w-full border-gray-300 rounded-md input-focus text-sm">
                                                    <option value="">Select Rating</option>
                                                    <option value="1">1 - Needs Improvement</option>
                                                    <option value="2">2 - Below Expectations</option>
                                                    <option value="3">3 - Meets Expectations</option>
                                                    <option value="4">4 - Exceeds Expectations</option>
                                                    <option value="5">5 - Outstanding</option>
                                                </select>
                                            </td>
                                            <td class="px-4 py-3">
                                                @if(count($this->managerialData) > 1)
                                                    <button wire:click="removeManagerialRow({{ $index }})" 
                                                            class="inline-flex items-center px-3 py-1 border border-red-300 rounded-md text-sm text-red-700 bg-red-50 hover:bg-red-100 transition-colors">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        Remove
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mt-4 flex justify-between items-center">
                        <button wire:click="addManagerialRow" 
                                class="btn-primary px-4 py-2 rounded-lg font-medium">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Managerial Skill
                        </button>
                        
                        <div class="flex items-center space-x-4">
                            <div class="text-sm text-gray-600">
                                Progress: <span class="font-semibold">{{ $this->getSectionCompletionStatus('managerial')['progress'] }}%</span>
                            </div>
                            @if($this->managerialWeightageTotal != 100)
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg px-3 py-2">
                                    <p class="text-yellow-800 text-sm font-medium">
                                        Weightage must total 100% (currently {{ $this->managerialWeightageTotal }}%)
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Part E: Goals & Objectives -->
            @if($currentSection === 'part-e')
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                                <div class="w-8 h-8 bg-indigo-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm mr-3">
                                    E
                                </div>
                                Goals & Objectives Achievement
                            </h2>
                            <p class="text-gray-600 mt-1">Review and rate your quarterly goal achievements</p>
                        </div>
                    </div>

                    @if(count($goalsData) > 0)
                        <div class="space-y-6">
                            @foreach($goalsData as $index => $goal)
                                <div class="border border-gray-200 rounded-lg p-6 {{ $index % 2 == 0 ? 'bg-gray-50' : 'bg-white' }}">
                                    <!-- Goal Header (Read-only) -->
                                    <div class="mb-4 pb-4 border-b border-gray-200">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Goal {{ $index + 1 }}: {{ $goal['title'] }}</h3>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600 mb-3">
                                            <div><strong>Category:</strong> {{ $goal['category'] }}</div>
                                            <div><strong>Priority:</strong> {{ $goal['priority'] }}</div>
                                            <div><strong>Target Date:</strong> {{ $goal['target_date'] ? \Carbon\Carbon::parse($goal['target_date'])->format('M d, Y') : 'Not specified' }}</div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <strong class="text-gray-700">Description:</strong>
                                            <p class="text-gray-600 mt-1">{{ $goal['description'] }}</p>
                                        </div>
                                        
                                        <div>
                                            <strong class="text-gray-700">Success Criteria:</strong>
                                            <p class="text-gray-600 mt-1">{{ $goal['success_criteria'] }}</p>
                                        </div>
                                    </div>

                                    <!-- Achievement Assessment (Editable) -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- Achievement Status -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Achievement Status *</label>
                                            <select wire:model="goalsData.{{ $index }}.achievement_status" 
                                                    class="w-full border-gray-300 rounded-md input-focus">
                                                <option value="pending">Pending Assessment</option>
                                                <option value="achieved">Fully Achieved</option>
                                                <option value="partially_achieved">Partially Achieved</option>
                                                <option value="not_achieved">Not Achieved</option>
                                            </select>
                                        </div>

                                        <!-- Achievement Percentage -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Achievement Percentage *</label>
                                            <div class="relative">
                                                <input type="number" wire:model="goalsData.{{ $index }}.achievement_percentage" 
                                                       class="w-full border-gray-300 rounded-md input-focus pr-8" 
                                                       min="0" max="100" placeholder="0">
                                                <span class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm">%</span>
                                            </div>
                                        </div>

                                        <!-- Self Rating -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Self Rating (1-5) *</label>
                                            <select wire:model="goalsData.{{ $index }}.self_rating" 
                                                    class="w-full border-gray-300 rounded-md input-focus">
                                                <option value="0">Select Rating</option>
                                                <option value="1">1 - Poor</option>
                                                <option value="2">2 - Below Average</option>
                                                <option value="3">3 - Average</option>
                                                <option value="4">4 - Good</option>
                                                <option value="5">5 - Excellent</option>
                                            </select>
                                        </div>

                                        <!-- Achievement Comments -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Achievement Comments *</label>
                                            <textarea wire:model="goalsData.{{ $index }}.achievement_comments" 
                                                      rows="3"
                                                      class="w-full border-gray-300 rounded-md input-focus"
                                                      placeholder="Explain your achievement level and any challenges faced..."></textarea>
                                        </div>

                                        <!-- Achievement Evidence -->
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Supporting Evidence</label>
                                            <textarea wire:model="goalsData.{{ $index }}.achievement_evidence" 
                                                      rows="3"
                                                      class="w-full border-gray-300 rounded-md input-focus"
                                                      placeholder="Provide specific examples, metrics, or evidence of your achievement..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No Goals Found</h3>
                            <p class="mt-1 text-sm text-gray-500">No approved goals were found for this appraisal period.</p>
                            <p class="mt-1 text-sm text-gray-400">Goals must be submitted and approved by HR before they appear here.</p>
                        </div>
                    @endif

                    <!-- Section Progress -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="text-sm text-gray-600">
                            Progress: <span class="font-semibold">{{ $this->getGoalsCompletionStatus()['progress'] }}%</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Bottom Summary Area -->
        @if($appraisal->status === 'draft')
            <div class="mt-8 bg-white rounded-lg shadow-sm border p-6">
                <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                    <div class="flex items-center space-x-6">
                        <button wire:click="runValidation" 
                                class="btn-secondary px-4 py-2 rounded-lg font-medium">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Check Validation
                        </button>
                        
                        <div class="text-sm text-gray-600">
                            <span class="font-medium">Overall Completion:</span> 
                            <span class="font-semibold text-orange-600">{{ $this->getOverallProgress() }}%</span>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        @if($this->isReadyForSubmission())
                            <p class="text-sm text-green-600 font-medium mb-2">Ready for submission</p>
                        @else
                            <p class="text-sm text-gray-500 mb-2">Complete all sections with 100% weightage to submit</p>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Fixed Progress Indicator -->
        <div class="fixed bottom-6 right-6 bg-white rounded-full shadow-lg border p-3">
            <div class="relative w-12 h-12">
                <svg class="w-12 h-12 transform -rotate-90" viewBox="0 0 36 36">
                    <path class="text-gray-200" stroke="currentColor" stroke-width="3" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                    <path class="text-orange-500" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"
                          stroke-dasharray="{{ $this->getOverallProgress() }}, 100" 
                          d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                    <span class="text-xs font-semibold text-orange-600">{{ $this->getOverallProgress() }}%</span>
                </div>
            </div>
        </div>
    </div>
</div>