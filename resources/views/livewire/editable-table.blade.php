<style>
    /* mNotify branding colors */
    .mnotify-primary { background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); }
    .mnotify-secondary { background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%); }
    
    /* Excel-like table styling */
    .excel-table {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .excel-cell:focus-within {
        background-color: #F8FAFC !important;
        box-shadow: inset 0 0 0 1px #E2E8F0;
    }
    
    .excel-header {
        background: linear-gradient(to bottom, #f8f9fa 0%, #e9ecef 100%);
        text-shadow: 0 1px 0 rgba(255,255,255,0.8);
    }
    
    /* Responsive table */
    @media (max-width: 768px) {
        .excel-table {
            font-size: 0.875rem;
        }
        
        .excel-table th,
        .excel-table td {
            padding: 0.5rem 0.25rem;
        }
        
        .excel-table input,
        .excel-table textarea,
        .excel-table select {
            font-size: 0.875rem;
        }
    }
    
    /* Progress animation */
    .progress-bar {
        transition: width 0.5s ease-in-out;
    }
    
    /* Hover animations */
    .table-row-hover {
        transition: all 0.2s ease-in-out;
    }
    
    .table-row-hover:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
</style>

<div class="bg-white rounded-lg shadow-lg border border-gray-300 mb-6 overflow-hidden excel-table">
    <!-- Section Header -->
    <div class="mnotify-primary px-6 py-4 border-b border-gray-300">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <h3 class="text-lg font-semibold text-white">{{ $sectionTitle }}</h3>
                
                <!-- Auto-save Status -->
                <div class="flex items-center space-x-2">
                    @if($autoSaveStatus === 'saving')
                        <div class="flex items-center text-blue-200">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm">Saving...</span>
                        </div>
                    @elseif($autoSaveStatus === 'saved')
                        <div class="flex items-center text-green-200">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm">{{ $this->getAutoSaveStatusMessage() }}</span>
                        </div>
                    @elseif($autoSaveStatus === 'error')
                        <div class="flex items-center text-red-200">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm">{{ $this->getAutoSaveStatusMessage() }}</span>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Manual Save Button -->
                <button 
                    wire:click="manualSave"
                    class="inline-flex items-center px-3 py-1 border border-white/20 shadow-sm text-sm leading-4 font-medium rounded-md text-white bg-white/10 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white/50 transition-all duration-200">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V6h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2h5v5.586l-1.293-1.293zM9 4a1 1 0 012 0v2H9V4z"/>
                    </svg>
                    Save
                </button>
                
                <!-- Weightage Status (only for sections that need it) -->
                @if($sectionType !== 'training')
                    @php $weightageStatus = $this->getWeightageStatus(); @endphp
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-white/80">Total Weight:</span>
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            @if($weightageStatus['status'] === 'success') bg-green-500/20 text-green-200 border border-green-400/30
                            @elseif($weightageStatus['status'] === 'error') bg-red-500/20 text-red-200 border border-red-400/30
                            @else bg-yellow-500/20 text-yellow-200 border border-yellow-400/30 @endif">
                            {{ $weightageStatus['message'] }}
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Excel-like Table -->
    <div class="overflow-x-auto bg-white shadow-inner">
        <!-- Mobile-friendly table wrapper -->
        <div class="min-w-full inline-block align-middle">
        <table class="w-full border-collapse">
            <!-- Table Header -->
            <thead class="excel-header border-b-2 border-gray-300">
                <tr>
                    @foreach($columns as $key => $column)
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-r border-gray-300 last:border-r-0 bg-gradient-to-b from-gray-100 to-gray-150 shadow-sm">
                            <div class="flex items-center space-x-1">
                                <span>{{ $column['label'] }}</span>
                                @if($column['required'] ?? false)
                                    <span class="text-red-500 text-sm">*</span>
                                @endif
                                @if($key === 'weightage')
                                    <svg class="w-3 h-3 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                    @endforeach
                    <th class="px-4 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider w-20 bg-gradient-to-b from-gray-100 to-gray-150 shadow-sm">
                        <svg class="w-4 h-4 mx-auto text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                        </svg>
                    </th>
                </tr>
            </thead>

            <!-- Table Body -->
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($rows as $rowIndex => $row)
                    <tr class="group table-row-hover {{ $rowIndex % 2 === 0 ? 'bg-white' : 'bg-gray-50/50' }} border-b border-gray-200">
                        @foreach($columns as $key => $column)
                            <td class="excel-cell px-4 py-3 border-r border-gray-200 last:border-r-0 align-top relative transition-colors duration-150">
                                @if($column['type'] === 'textarea')
                                    <textarea 
                                        wire:model.live.debounce.500ms="rows.{{ $rowIndex }}.{{ $key }}"
                                        rows="2"
                                        class="w-full border-0 bg-transparent px-2 py-1 text-sm focus:ring-1 focus:ring-gray-300 focus:bg-white focus:border focus:border-gray-300 focus:rounded resize-none transition-all duration-200 hover:bg-gray-50
                                            @if(isset($validationErrors[$rowIndex][$key])) bg-red-50 border border-red-300 rounded @endif"
                                        placeholder="{{ $column['placeholder'] ?? '' }}">{{ $row[$key] ?? '' }}</textarea>
                                
                                @elseif($column['type'] === 'number')
                                    <input 
                                        type="number" 
                                        wire:model.live.debounce.500ms="rows.{{ $rowIndex }}.{{ $key }}"
                                        step="{{ $column['step'] ?? '0.1' }}"
                                        min="{{ $column['min'] ?? '0' }}"
                                        max="{{ $column['max'] ?? '100' }}"
                                        class="w-full border-0 bg-transparent px-2 py-1 text-sm focus:ring-1 focus:ring-gray-300 focus:bg-white focus:border focus:border-gray-300 focus:rounded text-center transition-all duration-200 hover:bg-gray-50 font-medium
                                            @if(isset($validationErrors[$rowIndex][$key])) bg-red-50 border border-red-300 rounded @endif"
                                        placeholder="{{ $column['placeholder'] ?? '' }}"
                                        value="{{ $row[$key] ?? '' }}">
                                
                                @elseif($column['type'] === 'select')
                                    <select 
                                        wire:model.live.debounce.500ms="rows.{{ $rowIndex }}.{{ $key }}"
                                        class="w-full border-0 bg-transparent px-2 py-1 text-sm focus:ring-1 focus:ring-gray-300 focus:bg-white focus:border focus:border-gray-300 focus:rounded transition-all duration-200 hover:bg-gray-50 font-medium
                                            @if(isset($validationErrors[$rowIndex][$key])) bg-red-50 border border-red-300 rounded @endif">
                                        <option value="">Select...</option>
                                        @foreach($column['options'] as $option)
                                            <option value="{{ $option }}" {{ ($row[$key] ?? '') == $option ? 'selected' : '' }}>
                                                {{ $option }}
                                            </option>
                                        @endforeach
                                    </select>
                                
                                @elseif($column['type'] === 'date')
                                    <input 
                                        type="date" 
                                        wire:model.live.debounce.500ms="rows.{{ $rowIndex }}.{{ $key }}"
                                        class="w-full border-0 bg-transparent px-2 py-1 text-sm focus:ring-1 focus:ring-gray-300 focus:bg-white focus:border focus:border-gray-300 focus:rounded transition-all duration-200 hover:bg-gray-50
                                            @if(isset($validationErrors[$rowIndex][$key])) bg-red-50 border border-red-300 rounded @endif"
                                        value="{{ $row[$key] ?? '' }}">
                                
                                @else
                                    <input 
                                        type="text" 
                                        wire:model.live.debounce.500ms="rows.{{ $rowIndex }}.{{ $key }}"
                                        class="w-full border-0 bg-transparent px-2 py-1 text-sm focus:ring-1 focus:ring-gray-300 focus:bg-white focus:border focus:border-gray-300 focus:rounded transition-all duration-200 hover:bg-gray-50
                                            @if(isset($validationErrors[$rowIndex][$key])) bg-red-50 border border-red-300 rounded @endif"
                                        placeholder="{{ $column['placeholder'] ?? '' }}"
                                        value="{{ $row[$key] ?? '' }}">
                                @endif

                                <!-- Validation Error -->
                                @if(isset($validationErrors[$rowIndex][$key]))
                                    <div class="absolute top-0 right-0 -mt-1 -mr-1">
                                        <div class="bg-red-500 text-white text-xs px-2 py-1 rounded-full shadow-lg z-10 whitespace-nowrap">
                                            {{ $validationErrors[$rowIndex][$key] }}
                                        </div>
                                    </div>
                                @endif
                            </td>
                        @endforeach

                        <!-- Actions Column -->
                        <td class="px-4 py-3 text-center group-hover:bg-blue-50/50 transition-colors duration-150">
                            @if(count($rows) > 1)
                                <button 
                                    wire:click="removeRow({{ $rowIndex }})"
                                    class="opacity-0 group-hover:opacity-100 text-red-500 hover:text-red-700 hover:bg-red-50 p-1 rounded transition-all duration-200"
                                    title="Remove Row">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            @else
                                <div class="w-6 h-6"></div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>

    <!-- Table Footer -->
    <div class="bg-gradient-to-r from-gray-100 to-gray-200 px-6 py-4 border-t-2 border-gray-300 rounded-b-lg">
        <div class="flex justify-between items-center">
            <button 
                wire:click="testMethod"
                class="inline-flex items-center px-4 py-2 border border-gray-400 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                </svg>
                Test Button
            </button>

            <div class="flex items-center space-x-4">
                <!-- Progress Indicator -->
                @php
                    $filledRows = 0;
                    $totalFields = 0;
                    foreach($rows as $row) {
                        foreach($columns as $key => $column) {
                            $totalFields++;
                            if(!empty($row[$key] ?? '')) {
                                $filledRows++;
                            }
                        }
                    }
                    $completionPercentage = $totalFields > 0 ? round(($filledRows / $totalFields) * 100) : 0;
                @endphp
                
                <div class="flex items-center space-x-2">
                    <div class="w-20 bg-gray-300 rounded-full h-2">
                        <div class="bg-gradient-to-r from-blue-500 to-green-500 h-2 rounded-full transition-all duration-300" style="width: {{ $completionPercentage }}%"></div>
                    </div>
                    <span class="text-xs text-gray-600 font-medium">{{ $completionPercentage }}% complete</span>
                </div>
                
                <div class="text-sm text-gray-600 font-medium">
                    {{ count($rows) }} {{ count($rows) === 1 ? 'row' : 'rows' }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('livewire:initialized', () => {
    let autoSaveTimeout;
    
    // Listen for the scheduleAutoSave event
    Livewire.on('scheduleAutoSave', () => {
        // Clear any existing timeout
        if (autoSaveTimeout) {
            clearTimeout(autoSaveTimeout);
        }
        
        // Schedule auto-save after 2 seconds of inactivity
        autoSaveTimeout = setTimeout(() => {
            @this.call('autoSave');
        }, 2000);
    });
    
    // Auto-save every 30 seconds regardless of activity
    setInterval(() => {
        @this.call('autoSave');
    }, 30000);
    
    // Enhanced Excel-like behavior
    document.addEventListener('keydown', function(e) {
        // Tab navigation between cells
        if (e.key === 'Tab') {
            const activeElement = document.activeElement;
            if (activeElement && (activeElement.tagName === 'INPUT' || activeElement.tagName === 'TEXTAREA' || activeElement.tagName === 'SELECT')) {
                // Let default tab behavior work, but add visual feedback
                setTimeout(() => {
                    if (document.activeElement !== activeElement) {
                        document.activeElement.style.boxShadow = '0 0 0 2px rgba(59, 130, 246, 0.5)';
                        setTimeout(() => {
                            if (document.activeElement.style) {
                                document.activeElement.style.boxShadow = '';
                            }
                        }, 1000);
                    }
                }, 10);
            }
        }
        
        // Enter key to move to next row
        if (e.key === 'Enter' && !e.shiftKey) {
            const activeElement = document.activeElement;
            if (activeElement && activeElement.tagName === 'INPUT' && activeElement.type !== 'textarea') {
                e.preventDefault();
                // Find next row's same column
                const currentRow = activeElement.closest('tr');
                const nextRow = currentRow.nextElementSibling;
                if (nextRow) {
                    const cellIndex = Array.from(currentRow.children).indexOf(activeElement.closest('td'));
                    const nextCell = nextRow.children[cellIndex];
                    if (nextCell) {
                        const nextInput = nextCell.querySelector('input, textarea, select');
                        if (nextInput) {
                            nextInput.focus();
                        }
                    }
                }
            }
        }
    });
    
    // Add hover effects for better UX
    document.addEventListener('mouseover', function(e) {
        if (e.target.closest('tr') && e.target.closest('tbody')) {
            const row = e.target.closest('tr');
            row.style.transform = 'scale(1.001)';
            row.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
        }
    });
    
    document.addEventListener('mouseout', function(e) {
        if (e.target.closest('tr') && e.target.closest('tbody')) {
            const row = e.target.closest('tr');
            row.style.transform = '';
            row.style.boxShadow = '';
        }
    });
    
    // Add loading animation for better feedback
    document.addEventListener('input', function(e) {
        if (e.target.matches('input, textarea, select')) {
            e.target.style.borderColor = '#D1D5DB';
            setTimeout(() => {
                if (e.target.style) {
                    e.target.style.borderColor = '';
                }
            }, 1000);
        }
    });
});
</script>
