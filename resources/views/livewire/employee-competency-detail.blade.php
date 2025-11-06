<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Competency Detail Analysis</h2>
                <p class="text-gray-600 mt-1">
                    @if($hasEmployee)
                        {{ $employee->name }} - {{ $quarter }}
                    @else
                        Detailed competency performance analysis
                    @endif
                </p>
            </div>
            
            <div class="flex gap-3">
                <a href="{{ route('analytics.employee', $employeeId) }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                    ← Back to Analytics
                </a>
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

    @if($hasEmployee && $hasData)
        <!-- Competency Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Competencies</p>
                        <p class="text-2xl font-bold text-indigo-600">{{ $competencyStats['total_competencies'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Average Score</p>
                        <p class="text-2xl font-bold text-green-600">{{ $competencyStats['average_score'] ?? 0 }}/5.0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Highest Score</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $competencyStats['highest_score'] ?? 0 }}/5.0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Lowest Score</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $competencyStats['lowest_score'] ?? 0 }}/5.0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Score Distribution -->
        @if(!empty($competencyStats['score_distribution']))
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Score Distribution</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-green-50 rounded-lg">
                        <div class="text-2xl font-bold text-green-600">{{ $competencyStats['score_distribution']['excellent'] ?? 0 }}</div>
                        <div class="text-sm text-green-700">Excellent (4.5+)</div>
                    </div>
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <div class="text-2xl font-bold text-blue-600">{{ $competencyStats['score_distribution']['good'] ?? 0 }}</div>
                        <div class="text-sm text-blue-700">Good (3.5-4.4)</div>
                    </div>
                    <div class="text-center p-4 bg-yellow-50 rounded-lg">
                        <div class="text-2xl font-bold text-yellow-600">{{ $competencyStats['score_distribution']['satisfactory'] ?? 0 }}</div>
                        <div class="text-sm text-yellow-700">Satisfactory (2.5-3.4)</div>
                    </div>
                    <div class="text-center p-4 bg-red-50 rounded-lg">
                        <div class="text-2xl font-bold text-red-600">{{ $competencyStats['score_distribution']['needs_improvement'] ?? 0 }}</div>
                        <div class="text-sm text-red-700">Needs Improvement (<2.5)</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Detailed Competency List -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Detailed Competency Breakdown</h3>
            
            @if($loading)
                <div class="flex items-center justify-center h-32">
                    <div class="text-center">
                        <svg class="animate-spin -ml-1 mr-3 h-8 w-8 text-orange-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="text-gray-600 mt-2">Loading competency details...</p>
                    </div>
                </div>
            @elseif(!empty($quarterAppraisals))
                <div class="space-y-6">
                    @foreach($quarterAppraisals as $appraisal)
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h4 class="text-lg font-medium text-gray-900">
                                        Appraisal - {{ $appraisal->submitted_at ? $appraisal->submitted_at->format('M d, Y') : 'Draft' }}
                                    </h4>
                                    <p class="text-gray-600 mt-1">
                                        Status: {{ ucfirst($appraisal->status) }}
                                        @if($appraisal->total_score)
                                            | Overall Score: {{ number_format($appraisal->total_score, 1) }}/5.0
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <!-- Competencies -->
                            @if($appraisal->competencies && $appraisal->competencies->count() > 0)
                                <div class="mt-4">
                                    <h5 class="text-sm font-medium text-gray-700 mb-3">Competencies:</h5>
                                    <div class="space-y-3">
                                        @foreach($appraisal->competencies as $competency)
                                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                                <div class="flex-1">
                                                    <p class="text-sm font-medium text-gray-900">{{ $competency->name }}</p>
                                                    @if($competency->description)
                                                        <p class="text-xs text-gray-500 mt-1">{{ $competency->description }}</p>
                                                    @endif
                                                </div>
                                                <div class="ml-4 text-right">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $this->getScoreColor($competency->score ?? 0) }}">
                                                        {{ number_format($competency->score ?? 0, 1) }}/5.0
                                                    </span>
                                                    <div class="text-xs text-gray-500 mt-1">
                                                        {{ $this->getScoreLabel($competency->score ?? 0) }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <p>No competencies recorded for this appraisal.</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Competency Data Available</h3>
                    <p class="text-gray-600">No competency data found for {{ $quarter }}.</p>
                </div>
            @endif
        </div>
    @elseif($hasEmployee && !$hasData && !$loading)
        <!-- No Data Message -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
            <svg class="w-12 h-12 text-yellow-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <h3 class="text-lg font-medium text-yellow-800 mb-2">No Competency Data Available</h3>
            <p class="text-yellow-700">
                No competency data found for {{ $employee->name }} in {{ $quarter }}.
            </p>
        </div>
    @endif
</div>