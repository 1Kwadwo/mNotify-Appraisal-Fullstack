<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex flex-wrap gap-4 items-center">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Time Period</label>
                <select wire:model.live="selectedPeriod" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500">
                    <option value="current_quarter">Current Quarter</option>
                    <option value="last_quarter">Last Quarter</option>
                    <option value="current_year">Current Year</option>
                    <option value="last_year">Last Year</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select wire:model.live="departmentFilter" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500">
                    <option value="">All Departments</option>
                    <option value="Tech Department">Tech Department</option>
                    <option value="Finance Department">Finance Department</option>
                    <option value="Marketing Department">Marketing Department</option>
                    <option value="Human Resources">Human Resources</option>
                    <option value="Executive">Executive</option>
                </select>
            </div>
            <div class="ml-auto">
                <button wire:click="exportReport" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg font-medium">
                    Export Report
                </button>
            </div>
        </div>
    </div>

    <!-- Overview Cards -->
    @if(isset($analytics['overview']))
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Employees</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $analytics['overview']['total_employees'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Completion Rate</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $analytics['overview']['completion_rate'] }}%</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Average Score</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($analytics['overview']['average_score'], 1) }}/5.0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pending Reviews</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $analytics['overview']['pending_reviews'] }}</p>
                    </div>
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
                <h3 class="text-lg font-semibold text-gray-900 mb-4">🏆 Top Performers</h3>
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
                <h3 class="text-lg font-semibold text-gray-900 mb-4">📈 Areas for Improvement</h3>
                
                @if($analytics['improvement_areas']['low_performers_count'] > 0)
                    <div class="mb-4 p-3 bg-yellow-50 rounded-lg">
                        <p class="text-sm font-medium text-yellow-800">
                            {{ $analytics['improvement_areas']['low_performers_count'] }} employees scored below 2.5
                        </p>
                    </div>
                @endif

                @if(count($analytics['improvement_areas']['common_training_needs']) > 0)
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-900 mb-2">Most Requested Training</h4>
                        <div class="space-y-2">
                            @foreach(array_slice($analytics['improvement_areas']['common_training_needs'], 0, 5, true) as $skill => $count)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-700">{{ $skill }}</span>
                                    <span class="text-sm font-medium text-orange-600">{{ $count }} requests</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- System Health & Bottlenecks -->
    @if(isset($analytics['bottlenecks']))
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">🚨 System Health & Bottlenecks</h3>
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