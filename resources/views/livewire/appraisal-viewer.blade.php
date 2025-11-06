<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold mb-2">{{ $appraisal->user->name }}'s Performance Appraisal</h1>
                <p class="text-orange-100">{{ $appraisal->template->name ?? 'Performance Review' }} • {{ $appraisal->template->period ?? 'Current Period' }}</p>
                <p class="text-orange-100 text-sm">{{ $appraisal->user->department }} • {{ ucfirst($appraisal->user->role) }}</p>
            </div>
            <div class="mt-4 lg:mt-0 flex flex-wrap gap-3">
                <button wire:click="exportAppraisal" 
                        class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Report
                </button>
                <a href="{{ url()->previous() }}" 
                   class="bg-white text-orange-600 hover:bg-gray-50 px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
            </div>
        </div>
    </div>

    <!-- Status and Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Status</p>
                    <p class="text-lg font-bold text-gray-900">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($appraisal->status === 'completed') bg-green-100 text-green-800
                            @elseif($appraisal->status === 'submitted') bg-blue-100 text-blue-800
                            @elseif($appraisal->status === 'hr_review') bg-purple-100 text-purple-800
                            @elseif($appraisal->status === 'ceo_review') bg-indigo-100 text-indigo-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst(str_replace('_', ' ', $appraisal->status)) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Overall Score</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $appraisal->total_score ? number_format($appraisal->total_score, 1) : 'N/A' }}
                        @if($appraisal->total_score)<span class="text-sm text-gray-500">/5.0</span>@endif
                    </p>
                </div>
                <div class="p-2 rounded-full bg-orange-50">
                    <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Manager Rating</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $appraisal->manager_overall_rating ?? 'N/A' }}</p>
                </div>
                <div class="p-2 rounded-full bg-blue-50">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Submitted</p>
                    <p class="text-sm font-bold text-gray-900">
                        {{ $appraisal->submitted_at ? $appraisal->submitted_at->format('M d, Y') : 'Not submitted' }}
                    </p>
                    @if($appraisal->submitted_at)
                        <p class="text-xs text-gray-500">{{ $appraisal->submitted_at->diffForHumans() }}</p>
                    @endif
                </div>
                <div class="p-2 rounded-full bg-green-50">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Information -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Employee Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
                <div>
                    <label class="text-sm font-medium text-gray-600">Full Name</label>
                    <p class="text-gray-900">{{ $appraisal->user->name }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Email</label>
                    <p class="text-gray-900">{{ $appraisal->user->email }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Department</label>
                    <p class="text-gray-900">{{ $appraisal->user->department }}</p>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <label class="text-sm font-medium text-gray-600">Role</label>
                    <p class="text-gray-900">{{ ucfirst($appraisal->user->role) }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Manager</label>
                    <p class="text-gray-900">{{ $appraisal->manager->name ?? 'No Manager Assigned' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Appraisal Period</label>
                    <p class="text-gray-900">{{ $appraisal->template->period ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- KPIs Section -->
    @if($appraisal->kpis->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4"/>
                </svg>
                Key Performance Indicators ({{ $appraisal->kpis->count() }})
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">KPI</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Self Rating</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager Rating</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Weightage</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Self Assessment</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($appraisal->kpis as $kpi)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $kpi->kpi_name ?: $kpi->kpi }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    @if($kpi->rating)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                            {{ $kpi->rating >= 4 ? 'bg-green-100 text-green-800' : ($kpi->rating >= 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ $kpi->rating }}/5
                                        </span>
                                    @else
                                        <span class="text-gray-400">Not rated</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    @if($kpi->manager_rating)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                            {{ $kpi->manager_rating >= 4 ? 'bg-green-100 text-green-800' : ($kpi->manager_rating >= 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ $kpi->manager_rating }}/5
                                        </span>
                                    @else
                                        <span class="text-gray-400">Not rated</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $kpi->weightage ?? 'N/A' }}%</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="max-w-xs">
                                        {{ $kpi->self_assessment ?: 'No assessment provided' }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Competencies Section -->
    @if($appraisal->competencies->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                Competencies ({{ $appraisal->competencies->count() }})
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Competency</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Self Rating</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager Rating</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Weightage</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Self Assessment</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($appraisal->competencies as $competency)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $competency->competency_name ?: $competency->competency }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    @if($competency->rating)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                            {{ $competency->rating >= 4 ? 'bg-green-100 text-green-800' : ($competency->rating >= 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ $competency->rating }}/5
                                        </span>
                                    @else
                                        <span class="text-gray-400">Not rated</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    @if($competency->manager_rating)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                            {{ $competency->manager_rating >= 4 ? 'bg-green-100 text-green-800' : ($competency->manager_rating >= 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ $competency->manager_rating }}/5
                                        </span>
                                    @else
                                        <span class="text-gray-400">Not rated</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $competency->weightage ?? 'N/A' }}%</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="max-w-xs">
                                        {{ $competency->self_assessment ?: 'No assessment provided' }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Managerial Skills Section -->
    @if($appraisal->managerialSkills->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Managerial Skills ({{ $appraisal->managerialSkills->count() }})
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Skill</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Self Rating</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager Rating</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Weightage</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Self Assessment</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($appraisal->managerialSkills as $skill)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $skill->skill_name ?: $skill->skill }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    @if($skill->rating)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                            {{ $skill->rating >= 4 ? 'bg-green-100 text-green-800' : ($skill->rating >= 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ $skill->rating }}/5
                                        </span>
                                    @else
                                        <span class="text-gray-400">Not rated</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    @if($skill->manager_rating)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                            {{ $skill->manager_rating >= 4 ? 'bg-green-100 text-green-800' : ($skill->manager_rating >= 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ $skill->manager_rating }}/5
                                        </span>
                                    @else
                                        <span class="text-gray-400">Not rated</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $skill->weightage ?? 'N/A' }}%</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="max-w-xs">
                                        {{ $skill->self_assessment ?: 'No assessment provided' }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Training Needs Section -->
    @if($appraisal->trainingNeeds->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Training Needs & Development Areas ({{ $appraisal->trainingNeeds->count() }})
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($appraisal->trainingNeeds as $need)
                    <div class="border rounded-lg p-4 bg-red-50 border-red-200">
                        <div class="flex items-start justify-between mb-3">
                            <h4 class="font-semibold text-gray-900">{{ $need->skill_area ?: 'Training Need' }}</h4>
                            @if($need->priority)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                    {{ $need->priority === 'High' ? 'bg-red-100 text-red-800' : 
                                       ($need->priority === 'Medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                    {{ $need->priority }} Priority
                                </span>
                            @endif
                        </div>
                        
                        <div class="space-y-2 text-sm">
                            @if($need->current_level)
                                <div>
                                    <span class="font-medium text-gray-600">Current Level:</span>
                                    <span class="text-gray-900">{{ $need->current_level }}</span>
                                </div>
                            @endif
                            
                            @if($need->target_level)
                                <div>
                                    <span class="font-medium text-gray-600">Target Level:</span>
                                    <span class="text-gray-900">{{ $need->target_level }}</span>
                                </div>
                            @endif
                            
                            @if($need->deadline)
                                <div>
                                    <span class="font-medium text-gray-600">Target Date:</span>
                                    <span class="text-gray-900">{{ \Carbon\Carbon::parse($need->deadline)->format('M d, Y') }}</span>
                                </div>
                            @endif
                            
                            @if($need->weaknesses_identified)
                                <div>
                                    <span class="font-medium text-gray-600">Identified Weaknesses:</span>
                                    <p class="text-gray-900 mt-1">{{ $need->weaknesses_identified }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Comments Section -->
    @if($appraisal->comments || $appraisal->manager_comments || $appraisal->hr_comments)
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                Comments & Feedback
            </h3>
            
            <div class="space-y-4">
                @if($appraisal->comments)
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h4 class="font-medium text-blue-900 mb-2">Employee Comments</h4>
                        <p class="text-blue-800">{{ $appraisal->comments }}</p>
                    </div>
                @endif
                
                @if($appraisal->manager_comments)
                    <div class="bg-green-50 rounded-lg p-4">
                        <h4 class="font-medium text-green-900 mb-2">Manager Comments</h4>
                        <p class="text-green-800">{{ $appraisal->manager_comments }}</p>
                    </div>
                @endif
                
                @if($appraisal->hr_comments)
                    <div class="bg-purple-50 rounded-lg p-4">
                        <h4 class="font-medium text-purple-900 mb-2">HR Comments</h4>
                        <p class="text-purple-800">{{ $appraisal->hr_comments }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>