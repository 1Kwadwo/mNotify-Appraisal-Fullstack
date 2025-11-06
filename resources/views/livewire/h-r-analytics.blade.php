<div class="space-y-6">
    <!-- Enhanced Header with Quick Actions -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">HR Analytics Dashboard</h2>
                <p class="text-orange-100">Real-time insights into employee performance and organizational health</p>
            </div>
            <div class="mt-4 lg:mt-0 flex flex-wrap gap-3">
                <button wire:click="refreshData" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Refresh Data
                </button>
                <button wire:click="exportReport" 
                        wire:loading.attr="disabled"
                        wire:target="exportReport"
                        class="bg-white text-orange-600 hover:bg-gray-50 px-4 py-2 rounded-lg font-medium transition-colors disabled:opacity-50 flex items-center gap-2">
                    <span wire:loading.remove wire:target="exportReport" class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export CSV Report
                    </span>
                    <span wire:loading wire:target="exportReport" class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Generating...
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Smart Filters with Search -->
    <div class="bg-white rounded-lg shadow-sm border p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search Employee
                </label>
                <input type="text" wire:model.live="searchEmployee" 
                       placeholder="Search by name or email..."
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Time Period
                </label>
                <select wire:model.live="selectedPeriod" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500">
                    <option value="current_quarter">Current Quarter</option>
                    <option value="last_quarter">Last Quarter</option>
                    <option value="current_year">Current Year</option>
                    <option value="last_year">Last Year</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Department
                </label>
                <select wire:model.live="departmentFilter" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500">
                    <option value="">All Departments</option>
                    <option value="Tech Department">Tech Department</option>
                    <option value="Finance Department">Finance Department</option>
                    <option value="Marketing Department">Marketing Department</option>
                    <option value="Human Resources">Human Resources</option>
                    <option value="Executive">Executive</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Performance Filter
                </label>
                <select wire:model.live="performanceFilter" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500">
                    <option value="">All Performance Levels</option>
                    <option value="excellent">Excellent (4.5+)</option>
                    <option value="good">Good (3.5-4.4)</option>
                    <option value="average">Average (2.5-3.4)</option>
                    <option value="needs_improvement">Needs Improvement (<2.5)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Enhanced Overview Cards -->
    @if(isset($analytics['overview']))
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Employees Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Total Employees
                        </p>
                        <p class="text-3xl font-bold text-gray-900">{{ $analytics['overview']['total_employees'] }}</p>
                        <p class="text-xs text-green-600 mt-1">
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                                </svg>
                                +{{ $analytics['overview']['new_hires_this_quarter'] ?? 0 }} this quarter
                            </span>
                        </p>
                    </div>
                    <div class="p-3 rounded-full bg-blue-50">
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                            {{ $analytics['overview']['total_employees'] }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completion Rate Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Completion Rate
                        </p>
                        <p class="text-3xl font-bold text-gray-900">{{ $analytics['overview']['completion_rate'] }}%</p>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                            <div class="bg-green-500 h-2 rounded-full transition-all duration-500" style="width: {{ $analytics['overview']['completion_rate'] }}%"></div>
                        </div>
                    </div>
                    <div class="p-3 rounded-full bg-green-50">
                        @if($analytics['overview']['completion_rate'] >= 80)
                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @elseif($analytics['overview']['completion_rate'] >= 60)
                            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                            </svg>
                        @else
                            <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Average Score Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            Average Score
                        </p>
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($analytics['overview']['average_score'], 1) }}<span class="text-lg text-gray-500">/5.0</span></p>
                        <div class="flex items-center mt-1">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($analytics['overview']['average_score']))
                                    <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                @elseif($i - 0.5 <= $analytics['overview']['average_score'])
                                    <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 text-gray-300 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <div class="p-3 rounded-full bg-orange-50">
                        @if($analytics['overview']['average_score'] >= 4.5)
                            <svg class="w-8 h-8 text-yellow-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        @elseif($analytics['overview']['average_score'] >= 3.5)
                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        @else
                            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Pending Reviews Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Pending Reviews
                        </p>
                        <p class="text-3xl font-bold text-gray-900">{{ $analytics['overview']['pending_reviews'] }}</p>
                        @if($analytics['overview']['pending_reviews'] > 0)
                            <p class="text-xs text-red-600 mt-1">
                                {{ $analytics['overview']['overdue_reviews'] ?? 0 }} overdue (7+ days)
                            </p>
                        @else
                            <p class="text-xs text-green-600 mt-1 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                All caught up!
                            </p>
                        @endif
                    </div>
                    <div class="p-3 rounded-full bg-yellow-50">
                        @if($analytics['overview']['pending_reviews'] == 0)
                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @elseif($analytics['overview']['pending_reviews'] <= 5)
                            <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @else
                            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Employee Insights Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Employee Performance Insights
            </h3>
            <div class="flex gap-2">
                <button wire:click="toggleEmployeeView" 
                        class="px-3 py-1 text-sm rounded-lg {{ $showEmployeeCards ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600' }}">
                    Card View
                </button>
                <button wire:click="toggleEmployeeView" 
                        class="px-3 py-1 text-sm rounded-lg {{ !$showEmployeeCards ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600' }}">
                    List View
                </button>
            </div>
        </div>

        @if($showEmployeeCards ?? true)
            <!-- Employee Cards View -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @if(isset($analytics['employee_insights']) && count($analytics['employee_insights']) > 0)
                    @foreach($analytics['employee_insights']->take(6) as $employee)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow bg-gradient-to-br from-white to-gray-50">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900 truncate">{{ $employee['name'] }}</h4>
                                    <p class="text-sm text-gray-600">{{ $employee['department'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $employee['role'] }}</p>
                                </div>
                                <button wire:click="viewEmployeeDetails({{ $employee['id'] }})" 
                                        class="text-orange-500 hover:text-orange-700 text-sm font-medium">
                                    View →
                                </button>
                            </div>
                            
                            <div class="space-y-2">
                                <!-- Performance Score -->
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Performance</span>
                                    <div class="flex items-center">
                                        <span class="text-sm font-medium mr-2">{{ number_format($employee['avg_score'], 1) }}/5.0</span>
                                        <div class="w-16 bg-gray-200 rounded-full h-2">
                                            <div class="h-2 rounded-full {{ $employee['avg_score'] >= 4 ? 'bg-green-500' : ($employee['avg_score'] >= 3 ? 'bg-yellow-500' : 'bg-red-500') }}" 
                                                 style="width: {{ ($employee['avg_score'] / 5) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Completion Status -->
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Appraisals</span>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        {{ $employee['completion_status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                           ($employee['completion_status'] === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ ucfirst(str_replace('_', ' ', $employee['completion_status'])) }}
                                    </span>
                                </div>
                                
                                <!-- OKR Progress -->
                                @if(isset($employee['okr_progress']) && $employee['okr_progress'] > 0)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">OKR Progress</span>
                                        <span class="text-sm font-medium">{{ $employee['okr_progress'] }}%</span>
                                    </div>
                                @else
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">OKRs</span>
                                        <span class="text-sm text-gray-400">Not set</span>
                                    </div>
                                @endif
                                
                                <!-- Last Activity -->
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span>Last Activity</span>
                                    <span>{{ $employee['last_activity'] ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-span-full text-center py-8 text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p>No employee data available for the selected filters.</p>
                    </div>
                @endif
            </div>
            
            @if(isset($analytics['employee_insights']) && $analytics['employee_insights']->count() > 6)
                <div class="mt-4 text-center">
                    <button wire:click="loadMoreEmployees" class="text-orange-600 hover:text-orange-800 font-medium">
                        View All {{ $analytics['employee_insights']->count() }} Employees →
                    </button>
                </div>
            @endif
        @else
            <!-- Employee List View -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performance</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OKR Progress</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Activity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @if(isset($analytics['employee_insights']) && count($analytics['employee_insights']) > 0)
                            @foreach($analytics['employee_insights'] as $employee)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $employee['name'] }}</div>
                                            <div class="text-sm text-gray-500">{{ $employee['department'] }} • {{ $employee['role'] }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <span class="text-sm font-medium mr-2">{{ number_format($employee['avg_score'], 1) }}/5.0</span>
                                            <div class="w-20 bg-gray-200 rounded-full h-2">
                                                <div class="h-2 rounded-full {{ $employee['avg_score'] >= 4 ? 'bg-green-500' : ($employee['avg_score'] >= 3 ? 'bg-yellow-500' : 'bg-red-500') }}" 
                                                     style="width: {{ ($employee['avg_score'] / 5) * 100 }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $employee['completion_status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                               ($employee['completion_status'] === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $employee['completion_status'])) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if(isset($employee['okr_progress']) && $employee['okr_progress'] > 0)
                                            {{ $employee['okr_progress'] }}%
                                        @else
                                            <span class="text-gray-400">Not set</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $employee['last_activity'] ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button wire:click="viewEmployeeDetails({{ $employee['id'] }})" 
                                                class="text-orange-600 hover:text-orange-900">View Details</button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Employee Details Modal -->
    @if($showEmployeeModal && $selectedEmployeeDetails)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" wire:click="closeEmployeeModal">
            <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-7xl shadow-lg rounded-md bg-white" wire:click.stop>
                <!-- Modal Header -->
                <div class="flex justify-between items-center pb-4 border-b">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $selectedEmployeeDetails->name }}'s Complete Performance Profile</h3>
                        <p class="text-gray-600">{{ $selectedEmployeeDetails->department }} • {{ ucfirst($selectedEmployeeDetails->role) }} • {{ $selectedEmployeeDetails->email }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button wire:click="exportEmployeeReport({{ $selectedEmployeeDetails->id }})" 
                                class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Export Report
                        </button>
                        <button wire:click="closeEmployeeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="mt-6 max-h-[80vh] overflow-y-auto">
                    <!-- Employee Overview Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-blue-50 rounded-lg p-4 text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $employeeStats['total_appraisals'] ?? 0 }}</div>
                            <div class="text-sm text-gray-600">Total Appraisals</div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $employeeStats['completed_appraisals'] ?? 0 }}</div>
                            <div class="text-sm text-gray-600">Completed</div>
                        </div>
                        <div class="bg-orange-50 rounded-lg p-4 text-center">
                            <div class="text-2xl font-bold text-orange-600">{{ number_format($employeeStats['avg_score'] ?? 0, 1) }}</div>
                            <div class="text-sm text-gray-600">Average Score</div>
                        </div>
                        <div class="bg-purple-50 rounded-lg p-4 text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ $employeeStats['total_goals'] ?? 0 }}</div>
                            <div class="text-sm text-gray-600">OKRs Set</div>
                        </div>
                    </div>

                    <!-- Employee Information -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <!-- Basic Info -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-3">Employee Information</h4>
                            <div class="space-y-2 text-sm">
                                <div><strong>Manager:</strong> {{ $selectedEmployeeDetails->manager->name ?? 'No Manager' }}</div>
                                <div><strong>Joined:</strong> {{ $selectedEmployeeDetails->created_at->format('M d, Y') }}</div>
                                <div><strong>Direct Reports:</strong> {{ $selectedEmployeeDetails->directReports->count() }} employees</div>
                                @if($employeeStats['first_appraisal_date'])
                                    <div><strong>First Appraisal:</strong> {{ $employeeStats['first_appraisal_date']->format('M d, Y') }}</div>
                                @endif
                                @if($employeeStats['last_appraisal_date'])
                                    <div><strong>Last Activity:</strong> {{ $employeeStats['last_appraisal_date']->diffForHumans() }}</div>
                                @endif
                            </div>
                        </div>

                        <!-- Performance Summary -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-3">Performance Summary</h4>
                            <div class="space-y-2 text-sm">
                                @if($employeeStats['highest_score'] > 0)
                                    <div><strong>Highest Score:</strong> {{ number_format($employeeStats['highest_score'], 1) }}/5.0</div>
                                @endif
                                @if($employeeStats['lowest_score'] > 0)
                                    <div><strong>Lowest Score:</strong> {{ number_format($employeeStats['lowest_score'], 1) }}/5.0</div>
                                @endif
                                @if($employeeStats['avg_competency_score'] > 0)
                                    <div><strong>Avg Competency:</strong> {{ number_format($employeeStats['avg_competency_score'], 1) }}/5.0</div>
                                @endif
                                @if($employeeStats['avg_managerial_score'] > 0)
                                    <div><strong>Avg Managerial:</strong> {{ number_format($employeeStats['avg_managerial_score'], 1) }}/5.0</div>
                                @endif
                                <div><strong>Training Needs:</strong> {{ $employeeStats['total_training_needs'] ?? 0 }} identified</div>
                            </div>
                        </div>
                    </div>

                    <!-- Appraisal History -->
                    @if($employeeAppraisals && $employeeAppraisals->count() > 0)
                        <div class="bg-white border rounded-lg mb-6">
                            <div class="px-6 py-4 border-b">
                                <h4 class="text-lg font-semibold text-gray-900">Appraisal History ({{ $employeeAppraisals->count() }})</h4>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Overall Score</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager Rating</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($employeeAppraisals as $appraisal)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    {{ $appraisal->template->name ?? 'N/A' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                        @if($appraisal->status === 'completed') bg-green-100 text-green-800
                                                        @elseif($appraisal->status === 'submitted') bg-blue-100 text-blue-800
                                                        @elseif($appraisal->status === 'hr_review') bg-purple-100 text-purple-800
                                                        @elseif($appraisal->status === 'ceo_review') bg-indigo-100 text-indigo-800
                                                        @else bg-gray-100 text-gray-800 @endif">
                                                        {{ ucfirst(str_replace('_', ' ', $appraisal->status)) }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $appraisal->total_score ? number_format($appraisal->total_score, 1) : 'N/A' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $appraisal->manager_overall_rating ?? 'N/A' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $appraisal->submitted_at ? $appraisal->submitted_at->format('M d, Y') : 'Not submitted' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                    <a href="{{ route('appraisals.view', $appraisal->id) }}" 
                                                       class="text-orange-600 hover:text-orange-900">View Details</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- OKRs/Goals -->
                    @if($employeeGoals && $employeeGoals->count() > 0)
                        <div class="bg-white border rounded-lg">
                            <div class="px-6 py-4 border-b">
                                <h4 class="text-lg font-semibold text-gray-900">OKRs & Goals History ({{ $employeeGoals->count() }})</h4>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    @foreach($employeeGoals as $employeeGoal)
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <div class="flex justify-between items-start mb-3">
                                                <div>
                                                    <h5 class="font-medium text-gray-900">{{ $employeeGoal->goalTemplate->name ?? 'Goal Set' }}</h5>
                                                    <p class="text-sm text-gray-500">{{ $employeeGoal->created_at->format('M d, Y') }}</p>
                                                </div>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    @if($employeeGoal->status === 'completed') bg-green-100 text-green-800
                                                    @elseif($employeeGoal->status === 'submitted') bg-blue-100 text-blue-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $employeeGoal->status)) }}
                                                </span>
                                            </div>
                                            
                                            @if($employeeGoal->goalItems && $employeeGoal->goalItems->count() > 0)
                                                <div class="text-sm text-gray-600">
                                                    <strong>{{ $employeeGoal->goalItems->count() }} objectives</strong> • 
                                                    Weightage: {{ $employeeGoal->getTotalWeightageAttribute() }}% • 
                                                    {{ $employeeGoal->isComplete() ? 'Complete' : 'Incomplete' }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-between items-center pt-6 border-t mt-6">
                    <div class="text-sm text-gray-500">
                        Complete performance profile for {{ $selectedEmployeeDetails->name }}
                    </div>
                    <div class="flex gap-3">
                        <button wire:click="exportEmployeeReport({{ $selectedEmployeeDetails->id }})" 
                                class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Export Full Report
                        </button>
                        <button wire:click="closeEmployeeModal" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Comprehensive Improvement Dashboard -->
    @if(isset($analytics['improvement_areas']) && 
        ($analytics['improvement_areas']['low_performers_count'] > 0 || 
         count($analytics['improvement_areas']['common_training_needs']) > 0 ||
         (isset($analytics['improvement_areas']['poor_competency_performers']) && $analytics['improvement_areas']['poor_competency_performers']->count() > 0)))
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Improvement Action Dashboard
                </h3>
                <div class="text-sm text-gray-500">
                    Employees requiring immediate attention and development
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Critical Performance Issues -->
                @if($analytics['improvement_areas']['low_performers_count'] > 0)
                    <div class="bg-red-50 rounded-lg p-4 border border-red-200">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-red-800 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                Critical Performance
                            </h4>
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2 py-1 rounded-full">
                                {{ $analytics['improvement_areas']['low_performers_count'] }} employees
                            </span>
                        </div>
                        <div class="space-y-2">
                            @foreach($analytics['improvement_areas']['low_performers_details']->take(3) as $performer)
                                <div class="flex items-center justify-between p-2 bg-white rounded border">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $performer['name'] }}</p>
                                        <p class="text-xs text-gray-600">{{ $performer['department'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-red-600">{{ number_format($performer['score'], 1) }}</p>
                                        <button wire:click="viewEmployeeDetails({{ $performer['id'] }})" 
                                                class="text-xs text-orange-600 hover:text-orange-800">
                                            Action Plan →
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                            @if($analytics['improvement_areas']['low_performers_details']->count() > 3)
                                <button wire:click="$toggle('showLowPerformers')" 
                                        class="w-full text-center text-xs text-red-600 hover:text-red-800 font-medium py-1">
                                    View All {{ $analytics['improvement_areas']['low_performers_count'] }} Employees
                                </button>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Top Training Priorities -->
                @if(count($analytics['improvement_areas']['common_training_needs']) > 0)
                    <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-blue-800 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                Training Priorities
                            </h4>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full">
                                {{ count($analytics['improvement_areas']['common_training_needs']) }} skills
                            </span>
                        </div>
                        <div class="space-y-2">
                            @foreach(array_slice($analytics['improvement_areas']['common_training_needs'], 0, 3, true) as $skill => $count)
                                <div class="flex items-center justify-between p-2 bg-white rounded border">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $skill }}</p>
                                        <p class="text-xs text-gray-600">{{ $count }} employees need this</p>
                                    </div>
                                    <button wire:click="toggleTrainingDetails('{{ md5($skill) }}')" 
                                            class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                        Plan Training →
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Competency Development -->
                @if(isset($analytics['improvement_areas']['poor_competency_performers']) && $analytics['improvement_areas']['poor_competency_performers']->count() > 0)
                    <div class="bg-orange-50 rounded-lg p-4 border border-orange-200">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-orange-800 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                </svg>
                                Competency Development
                            </h4>
                            <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2 py-1 rounded-full">
                                {{ $analytics['improvement_areas']['poor_competency_performers']->count() }} employees
                            </span>
                        </div>
                        <div class="space-y-2">
                            @foreach($analytics['improvement_areas']['poor_competency_performers']->take(3) as $performer)
                                <div class="flex items-center justify-between p-2 bg-white rounded border">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $performer['name'] }}</p>
                                        <p class="text-xs text-gray-600">{{ $performer['department'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-orange-600">{{ number_format($performer['competency_score'], 1) }}</p>
                                        <button wire:click="viewEmployeeDetails({{ $performer['id'] }})" 
                                                class="text-xs text-orange-600 hover:text-orange-800">
                                            Develop →
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                            @if($analytics['improvement_areas']['poor_competency_performers']->count() > 3)
                                <button wire:click="$toggle('showCompetencyDetails')" 
                                        class="w-full text-center text-xs text-orange-600 hover:text-orange-800 font-medium py-1">
                                    View All {{ $analytics['improvement_areas']['poor_competency_performers']->count() }} Employees
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Action Summary -->
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <h4 class="font-medium text-gray-900 mb-2">Recommended Actions</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    @if($analytics['improvement_areas']['low_performers_count'] > 0)
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900">Performance Intervention</p>
                                <p class="text-gray-600">Schedule 1-on-1s with {{ $analytics['improvement_areas']['low_performers_count'] }} underperforming employees</p>
                            </div>
                        </div>
                    @endif
                    @if(count($analytics['improvement_areas']['common_training_needs']) > 0)
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-blue-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900">Training Programs</p>
                                <p class="text-gray-600">Organize training for {{ array_keys($analytics['improvement_areas']['common_training_needs'])[0] ?? 'top skill gaps' }}</p>
                            </div>
                        </div>
                    @endif
                    @if(isset($analytics['improvement_areas']['poor_competency_performers']) && $analytics['improvement_areas']['poor_competency_performers']->count() > 0)
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-orange-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900">Competency Development</p>
                                <p class="text-gray-600">Create development plans for {{ $analytics['improvement_areas']['poor_competency_performers']->count() }} employees</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Completion Status -->
        @if(isset($analytics['completion_rates']))
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Appraisal Status Distribution</h3>
                <div class="space-y-3">
                    @foreach($analytics['completion_rates'] as $status => $count)
                        @php
                            $total = array_sum($analytics['completion_rates']);
                            $percentage = $total > 0 ? ($count / $total) * 100 : 0;
                            $statusColors = [
                                'draft' => 'bg-gray-400',
                                'submitted' => 'bg-blue-400',
                                'manager_review' => 'bg-purple-400',
                                'hr_review' => 'bg-orange-400',
                                'completed' => 'bg-green-400'
                            ];
                        @endphp
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full {{ $statusColors[$status] ?? 'bg-gray-400' }} mr-3"></div>
                                <span class="text-sm font-medium text-gray-700">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-sm text-gray-600 mr-2">{{ $count }}</span>
                                <div class="w-20 bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $statusColors[$status] ?? 'bg-gray-400' }}" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Performance Distribution -->
        @if(isset($analytics['performance_distribution']))
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Distribution</h3>
                <div class="space-y-3">
                    @php
                        $perfLabels = [
                            'excellent' => ['label' => 'Excellent (4.5-5.0)', 'color' => 'bg-green-500'],
                            'good' => ['label' => 'Good (3.5-4.4)', 'color' => 'bg-blue-500'],
                            'average' => ['label' => 'Average (2.5-3.4)', 'color' => 'bg-yellow-500'],
                            'below_average' => ['label' => 'Below Average (1.5-2.4)', 'color' => 'bg-orange-500'],
                            'poor' => ['label' => 'Poor (0-1.4)', 'color' => 'bg-red-500']
                        ];
                        $perfTotal = array_sum($analytics['performance_distribution']);
                    @endphp
                    @foreach($analytics['performance_distribution'] as $level => $count)
                        @php
                            $percentage = $perfTotal > 0 ? ($count / $perfTotal) * 100 : 0;
                        @endphp
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full {{ $perfLabels[$level]['color'] }} mr-3"></div>
                                <span class="text-sm font-medium text-gray-700">{{ $perfLabels[$level]['label'] }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-sm text-gray-600 mr-2">{{ $count }}</span>
                                <div class="w-20 bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $perfLabels[$level]['color'] }}" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Department Breakdown -->
    @if(isset($analytics['department_breakdown']) && count($analytics['department_breakdown']) > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Department Performance</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Completed</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Completion Rate</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Score</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($analytics['department_breakdown'] as $department => $data)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $department ?: 'Unassigned' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data['total'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data['completed'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="text-sm text-gray-900 mr-2">{{ $data['completion_rate'] }}%</span>
                                        <div class="w-16 bg-gray-200 rounded-full h-2">
                                            <div class="h-2 bg-orange-500 rounded-full" style="width: {{ $data['completion_rate'] }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $data['average_score'] > 0 ? number_format($data['average_score'], 1) : 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Top Performers & Improvement Areas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Performers -->
        @if(isset($analytics['top_performers']) && count($analytics['top_performers']) > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    Top Performers
                </h3>
                <div class="space-y-3">
                    @foreach($analytics['top_performers']->take(5) as $performer)
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $performer['name'] }}</p>
                                <p class="text-sm text-gray-600">{{ $performer['department'] }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-green-600">{{ number_format($performer['score'], 1) }}/5.0</p>
                                <p class="text-xs text-gray-500">{{ $performer['completed_at'] ? $performer['completed_at']->format('M d') : 'N/A' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Improvement Areas -->
        @if(isset($analytics['improvement_areas']))
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    Areas for Improvement
                </h3>
                
                @if($analytics['improvement_areas']['low_performers_count'] > 0)
                    <div class="mb-4 p-3 bg-red-50 rounded-lg border border-red-200">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-medium text-red-800">
                                {{ $analytics['improvement_areas']['low_performers_count'] }} employees scored below 2.5
                            </p>
                            <button wire:click="$toggle('showLowPerformers')" class="text-red-600 hover:text-red-800 text-xs font-medium">
                                {{ $showLowPerformers ?? false ? 'Hide Details' : 'View Details' }}
                            </button>
                        </div>
                        
                        @if($showLowPerformers ?? false)
                            <div class="mt-3 space-y-2">
                                @foreach($analytics['improvement_areas']['low_performers_details']->take(5) as $performer)
                                    <div class="flex items-center justify-between p-2 bg-white rounded border">
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $performer['name'] }}</p>
                                            <p class="text-xs text-gray-600">{{ $performer['department'] }} • {{ ucfirst($performer['role']) }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-red-600">{{ number_format($performer['score'], 1) }}/5.0</p>
                                            <p class="text-xs text-gray-500">{{ $performer['appraisal_date']->format('M d') }}</p>
                                        </div>
                                        <button wire:click="viewEmployeeDetails({{ $performer['id'] }})" 
                                                class="ml-3 text-orange-600 hover:text-orange-800 text-xs">
                                            View →
                                        </button>
                                    </div>
                                @endforeach
                                @if($analytics['improvement_areas']['low_performers_details']->count() > 5)
                                    <p class="text-xs text-gray-500 text-center">
                                        +{{ $analytics['improvement_areas']['low_performers_details']->count() - 5 }} more employees
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                @if(count($analytics['improvement_areas']['common_training_needs']) > 0)
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-900 mb-3">Training Needs by Skill Area</h4>
                        
                        {{-- Debug: Show available training data --}}
                        @if(config('app.debug'))
                            <div class="mb-3 p-2 bg-yellow-50 border border-yellow-200 rounded text-xs">
                                <strong>Debug:</strong> Available training skills: {{ count($analytics['improvement_areas']['training_needs_with_employees'] ?? []) }}
                                @if(isset($analytics['improvement_areas']['training_needs_with_employees']))
                                    <br>Skills: {{ implode(', ', array_keys($analytics['improvement_areas']['training_needs_with_employees'])) }}
                                @endif
                            </div>
                        @endif
                        
                        <div class="space-y-3">
                            @foreach(array_slice($analytics['improvement_areas']['common_training_needs'], 0, 5, true) as $skill => $count)
                                <div class="border rounded-lg p-3 bg-gray-50">
                                    <div class="flex justify-between items-center mb-2">
                                        <div class="flex-1">
                                            <span class="text-sm font-medium text-gray-900">{{ $skill }}</span>
                                            <span class="ml-2 text-sm text-orange-600 font-medium">{{ $count }} employees</span>
                                        </div>
                                        <button wire:click="toggleTrainingDetails('{{ md5($skill) }}')" 
                                                class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                                            {{ $showTrainingDetails[md5($skill)] ?? false ? 'Hide' : 'Show' }} Employees
                                        </button>
                                    </div>
                                    
                                    @if($showTrainingDetails[md5($skill)] ?? false)
                                        @if(isset($analytics['improvement_areas']['training_needs_with_employees'][$skill]) && count($analytics['improvement_areas']['training_needs_with_employees'][$skill]) > 0)
                                            <div class="mt-2 space-y-2">
                                                @foreach(array_slice($analytics['improvement_areas']['training_needs_with_employees'][$skill], 0, 5) as $employee)
                                                    <div class="flex items-center justify-between p-2 bg-white rounded border text-sm">
                                                        <div class="flex-1">
                                                            <p class="font-medium text-gray-900">{{ $employee['name'] }}</p>
                                                            <p class="text-xs text-gray-600">
                                                                {{ $employee['department'] }} • 
                                                                @if($employee['current_level'])
                                                                    Current: {{ $employee['current_level'] }}
                                                                @endif
                                                                @if($employee['target_level'])
                                                                    → Target: {{ $employee['target_level'] }}
                                                                @endif
                                                            </p>
                                                        </div>
                                                        <div class="text-right mr-2">
                                                            @if($employee['priority'])
                                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                                    {{ $employee['priority'] === 'High' ? 'bg-red-100 text-red-800' : 
                                                                       ($employee['priority'] === 'Medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                                                    {{ $employee['priority'] }}
                                                                </span>
                                                            @endif
                                                            @if($employee['appraisal_score'])
                                                                <p class="text-xs text-gray-500 mt-1">Score: {{ number_format($employee['appraisal_score'], 1) }}</p>
                                                            @endif
                                                        </div>
                                                        <button wire:click="viewEmployeeDetails({{ $employee['id'] }})" 
                                                                class="text-orange-600 hover:text-orange-800 text-xs">
                                                            View →
                                                        </button>
                                                    </div>
                                                @endforeach
                                                @if(count($analytics['improvement_areas']['training_needs_with_employees'][$skill]) > 5)
                                                    <p class="text-xs text-gray-500 text-center">
                                                        +{{ count($analytics['improvement_areas']['training_needs_with_employees'][$skill]) - 5 }} more employees need this training
                                                    </p>
                                                @endif
                                            </div>
                                        @else
                                            <div class="mt-2 p-3 bg-gray-100 rounded text-sm text-gray-600">
                                                No employee details available for this training need.
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(isset($analytics['improvement_areas']['poor_competency_performers']) && $analytics['improvement_areas']['poor_competency_performers']->count() > 0)
                    <div class="mb-4 p-3 bg-orange-50 rounded-lg border border-orange-200">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-medium text-orange-800">
                                {{ $analytics['improvement_areas']['poor_competency_performers']->count() }} employees need competency development
                            </p>
                            <button wire:click="$toggle('showCompetencyDetails')" class="text-orange-600 hover:text-orange-800 text-xs font-medium">
                                {{ $showCompetencyDetails ?? false ? 'Hide Details' : 'View Details' }}
                            </button>
                        </div>
                        
                        @if($showCompetencyDetails ?? false)
                            <div class="mt-3 space-y-2">
                                @foreach($analytics['improvement_areas']['poor_competency_performers']->take(5) as $performer)
                                    <div class="flex items-center justify-between p-2 bg-white rounded border">
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $performer['name'] }}</p>
                                            <p class="text-xs text-gray-600">{{ $performer['department'] }} • {{ ucfirst($performer['role']) }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-orange-600">{{ number_format($performer['competency_score'], 1) }}/5.0</p>
                                            <p class="text-xs text-gray-500">Competency Score</p>
                                        </div>
                                        <button wire:click="viewEmployeeDetails({{ $performer['id'] }})" 
                                                class="ml-3 text-orange-600 hover:text-orange-800 text-xs">
                                            View →
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- System Health & Bottlenecks -->
    @if(isset($analytics['bottlenecks']))
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
                System Health & Bottlenecks
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="text-center p-4 bg-red-50 rounded-lg">
                    <p class="text-2xl font-bold text-red-600">{{ $analytics['bottlenecks']['total_stuck'] }}</p>
                    <p class="text-sm text-red-700">Stuck Reviews (7+ days)</p>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                    <p class="text-2xl font-bold text-yellow-600">{{ $analytics['bottlenecks']['hr_bottlenecks'] }}</p>
                    <p class="text-sm text-yellow-700">Pending HR Reviews</p>
                </div>
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <p class="text-2xl font-bold text-blue-600">{{ count($analytics['bottlenecks']['manager_bottlenecks']) }}</p>
                    <p class="text-sm text-blue-700">Managers with Backlogs</p>
                </div>
            </div>
        </div>
    @endif
</div>