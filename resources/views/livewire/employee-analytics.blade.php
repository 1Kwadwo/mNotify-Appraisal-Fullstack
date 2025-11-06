<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Employee Performance Analytics</h2>
                <p class="text-gray-600 mt-1">Comprehensive performance insights and trends</p>
            </div>
            
            <!-- Employee Selection -->
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="min-w-64">
                    <label for="employee-select" class="block text-sm font-medium text-gray-700 mb-1">
                        Select Employee
                    </label>
                    <select 
                        id="employee-select"
                        wire:model="employeeId" 
                        wire:change="loadEmployeeData"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                    >
                        <option value="">Choose an employee...</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee['id'] }}">
                                {{ $employee['name'] }} - {{ $employee['department'] ?? 'No Department' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if($error)
        <!-- Error Message -->
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex">
                <svg class="w-5 h-5 text-red-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div class="ml-3">
                    <p class="text-sm text-red-800">{{ $error }}</p>
                </div>
            </div>
        </div>
    @endif

    @if($hasEmployee && !$hasData && !$loading)
        <!-- No Data Message -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
            <svg class="w-12 h-12 text-yellow-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <h3 class="text-lg font-medium text-yellow-800 mb-2">No Performance Data Available</h3>
            <p class="text-yellow-700">
                {{ $selectedEmployee->name }} doesn't have sufficient performance data for analytics. 
                At least 2 quarters of appraisal or OKR data are required.
            </p>
        </div>
    @endif

    @if($hasEmployee && $hasData)
        <!-- Employee Info Header -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow-lg text-white p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-xl font-bold">{{ $selectedEmployee->name }}</h3>
                    <p class="text-orange-100 mt-1">
                        {{ $selectedEmployee->department ?? 'No Department' }} • {{ ucfirst($selectedEmployee->role) }}
                    </p>
                </div>
                <div class="mt-4 lg:mt-0 flex flex-wrap gap-2">
                    <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">
                        {{ $summaryStats['quarters_analyzed'] ?? 0 }} Quarters Analyzed
                    </span>
                </div>
            </div>
        </div>

        <!-- Debug Info (remove in production) -->
        @if(config('app.debug'))
            <div class="bg-gray-100 rounded-lg p-4 mb-4 text-sm">
                <strong>Debug Info:</strong>
                Employee ID: {{ $employeeId ?? 'null' }} |
                Has Employee: {{ $hasEmployee ? 'Yes' : 'No' }} |
                Has Data: {{ $hasData ? 'Yes' : 'No' }} |
                Performance Data Count: {{ count($performanceData ?? []) }} |
                Trend Indicators Count: {{ count($trendIndicators ?? []) }} |
                Loading: {{ $loading ? 'Yes' : 'No' }}
            </div>
        @endif

        <!-- Performance Trend Indicators -->
        @if($hasData && (!empty($trendIndicators) || !empty($performanceData)))
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Trend Indicators</h3>
                @if(!empty($trendIndicators))
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @if(isset($trendIndicators['appraisal_trend']))
                        <div class="flex items-center space-x-3 p-3 rounded-lg bg-{{ $trendIndicators['appraisal_trend']['color'] }}-50 border border-{{ $trendIndicators['appraisal_trend']['color'] }}-200">
                            <div class="text-2xl">{{ $trendIndicators['appraisal_trend']['icon'] }}</div>
                            <div>
                                <p class="text-sm font-medium text-{{ $trendIndicators['appraisal_trend']['color'] }}-800">Appraisal Trend</p>
                                <p class="text-xs text-{{ $trendIndicators['appraisal_trend']['color'] }}-600">
                                    {{ ucfirst($trendIndicators['appraisal_trend']['direction']) }}
                                    @if($trendIndicators['appraisal_trend']['change'] != 0)
                                        ({{ $trendIndicators['appraisal_trend']['change'] > 0 ? '+' : '' }}{{ number_format($trendIndicators['appraisal_trend']['change'], 2) }})
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif

                    @if(isset($trendIndicators['okr_trend']))
                        <div class="flex items-center space-x-3 p-3 rounded-lg bg-{{ $trendIndicators['okr_trend']['color'] }}-50 border border-{{ $trendIndicators['okr_trend']['color'] }}-200">
                            <div class="text-2xl">{{ $trendIndicators['okr_trend']['icon'] }}</div>
                            <div>
                                <p class="text-sm font-medium text-{{ $trendIndicators['okr_trend']['color'] }}-800">OKR Trend</p>
                                <p class="text-xs text-{{ $trendIndicators['okr_trend']['color'] }}-600">
                                    {{ ucfirst($trendIndicators['okr_trend']['direction']) }}
                                    @if($trendIndicators['okr_trend']['change'] != 0)
                                        ({{ $trendIndicators['okr_trend']['change'] > 0 ? '+' : '' }}{{ number_format($trendIndicators['okr_trend']['change'], 1) }}%)
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif

                    @if(isset($trendIndicators['consistency']))
                        <div class="flex items-center space-x-3 p-3 rounded-lg bg-{{ $trendIndicators['consistency']['color'] }}-50 border border-{{ $trendIndicators['consistency']['color'] }}-200">
                            <div class="text-2xl">📊</div>
                            <div>
                                <p class="text-sm font-medium text-{{ $trendIndicators['consistency']['color'] }}-800">Consistency</p>
                                <p class="text-xs text-{{ $trendIndicators['consistency']['color'] }}-600">
                                    {{ number_format($trendIndicators['consistency']['score'], 1) }}% ({{ ucfirst($trendIndicators['consistency']['level']) }})
                                </p>
                            </div>
                        </div>
                    @endif
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="animate-pulse">
                            <div class="h-4 bg-gray-200 rounded w-3/4 mx-auto mb-2"></div>
                            <div class="h-4 bg-gray-200 rounded w-1/2 mx-auto"></div>
                        </div>
                        <p class="text-gray-500 mt-4">Loading trend indicators...</p>
                    </div>
                @endif
            </div>
        @endif

        <!-- Summary Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Average Appraisal Score</p>
                        <p class="text-2xl font-bold text-orange-600">
                            {{ $summaryStats['overall_score'] ?? 0 }}/5.0
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Average OKR Achievement</p>
                            <p class="text-2xl font-bold text-green-600">
                                {{ $summaryStats['okr_achievement'] ?? 0 }}%
                            </p>
                        </div>
                    </div>
                    @if(!empty($selectedQuarters))
                        <div class="ml-2">
                            <div class="relative group">
                                <button class="text-gray-400 hover:text-green-600 transition-colors" title="View detailed OKR analysis">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </button>
                                <div class="absolute right-0 top-8 bg-white border border-gray-200 rounded-lg shadow-lg py-2 min-w-48 z-10 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                    <div class="px-3 py-1 text-xs font-medium text-gray-500 border-b border-gray-100 mb-1">
                                        Drill down by quarter:
                                    </div>
                                    @foreach(array_slice($selectedQuarters, -3) as $quarter)
                                        <a href="{{ route('analytics.employee.okr', [$employeeId, $quarter]) }}" 
                                           class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-green-600">
                                            {{ $quarter }} OKR Details
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Development Needs</p>
                            <p class="text-2xl font-bold text-purple-600">
                                {{ $summaryStats['development_needs'] ?? 0 }}
                            </p>
                        </div>
                    </div>
                    @if(!empty($selectedQuarters))
                        <div class="ml-2">
                            <div class="relative group">
                                <button class="text-gray-400 hover:text-purple-600 transition-colors" title="View detailed competency analysis">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </button>
                                <div class="absolute right-0 top-8 bg-white border border-gray-200 rounded-lg shadow-lg py-2 min-w-48 z-10 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                    <div class="px-3 py-1 text-xs font-medium text-gray-500 border-b border-gray-100 mb-1">
                                        Drill down by quarter:
                                    </div>
                                    @foreach(array_slice($selectedQuarters, -3) as $quarter)
                                        <a href="{{ route('analytics.employee.competency', [$employeeId, $quarter]) }}" 
                                           class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-purple-600">
                                            {{ $quarter }} Competency Details
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Chart Controls -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Performance Trends</h3>
                
                <div class="flex flex-wrap gap-3">
                    <!-- Chart Type Toggle -->
                    <div class="flex bg-gray-100 rounded-lg p-1">
                        <button 
                            wire:click="toggleChartType"
                            class="px-3 py-1 text-sm font-medium rounded-md transition-colors {{ $chartType === 'line' ? 'bg-white text-orange-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}"
                        >
                            Line Chart
                        </button>
                        <button 
                            wire:click="toggleChartType"
                            class="px-3 py-1 text-sm font-medium rounded-md transition-colors {{ $chartType === 'bar' ? 'bg-white text-orange-600 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}"
                        >
                            Bar Chart
                        </button>
                    </div>

                    <!-- Comparison Toggle -->
                    <label class="flex items-center">
                        <input 
                            type="checkbox" 
                            wire:model.live="showComparison"
                            class="rounded border-gray-300 text-orange-600 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                        >
                        <span class="ml-2 text-sm text-gray-700">Show Comparison</span>
                    </label>

                    <!-- Reset Zoom Button -->
                    <button 
                        onclick="resetChartZoom()"
                        class="px-3 py-1 text-sm font-medium text-gray-600 hover:text-orange-600 border border-gray-300 rounded-md hover:border-orange-500 transition-colors"
                        title="Reset chart zoom"
                    >
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                        </svg>
                        Reset Zoom
                    </button>

                    <!-- Debug Buttons -->
                    @if(config('app.debug'))
                        <button 
                            wire:click="refreshData"
                            class="px-3 py-1 text-sm font-medium text-gray-600 hover:text-blue-600 border border-gray-300 rounded-md hover:border-blue-500 transition-colors"
                            title="Refresh analytics data"
                        >
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Refresh
                        </button>
                        
                        <button 
                            wire:click="forceReload"
                            class="px-3 py-1 text-sm font-medium text-gray-600 hover:text-red-600 border border-gray-300 rounded-md hover:border-red-500 transition-colors"
                            title="Force reload all data"
                        >
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Force Reload
                        </button>
                    @endif
                </div>
            </div>

            <!-- Chart Container -->
            <div class="relative">
                @if($loading)
                    <!-- Loading State -->
                    <div class="flex items-center justify-center h-96 bg-gray-50 rounded-lg">
                        <div class="text-center">
                            <svg class="animate-spin -ml-1 mr-3 h-8 w-8 text-orange-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <p class="text-gray-600 mt-2">Loading analytics data...</p>
                        </div>
                    </div>
                @elseif(!empty($chartData))
                    <!-- Interactive Performance Chart -->
                    <div class="h-96 bg-white rounded-lg p-4">
                        <canvas id="performance-trend-chart" class="w-full h-full"></canvas>
                    </div>
                @else
                    <!-- No Data State -->
                    <div class="h-96 bg-gray-50 rounded-lg flex items-center justify-center">
                        <div class="text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <p>No chart data available</p>
                            <p class="text-sm mt-1">Select quarters and ensure employee has performance data</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quarter Selection -->
        @if(!empty($availableQuarters))
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quarter Selection</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    @foreach($availableQuarters as $quarter)
                        <label class="flex items-center">
                            <input 
                                type="checkbox" 
                                value="{{ $quarter }}"
                                wire:model.live="selectedQuarters"
                                class="rounded border-gray-300 text-orange-600 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            >
                            <span class="ml-2 text-sm text-gray-700">{{ $quarter }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="text-sm text-gray-500 mt-3">
                    Select quarters to include in the analysis. Currently showing {{ count($selectedQuarters) }} of {{ count($availableQuarters) }} available quarters.
                </p>
            </div>
        @endif

        <!-- Side-by-Side Comparison Charts -->
        @if($showComparison && !empty($chartData))
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Performance Comparison Analysis</h3>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Appraisal Trend Chart -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-md font-medium text-gray-800 mb-3">Appraisal Score Trends</h4>
                        <div class="h-64">
                            <canvas id="appraisal-trend-chart" class="w-full h-full"></canvas>
                        </div>
                    </div>
                    
                    <!-- OKR Achievement Chart -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-md font-medium text-gray-800 mb-3">OKR Achievement Trends</h4>
                        <div class="h-64">
                            <canvas id="okr-trend-chart" class="w-full h-full"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Enhanced Correlation Analysis -->
                @if(!empty($correlationAnalysis))
                    <div class="mt-6 bg-blue-50 rounded-lg p-4">
                        <h4 class="text-md font-medium text-blue-800 mb-3">Performance Correlation Analysis</h4>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                            <div class="text-center">
                                <p class="text-blue-600 font-semibold text-lg">{{ $summaryStats['overall_score'] ?? 0 }}/5.0</p>
                                <p class="text-blue-700">Avg Appraisal</p>
                            </div>
                            <div class="text-center">
                                <p class="text-blue-600 font-semibold text-lg">{{ $summaryStats['okr_achievement'] ?? 0 }}%</p>
                                <p class="text-blue-700">Avg OKR Achievement</p>
                            </div>
                            <div class="text-center">
                                <p class="text-blue-600 font-semibold text-lg">
                                    @if($correlationAnalysis['correlation_coefficient'] !== null)
                                        {{ number_format($correlationAnalysis['correlation_coefficient'], 2) }}
                                    @else
                                        N/A
                                    @endif
                                </p>
                                <p class="text-blue-700">Correlation</p>
                            </div>
                            <div class="text-center">
                                <p class="text-blue-600 font-semibold text-lg">{{ ucfirst($correlationAnalysis['correlation_strength'] ?? 'Unknown') }}</p>
                                <p class="text-blue-700">Alignment Strength</p>
                            </div>
                        </div>
                        
                        @if(!empty($correlationAnalysis['performance_gaps']))
                            <div class="mt-4 pt-4 border-t border-blue-200">
                                <h5 class="text-sm font-medium text-blue-800 mb-2">Performance Gaps Identified:</h5>
                                <div class="space-y-2">
                                    @foreach(array_slice($correlationAnalysis['performance_gaps'], 0, 2) as $gap)
                                        <div class="text-xs text-blue-700 bg-blue-100 rounded px-2 py-1">
                                            <strong>{{ $gap['quarter'] }}:</strong> 
                                            {{ $gap['gap'] }}% gap 
                                            ({{ $gap['type'] === 'appraisal_higher' ? 'Appraisal higher' : 'OKR higher' }})
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="mt-6 bg-blue-50 rounded-lg p-4">
                        <h4 class="text-md font-medium text-blue-800 mb-2">Performance Correlation Insights</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div class="text-center">
                                <p class="text-blue-600 font-semibold text-lg">{{ $summaryStats['overall_score'] ?? 0 }}/5.0</p>
                                <p class="text-blue-700">Avg Appraisal</p>
                            </div>
                            <div class="text-center">
                                <p class="text-blue-600 font-semibold text-lg">{{ $summaryStats['okr_achievement'] ?? 0 }}%</p>
                                <p class="text-blue-700">Avg OKR Achievement</p>
                            </div>
                            <div class="text-center">
                                @php
                                    $correlation = 'Analyzing...';
                                    if (!empty($summaryStats['overall_score']) && !empty($summaryStats['okr_achievement'])) {
                                        $appraisalPercent = ($summaryStats['overall_score'] / 5) * 100;
                                        $diff = abs($appraisalPercent - $summaryStats['okr_achievement']);
                                        if ($diff <= 10) {
                                            $correlation = 'Strong Alignment';
                                        } elseif ($diff <= 20) {
                                            $correlation = 'Moderate Alignment';
                                        } else {
                                            $correlation = 'Needs Review';
                                        }
                                    }
                                @endphp
                                <p class="text-blue-600 font-semibold text-lg">{{ $correlation }}</p>
                                <p class="text-blue-700">Performance Alignment</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Performance Insights Section -->
        @if(!empty($performanceInsights))
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Insights & Recommendations</h3>
                <div class="space-y-3">
                    @foreach($performanceInsights as $insight)
                        <div class="flex items-start space-x-3 p-4 rounded-lg
                            @if($insight['priority'] === 'high') bg-red-50 border border-red-200
                            @elseif($insight['priority'] === 'medium') bg-yellow-50 border border-yellow-200
                            @else bg-blue-50 border border-blue-200
                            @endif
                        ">
                            <div class="flex-shrink-0 mt-0.5">
                                @if($insight['priority'] === 'high')
                                    <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                @elseif($insight['priority'] === 'medium')
                                    <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium
                                        @if($insight['priority'] === 'high') text-red-800
                                        @elseif($insight['priority'] === 'medium') text-yellow-800
                                        @else text-blue-800
                                        @endif
                                    ">
                                        {{ ucfirst(str_replace('_', ' ', $insight['type'])) }}
                                    </p>
                                    <span class="text-xs px-2 py-1 rounded-full
                                        @if($insight['priority'] === 'high') bg-red-100 text-red-700
                                        @elseif($insight['priority'] === 'medium') bg-yellow-100 text-yellow-700
                                        @else bg-blue-100 text-blue-700
                                        @endif
                                    ">
                                        {{ ucfirst($insight['priority']) }} Priority
                                    </span>
                                </div>
                                <p class="text-sm mt-1
                                    @if($insight['priority'] === 'high') text-red-700
                                    @elseif($insight['priority'] === 'medium') text-yellow-700
                                    @else text-blue-700
                                    @endif
                                ">
                                    {{ $insight['message'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Development Needs Tracking Section -->
        @if($hasDevelopmentData && !empty($developmentCharts))
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Development Needs & Progression Analytics</h3>
                        <p class="text-sm text-gray-600 mt-1">Training completion trends and competency development insights</p>
                    </div>
                    
                    <!-- Development Summary Stats -->
                    <div class="flex flex-wrap gap-3">
                        <div class="bg-purple-50 px-3 py-2 rounded-lg">
                            <p class="text-xs text-purple-600 font-medium">Training Completion</p>
                            <p class="text-lg font-bold text-purple-700">{{ $summaryStats['training_completion_rate'] ?? 0 }}%</p>
                        </div>
                        @if($summaryStats['competency_trend_direction'] !== 'insufficient_data')
                            <div class="bg-indigo-50 px-3 py-2 rounded-lg">
                                <p class="text-xs text-indigo-600 font-medium">Competency Trend</p>
                                <p class="text-lg font-bold text-indigo-700">
                                    @if($summaryStats['competency_trend_direction'] === 'improving')
                                        ↗ +{{ abs($summaryStats['competency_change']) }}%
                                    @elseif($summaryStats['competency_trend_direction'] === 'declining')
                                        ↘ -{{ abs($summaryStats['competency_change']) }}%
                                    @else
                                        → Stable
                                    @endif
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Development Charts Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <!-- Development Needs Progression Chart -->
                    @if(!empty($developmentCharts['progression']))
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="h-64">
                                <canvas id="development-progression-chart" class="w-full h-full"></canvas>
                            </div>
                        </div>
                    @endif

                    <!-- Training Completion Chart -->
                    @if(!empty($developmentCharts['completion']))
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="h-64">
                                <canvas id="training-completion-chart" class="w-full h-full"></canvas>
                            </div>
                        </div>
                    @endif

                    <!-- Competency Progression Chart -->
                    @if(!empty($developmentCharts['competency']))
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="h-64">
                                <canvas id="competency-progression-chart" class="w-full h-full"></canvas>
                            </div>
                        </div>
                    @endif

                    <!-- Development ROI Chart -->
                    @if(!empty($developmentCharts['roi']))
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="h-64">
                                <canvas id="development-roi-chart" class="w-full h-full"></canvas>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Recurring Themes Section -->
                @if(!empty($developmentData['recurring_themes']))
                    <div class="bg-amber-50 rounded-lg p-4 mb-6">
                        <h4 class="text-md font-medium text-amber-800 mb-3">Recurring Development Themes</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach(array_slice($developmentData['recurring_themes'], 0, 5) as $theme)
                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $theme }}
                                </span>
                            @endforeach
                        </div>
                        <p class="text-sm text-amber-700 mt-2">
                            These skill areas appear across multiple quarters, indicating consistent development focus areas.
                        </p>
                    </div>
                @endif

                <!-- Development Insights -->
                @if(!empty($developmentInsights))
                    <div class="space-y-3">
                        <h4 class="text-md font-medium text-gray-800">Development Insights</h4>
                        @foreach($developmentInsights as $insight)
                            <div class="flex items-start space-x-3 p-3 rounded-lg
                                @if($insight['level'] === 'positive') bg-green-50 border border-green-200
                                @elseif($insight['level'] === 'concern') bg-red-50 border border-red-200
                                @elseif($insight['level'] === 'moderate') bg-yellow-50 border border-yellow-200
                                @else bg-blue-50 border border-blue-200
                                @endif
                            ">
                                <div class="flex-shrink-0 mt-0.5">
                                    @if($insight['level'] === 'positive')
                                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($insight['level'] === 'concern')
                                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($insight['level'] === 'moderate')
                                        <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm 
                                        @if($insight['level'] === 'positive') text-green-800
                                        @elseif($insight['level'] === 'concern') text-red-800
                                        @elseif($insight['level'] === 'moderate') text-yellow-800
                                        @else text-blue-800
                                        @endif
                                    ">
                                        {{ $insight['message'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <!-- Performance Data Table (Fallback) -->
        @if(!empty($performanceData))
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Data Summary</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quarter</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Appraisal Score</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OKR Achievement</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KPI Average</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Competency Average</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Development Needs</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Training Completed</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($performanceData as $data)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $data['quarter'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($data['appraisal_score'])
                                            <span class="text-orange-600 font-semibold">{{ number_format($data['appraisal_score'], 1) }}/5.0</span>
                                        @else
                                            <span class="text-gray-400">No data</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($data['okr_achievement_rate'])
                                            <div class="flex items-center gap-2">
                                                <span class="text-green-600 font-semibold">{{ number_format($data['okr_achievement_rate'], 1) }}%</span>
                                                <a href="{{ route('analytics.employee.okr', [$employeeId, $data['quarter']]) }}" 
                                                   class="text-orange-600 hover:text-orange-800 text-xs" 
                                                   title="View detailed OKR analysis">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                    </svg>
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-gray-400">No data</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($data['kpi_average'])
                                            {{ number_format($data['kpi_average'], 1) }}/5.0
                                        @else
                                            <span class="text-gray-400">No data</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($data['competency_average'])
                                            <div class="flex items-center gap-2">
                                                <span>{{ number_format($data['competency_average'], 1) }}/5.0</span>
                                                <a href="{{ route('analytics.employee.competency', [$employeeId, $data['quarter']]) }}" 
                                                   class="text-orange-600 hover:text-orange-800 text-xs" 
                                                   title="View detailed competency analysis">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                    </svg>
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-gray-400">No data</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <span class="text-purple-600 font-semibold">{{ $data['development_needs_count'] ?? 0 }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <span class="text-green-600 font-semibold">{{ $data['training_completed'] ?? 0 }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endif

    @if(!$hasEmployee && !$loading)
        <!-- Welcome State -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Employee Performance Analytics</h3>
            <p class="text-gray-600 mb-6">
                Select an employee from the dropdown above to view their comprehensive performance analytics, 
                including quarterly trends, OKR achievements, and development insights.
            </p>
            <div class="text-sm text-gray-500">
                <p>Available features:</p>
                <ul class="mt-2 space-y-1">
                    <li>• Quarterly performance trend analysis</li>
                    <li>• Appraisal vs OKR comparison charts</li>
                    <li>• Development needs tracking</li>
                    <li>• Interactive filtering and visualization</li>
                </ul>
            </div>
        </div>
    @endif
</div>

@if($hasEmployee && $hasData && !empty($chartData))
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts when component loads
    initializePerformanceCharts();
});

// Listen for Livewire updates
document.addEventListener('livewire:updated', function() {
    // Re-initialize charts when data updates
    initializePerformanceCharts();
});

// Listen for specific chart update events
document.addEventListener('livewire:chartTypeChanged', function(event) {
    const { chartType, chartData } = event.detail;
    if (chartData && window.ChartManager) {
        window.ChartManager.createChart('performance-trend-chart', chartData);
    }
});

document.addEventListener('livewire:comparisonToggled', function(event) {
    const { showComparison, chartData } = event.detail;
    if (chartData && window.ChartManager) {
        window.ChartManager.createChart('performance-trend-chart', chartData);
        
        // Show/hide comparison charts
        const comparisonSection = document.querySelector('.grid.grid-cols-1.lg\\:grid-cols-2');
        if (comparisonSection) {
            comparisonSection.style.display = showComparison ? 'grid' : 'none';
        }
    }
});

document.addEventListener('livewire:quartersUpdated', function(event) {
    const { selectedQuarters, chartData } = event.detail;
    if (chartData && window.ChartManager) {
        initializePerformanceCharts();
    }
});

function initializePerformanceCharts() {
    const chartData = @json($chartData);
    const performanceData = @json($performanceData);
    const developmentCharts = @json($developmentCharts);
    const showComparison = @json($showComparison);
    
    if (!window.ChartManager) {
        console.log('ChartManager not available');
        return;
    }
    
    // Create the main performance trend chart
    if (chartData) {
        window.ChartManager.createChart('performance-trend-chart', chartData);
    }
    
    // Create comparison charts if enabled
    if (showComparison && performanceData && performanceData.length > 0) {
        createComparisonCharts(performanceData);
    }
    
    // Create development charts
    if (developmentCharts) {
        createDevelopmentCharts(developmentCharts);
    }
}

function createComparisonCharts(performanceData) {
    const quarters = performanceData.map(d => d.quarter);
    const appraisalScores = performanceData.map(d => d.appraisal_score || 0);
    const okrRates = performanceData.map(d => d.okr_achievement_rate || 0);
    
    // Appraisal trend chart (line chart)
    const appraisalChartConfig = {
        type: 'line',
        data: {
            labels: quarters,
            datasets: [{
                label: 'Appraisal Score',
                data: appraisalScores,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: false
                },
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#667eea',
                    borderWidth: 1,
                    callbacks: {
                        label: function(context) {
                            return `Score: ${context.parsed.y}/5.0`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    display: true,
                    grid: {
                        display: false
                    }
                },
                y: {
                    display: true,
                    min: 0,
                    max: 5,
                    ticks: {
                        stepSize: 1
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                }
            },
            elements: {
                point: {
                    hoverRadius: 8
                }
            }
        }
    };
    
    // OKR achievement chart (area chart)
    const okrChartConfig = {
        type: 'line',
        data: {
            labels: quarters,
            datasets: [{
                label: 'OKR Achievement',
                data: okrRates,
                borderColor: '#f093fb',
                backgroundColor: 'rgba(240, 147, 251, 0.2)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: '#f093fb',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: false
                },
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#f093fb',
                    borderWidth: 1,
                    callbacks: {
                        label: function(context) {
                            return `Achievement: ${context.parsed.y}%`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    display: true,
                    grid: {
                        display: false
                    }
                },
                y: {
                    display: true,
                    min: 0,
                    max: 100,
                    ticks: {
                        stepSize: 20,
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                }
            },
            elements: {
                point: {
                    hoverRadius: 8
                }
            }
        }
    };
    
    // Create the comparison charts
    window.ChartManager.createChart('appraisal-trend-chart', appraisalChartConfig);
    window.ChartManager.createChart('okr-trend-chart', okrChartConfig);
}

function createDevelopmentCharts(developmentCharts) {
    // Development progression chart
    if (developmentCharts.progression) {
        window.ChartManager.createChart('development-progression-chart', developmentCharts.progression);
    }
    
    // Training completion chart
    if (developmentCharts.completion) {
        window.ChartManager.createChart('training-completion-chart', developmentCharts.completion);
    }
    
    // Competency progression chart
    if (developmentCharts.competency) {
        window.ChartManager.createChart('competency-progression-chart', developmentCharts.competency);
    }
    
    // Development ROI chart
    if (developmentCharts.roi) {
        window.ChartManager.createChart('development-roi-chart', developmentCharts.roi);
    }
}

// Reset chart zoom function
function resetChartZoom() {
    if (window.ChartManager && window.ChartManager.charts['performance-trend-chart']) {
        window.ChartManager.charts['performance-trend-chart'].resetZoom();
    }
    if (window.ChartManager && window.ChartManager.charts['appraisal-trend-chart']) {
        window.ChartManager.charts['appraisal-trend-chart'].resetZoom();
    }
    if (window.ChartManager && window.ChartManager.charts['okr-trend-chart']) {
        window.ChartManager.charts['okr-trend-chart'].resetZoom();
    }
}

// Make function globally available
window.resetChartZoom = resetChartZoom;

// Clean up on component destroy
document.addEventListener('livewire:navigating', function() {
    if (window.ChartManager) {
        window.ChartManager.destroyChart('performance-trend-chart');
        window.ChartManager.destroyChart('appraisal-trend-chart');
        window.ChartManager.destroyChart('okr-trend-chart');
        window.ChartManager.destroyChart('development-progression-chart');
        window.ChartManager.destroyChart('training-completion-chart');
        window.ChartManager.destroyChart('competency-progression-chart');
        window.ChartManager.destroyChart('development-roi-chart');
    }
});
</script>
@endif