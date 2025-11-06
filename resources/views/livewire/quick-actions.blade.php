<div class="space-y-6">
    <!-- Draft Appraisals -->
    <div class="bg-gradient-to-r from-orange-50 to-orange-100 border border-orange-200 rounded-2xl p-6 shadow-lg">
        <h3 class="text-base font-bold text-orange-700 mb-4 flex items-center">
            <div class="w-8 h-8 bg-orange-500 rounded-xl flex items-center justify-center mr-3 shadow-lg">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2v1a2 2 0 002 2h8a2 2 0 002-2V3a2 2 0 012 2v6h-3a3 3 0 00-3 3v3H6a2 2 0 01-2-2V5zm8 8a1 1 0 00-1 1v3h3a1 1 0 00-1-1h-1v-3z" clip-rule="evenodd"/>
                </svg>
            </div>
            Draft Appraisals
        </h3>
        
        @if(count($draftAppraisals) > 0)
            <div class="space-y-3">
                @foreach(array_slice($draftAppraisals, 0, 2) as $draft)
                    <div class="p-4 bg-white rounded-xl border border-orange-200 shadow-sm hover:shadow-md transition-all duration-300">
                        <h4 class="font-bold text-gray-900 text-sm">{{ $draft['template']['name'] ?? 'Unknown Template' }}</h4>
                        <div class="flex justify-between items-center mt-2">
                            <p class="text-xs text-gray-600 font-medium">{{ $draft['template']['period'] ?? 'Unknown Period' }}</p>
                            <a href="{{ route('appraisals.show', $draft['id']) }}" 
                               class="text-xs text-orange-600 hover:text-orange-800 font-bold bg-orange-50 px-3 py-1 rounded-lg hover:bg-orange-100 transition-colors">
                                Continue →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-6">
                <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="text-gray-500 text-sm font-medium">No draft appraisals</p>
            </div>
        @endif
    </div>

    <!-- Upcoming Deadlines -->
    <div class="bg-gradient-to-r from-red-50 to-orange-50 border border-red-200 rounded-2xl p-6 shadow-lg">
        <h3 class="text-base font-bold text-red-700 mb-4 flex items-center">
            <div class="w-8 h-8 bg-red-500 rounded-xl flex items-center justify-center mr-3 shadow-lg">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                </svg>
            </div>
            Training Deadlines
        </h3>
        
        @if(count($upcomingDeadlines) > 0)
            <div class="space-y-2">
                @foreach(array_slice($upcomingDeadlines, 0, 2) as $deadline)
                    <div class="p-2 rounded border
                        @if($deadline['days_remaining'] <= 7) bg-red-50 border-red-200
                        @elseif($deadline['days_remaining'] <= 14) bg-yellow-50 border-yellow-200
                        @else bg-blue-50 border-blue-200 @endif">
                        
                        <div class="flex justify-between items-center">
                            <h4 class="font-medium text-gray-900 text-xs">Training Due</h4>
                            <span class="text-xs px-2 py-0.5 rounded-full
                                @if($deadline['days_remaining'] <= 7) bg-red-100 text-red-800
                                @elseif($deadline['days_remaining'] <= 14) bg-yellow-100 text-yellow-800
                                @else bg-blue-100 text-blue-800 @endif">
                                {{ $deadline['days_remaining'] }} days
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ \Str::limit($deadline['strategies'], 40) }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4">
                <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-500 text-xs mt-1">No upcoming deadlines</p>
            </div>
        @endif
    </div>

    <!-- Recent Activity -->
    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl p-6 shadow-lg">
        <h3 class="text-base font-bold text-green-700 mb-4 flex items-center">
            <div class="w-8 h-8 bg-green-500 rounded-xl flex items-center justify-center mr-3 shadow-lg">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd"/>
                </svg>
            </div>
            Recent Activity
        </h3>
        
        @if(count($recentActivity) > 0)
            <div class="space-y-2">
                @foreach(array_slice($recentActivity, 0, 2) as $activity)
                    <div class="p-2 bg-gray-50 rounded">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-medium text-gray-900">{{ $activity['action'] }}</p>
                                <p class="text-xs text-gray-500">{{ $activity['date'] }}</p>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                @if($activity['status'] === 'completed') bg-green-100 text-green-800
                                @elseif($activity['status'] === 'submitted') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $activity['status'])) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4">
                <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-500 text-xs mt-1">No recent activity</p>
            </div>
        @endif
    </div>
</div>