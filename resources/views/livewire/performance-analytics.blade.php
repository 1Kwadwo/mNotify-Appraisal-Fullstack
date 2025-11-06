<div class="space-y-6">
    <!-- Professional Performance Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-lg border border-orange-100 p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-bold text-gray-600">Overall Average</p>
                    <p class="text-3xl font-bold text-orange-600">
                        {{ number_format($averageScores['overall'] ?? 0, 1) }}/5.0
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-orange-100 p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-bold text-gray-600">KPI Average</p>
                    <p class="text-3xl font-bold text-green-600">
                        {{ number_format($averageScores['kpi'] ?? 0, 1) }}/5.0
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-orange-100 p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-bold text-gray-600">Competency Average</p>
                    <p class="text-3xl font-bold text-purple-600">
                        {{ number_format($averageScores['competency'] ?? 0, 1) }}/5.0
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-orange-100 p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-bold text-gray-600">Completion Rate</p>
                    <p class="text-3xl font-bold text-amber-600">{{ number_format($completionRate, 0) }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Trend Chart -->
    @if(count($performanceHistory) > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-orange-600 mb-4">Performance Trend</h3>
            <div class="space-y-4">
                @foreach($performanceHistory as $period)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-medium text-gray-900">{{ $period['period'] }}</h4>
                            <p class="text-sm text-gray-500">{{ $period['date'] }}</p>
                        </div>
                        <div class="flex space-x-6 text-sm">
                            <div class="text-center">
                                <p class="text-gray-500">Total</p>
                                <p class="font-semibold text-orange-600">{{ number_format($period['total_score'], 1) }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-gray-500">KPI</p>
                                <p class="font-semibold text-green-600">{{ number_format($period['kpi_score'], 1) }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-gray-500">Competency</p>
                                <p class="font-semibold text-purple-600">{{ number_format($period['competency_score'], 1) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Strengths and Improvement Areas -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Strengths -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-orange-600 mb-4 flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Your Strengths
            </h3>
            @if(count($strengths) > 0)
                <div class="space-y-3">
                    @foreach(array_slice($strengths, 0, 5) as $strength)
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $strength['area'] }}</p>
                                <p class="text-sm text-gray-500">{{ $strength['type'] }}</p>
                            </div>
                            <span class="text-green-600 font-semibold">{{ number_format($strength['score'], 1) }}/5.0</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Complete more appraisals to see your strengths</p>
            @endif
        </div>

        <!-- Improvement Areas -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-orange-600 mb-4 flex items-center">
                <svg class="w-5 h-5 text-orange-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                Areas for Improvement
            </h3>
            @if(count($improvementAreas) > 0)
                <div class="space-y-3">
                    @foreach(array_slice($improvementAreas, 0, 5) as $area)
                        <div class="flex justify-between items-center p-3 bg-orange-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $area['area'] }}</p>
                                <p class="text-sm text-gray-500">{{ $area['type'] }}</p>
                            </div>
                            <span class="text-orange-600 font-semibold">{{ number_format($area['score'], 1) }}/5.0</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Great job! No significant improvement areas identified</p>
            @endif
        </div>
    </div>
</div>