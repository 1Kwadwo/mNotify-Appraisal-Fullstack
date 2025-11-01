<div class="bg-white rounded-xl shadow-xl border border-gray-200 mb-8 overflow-hidden excel-table relative">
    <!-- Enhanced Professional Styling for EditableTable Component -->
    <style>
        /* Enhanced Excel-like table styling with precise Excel appearance */
        .excel-table {
            font-family: 'Segoe UI', 'Calibri', 'Arial', sans-serif;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(0, 0, 0, 0.05);
            background: #ffffff;
            border: 1px solid #d0d7de;
        }
        
        .excel-cell {
            position: relative;
            transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            border-right: 1px solid #d0d7de;
            border-bottom: 1px solid #d0d7de;
            background: #ffffff;
        }
        
        .excel-cell:hover {
            background-color: #f6f8fa !important;
        }
        
        .excel-cell:focus-within {
            background-color: #ffffff !important;
            box-shadow: inset 0 0 0 2px #0969da;
            z-index: 20;
            position: relative;
        }
        
        .excel-header {
            background: linear-gradient(to bottom, #f6f8fa 0%, #eaeef2 100%);
            border-bottom: 2px solid #d0d7de;
            font-weight: 600;
            color: #24292f;
            text-shadow: none;
            font-size: 12px;
            letter-spacing: 0.025em;
        }
        
        .excel-header th {
            border-right: 1px solid #d0d7de;
            padding: 8px 12px;
            text-align: left;
            vertical-align: middle;
        }
        
        .excel-row {
            transition: all 0.15s ease;
        }
        
        .excel-row:nth-child(even) {
            background-color: #f6f8fa;
        }
        
        .excel-row:hover {
            background-color: #dbeafe !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        /* Excel-precise input styling */
        .excel-input {
            border: none;
            background: transparent;
            font-family: 'Segoe UI', 'Calibri', 'Arial', sans-serif;
            font-size: 13px;
            line-height: 1.4;
            padding: 6px 8px;
            width: 100%;
            transition: all 0.15s ease;
            border-radius: 0;
            outline: none;
        }
        
        .excel-input:focus {
            background-color: #ffffff;
            box-shadow: inset 0 0 0 2px #0969da;
            border-radius: 2px;
            z-index: 10;
            position: relative;
        }
        
        .excel-input:hover:not(:focus) {
            background-color: #f6f8fa;
        }
        
        .excel-input::placeholder {
            color: #656d76;
            font-style: italic;
        }
        
        /* Excel-like textarea styling */
        .excel-textarea {
            resize: none;
            min-height: 60px;
            font-family: 'Segoe UI', 'Calibri', 'Arial', sans-serif;
            font-size: 13px;
            line-height: 1.4;
        }
        
        /* Excel-like select styling */
        .excel-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 8px center;
            background-repeat: no-repeat;
            background-size: 16px 16px;
            padding-right: 32px;
        }
        
        /* Validation error styling */
        .validation-error {
            background-color: #fef2f2 !important;
            border: 1px solid #fca5a5 !important;
            border-radius: 4px;
        }
        
        /* Loading overlay */
        .loading-overlay {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(2px);
        }
    </style>

    <!-- Enhanced Section Header -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-8 py-6 border-b border-gray-300">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center space-y-4 lg:space-y-0">
            <div class="flex items-center space-x-6">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ $sectionTitle }}</h2>
                        <p class="text-orange-100 text-sm">Excel-style data entry with auto-save</p>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Enhanced Auto-save Status with Loading States -->
                <div class="flex items-center space-x-3">
                    @if($isLoading)
                        <div class="flex items-center bg-blue-500/20 backdrop-blur-sm rounded-lg px-3 py-2 border border-blue-400/30">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-medium text-blue-200">{{ $loadingMessage ?: 'Processing...' }}</span>
                            @if($showProgressBar && $operationProgress > 0)
                                <div class="ml-2 w-16 bg-blue-300/30 rounded-full h-1">
                                    <div class="bg-blue-200 h-1 rounded-full transition-all duration-300" style="width: {{ $operationProgress }}%"></div>
                                </div>
                            @endif
                        </div>
                    @elseif($autoSaveStatus === 'saving')
                        <div class="flex items-center bg-blue-500/20 backdrop-blur-sm rounded-lg px-3 py-2 border border-blue-400/30">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-medium text-blue-200">Saving...</span>
                        </div>
                    @elseif($autoSaveStatus === 'saved')
                        <div class="flex items-center bg-green-500/20 backdrop-blur-sm rounded-lg px-3 py-2 border border-green-400/30">
                            <svg class="w-4 h-4 mr-2 text-green-200" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm font-medium text-green-200">Saved</span>
                        </div>
                    @elseif($autoSaveStatus === 'error')
                        <div class="flex items-center bg-red-500/20 backdrop-blur-sm rounded-lg px-3 py-2 border border-red-400/30">
                            <svg class="w-4 h-4 mr-2 text-red-200" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm font-medium text-red-200">Save Failed</span>
                        </div>
                    @endif
                </div>
                
                <!-- Add Row Button -->
                @if(!$isReadOnly)
                    <button wire:click="addRow" 
                            class="action-button bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 flex items-center space-x-2 border border-white/30 hover:border-white/50">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                        </svg>
                        <span>Add Row</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Excel-style Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="excel-header">
                <tr>
                    @foreach($columns as $key => $column)
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200 last:border-r-0">
                            {{ $column['label'] }}
                            @if($column['required'])
                                <span class="text-red-500 ml-1">*</span>
                            @endif
                        </th>
                    @endforeach
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider w-20">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($rows as $rowIndex => $row)
                    <tr class="group excel-row" 
                        data-row-index="{{ $rowIndex }}"
                        tabindex="0"
                        role="row"
                        aria-label="Row {{ $rowIndex + 1 }} of {{ count($rows) }}">
                        @foreach($columns as $key => $column)
                            <td class="excel-cell" 
                                role="gridcell"
                                tabindex="-1"
                                data-row="{{ $rowIndex }}"
                                data-col="{{ $key }}"
                                aria-label="{{ $column['label'] }} for row {{ $rowIndex + 1 }}">
                                
                                @if($column['type'] === 'textarea')
                                    <textarea 
                                        wire:model.live.debounce.300ms="rows.{{ $rowIndex }}.{{ $key }}"
                                        rows="3"
                                        class="excel-input excel-textarea @if(isset($validationErrors[$rowIndex][$key])) validation-error @endif @if($isReadOnly) bg-gray-50 @endif"
                                        placeholder="{{ $column['placeholder'] ?? 'Enter text...' }}"
                                        aria-label="{{ $column['label'] }}"
                                        data-row="{{ $rowIndex }}"
                                        data-col="{{ $key }}"
                                        @if($isReadOnly) readonly @endif>{{ $row[$key] ?? '' }}</textarea>
                                @elseif($column['type'] === 'number')
                                    <input 
                                        type="number" 
                                        wire:model.live.debounce.300ms="rows.{{ $rowIndex }}.{{ $key }}"
                                        step="{{ $column['step'] ?? '0.1' }}"
                                        min="{{ $column['min'] ?? '0' }}"
                                        max="{{ $column['max'] ?? '100' }}"
                                        class="excel-input text-center font-semibold @if(isset($validationErrors[$rowIndex][$key])) validation-error @endif @if($isReadOnly) bg-gray-50 @endif"
                                        placeholder="{{ $column['placeholder'] ?? '0.0' }}"
                                        aria-label="{{ $column['label'] }}"
                                        data-row="{{ $rowIndex }}"
                                        data-col="{{ $key }}"
                                        value="{{ $row[$key] ?? '' }}"
                                        @if($isReadOnly) readonly @endif>
                                @elseif($column['type'] === 'select')
                                    <select 
                                        wire:model.live.debounce.300ms="rows.{{ $rowIndex }}.{{ $key }}"
                                        class="excel-input excel-select font-medium cursor-pointer @if(isset($validationErrors[$rowIndex][$key])) validation-error @endif @if($isReadOnly) bg-gray-50 @endif"
                                        aria-label="{{ $column['label'] }}"
                                        data-row="{{ $rowIndex }}"
                                        data-col="{{ $key }}"
                                        @if($isReadOnly) disabled @endif>
                                        <option value="">Select...</option>
                                        @foreach($column['options'] as $optionValue => $optionLabel)
                                            <option value="{{ $optionValue }}" {{ ($row[$key] ?? '') == $optionValue ? 'selected' : '' }}>
                                                {{ $optionLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input 
                                        type="text" 
                                        wire:model.live.debounce.300ms="rows.{{ $rowIndex }}.{{ $key }}"
                                        class="excel-input @if(isset($validationErrors[$rowIndex][$key])) validation-error @endif @if($isReadOnly) bg-gray-50 @endif"
                                        placeholder="{{ $column['placeholder'] ?? 'Enter ' . strtolower($column['label']) . '...' }}"
                                        aria-label="{{ $column['label'] }}"
                                        data-row="{{ $rowIndex }}"
                                        data-col="{{ $key }}"
                                        value="{{ $row[$key] ?? '' }}"
                                        @if($isReadOnly) readonly @endif>
                                @endif
                                
                                <!-- Enhanced Validation Error Display with Accessibility -->
                                @if(isset($validationErrors[$rowIndex][$key]))
                                    <div class="absolute -top-1 -right-1 z-20" role="alert" aria-live="polite">
                                        <div class="bg-red-500 text-white text-xs px-2 py-1 rounded-full shadow-lg animate-pulse">
                                            <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="sr-only">Validation error</span>
                                        </div>
                                    </div>
                                    <div id="error-{{ $rowIndex }}-{{ $key }}" 
                                         class="absolute top-full left-0 mt-1 z-30 bg-red-50 border border-red-200 text-red-700 text-xs px-3 py-2 rounded-lg shadow-lg max-w-xs"
                                         role="tooltip">
                                        <div class="flex items-start space-x-2">
                                            <svg class="w-3 h-3 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            <span>{{ $validationErrors[$rowIndex][$key] }}</span>
                                        </div>
                                    </div>
                                @endif
                            </td>
                        @endforeach
                        
                        <!-- Actions Column -->
                        <td class="px-6 py-4 text-center">
                            @if(count($rows) > 1 && !$isReadOnly)
                                <button wire:click="removeRow({{ $rowIndex }})" 
                                        class="action-button text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-all duration-200"
                                        title="Remove this row">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Performance Optimized Loading Overlay -->
    @if($isLoading)
        <div class="absolute inset-0 loading-overlay flex items-center justify-center z-50 rounded-xl">
            <div class="bg-white rounded-lg shadow-xl p-6 flex items-center space-x-4 border border-gray-200">
                <svg class="animate-spin h-6 w-6 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <div>
                    <p class="text-gray-800 font-medium">{{ $loadingMessage ?: 'Processing...' }}</p>
                    @if($showProgressBar)
                        <div class="mt-2 w-48 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full transition-all duration-300" style="width: {{ $operationProgress }}%"></div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Performance Optimized JavaScript for EditableTable -->
    <script>
    document.addEventListener('livewire:initialized', () => {
        let autoSaveTimeout;
        let isTyping = false;
        let updateQueue = [];
        let processingUpdates = false;
        let currentCell = null;
        let isNavigating = false;
        
        // Performance optimized auto-save with debouncing and batching
        Livewire.on('scheduleAutoSave', () => {
            if (autoSaveTimeout) {
                clearTimeout(autoSaveTimeout);
            }
            
            isTyping = true;
            autoSaveTimeout = setTimeout(() => {
                if (!processingUpdates) {
                    processBatchedUpdates();
                }
                isTyping = false;
            }, 1500);
        });
        
        // Performance optimization: Batch update processing
        function processBatchedUpdates() {
            if (updateQueue.length === 0) return;
            
            processingUpdates = true;
            @this.call('autoSave').finally(() => {
                processingUpdates = false;
                updateQueue = [];
            });
        }
        
        // Performance optimization: Loading state management
        Livewire.on('clearLoadingAfterDelay', () => {
            setTimeout(() => {
                @this.call('finishLoading');
            }, 300);
        });
        
        // Performance optimized periodic auto-save with activity detection
        setInterval(() => {
            if (!isTyping && !processingUpdates && updateQueue.length === 0) {
                @this.call('autoSave');
            }
        }, 45000);
        
        // Performance optimized input feedback with throttled updates
        let inputThrottle = {};
        document.addEventListener('input', function(e) {
            if (e.target.matches('input, textarea, select')) {
                const fieldId = e.target.name || e.target.id || 'unknown';
                
                if (inputThrottle[fieldId]) {
                    clearTimeout(inputThrottle[fieldId]);
                }
                
                e.target.style.borderColor = '#3B82F6';
                e.target.style.boxShadow = '0 0 0 3px rgba(59, 130, 246, 0.1)';
                
                updateQueue.push({
                    field: fieldId,
                    value: e.target.value,
                    timestamp: Date.now()
                });
                
                inputThrottle[fieldId] = setTimeout(() => {
                    if (e.target.style && !e.target.matches(':focus')) {
                        e.target.style.borderColor = '';
                        e.target.style.boxShadow = '';
                    }
                    
                    Livewire.dispatch('scheduleAutoSave');
                    delete inputThrottle[fieldId];
                }, 800);
            }
        });
        
        // Enhanced button interactions
        document.addEventListener('click', function(e) {
            if (e.target.closest('.action-button')) {
                const button = e.target.closest('.action-button');
                button.style.transform = 'scale(0.95)';
                
                setTimeout(() => {
                    button.style.transform = '';
                }, 300);
            }
        });
    });
    </script>
</div>