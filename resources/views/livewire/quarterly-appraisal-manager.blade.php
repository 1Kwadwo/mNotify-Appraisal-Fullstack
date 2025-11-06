<div class="space-y-6">
    <!-- Current Quarter Info -->
    <div class="bg-gradient-to-r from-orange-50 to-orange-100 border border-orange-200 rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-orange-900">Quarterly Performance Appraisals</h2>
                <p class="text-orange-700">Current Period: {{ $currentQuarter }} {{ $currentYear }}</p>
                <p class="text-sm text-orange-600">Complete your performance review every quarter</p>
            </div>
            <div class="text-right">
                <div class="bg-white rounded-lg p-3 shadow-sm">
                    <div class="text-2xl font-bold text-orange-600">{{ $currentQuarter }}</div>
                    <div class="text-sm text-gray-600">{{ $currentYear }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Quarterly Appraisals -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-orange-600">Available Quarterly Appraisals</h3>
            <p class="text-sm text-gray-600">Start or continue your quarterly performance reviews</p>
        </div>
        
        @if($availableTemplates->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($availableTemplates as $template)
                    @php $status = $this->getQuarterStatus($template->period); @endphp
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <h4 class="font-medium text-gray-900">{{ $template->name }}</h4>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        bg-{{ $status['color'] }}-100 text-{{ $status['color'] }}-800">
                                        {{ $status['text'] }}
                                    </span>
                                    @if($template->is_active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500 mt-1">{{ $template->period }}</p>
                                <div class="text-xs text-gray-400 mt-1">
                                    KPI: {{ $template->kpi_weight }}% • Competencies: {{ $template->competency_weight }}%
                                    @if(auth()->user()->isManager())
                                        • Managerial Skills: 25%
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                @if($status['status'] === 'not_started')
                                    <button wire:click="createQuarterlyAppraisal({{ $template->id }})" 
                                            class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                        Start {{ $template->period }} Appraisal
                                    </button>
                                @else
                                    @php
                                        $appraisal = App\Models\Appraisal::where('user_id', auth()->id())
                                            ->where('template_id', $template->id)->first();
                                    @endphp
                                    @if($appraisal)
                                        <a href="{{ route('appraisals.show', $appraisal->id) }}" 
                                           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                            @if($status['status'] === 'in_progress')
                                                Continue Appraisal
                                            @else
                                                View Appraisal
                                            @endif
                                        </a>
                                    @else
                                        <button wire:click="createQuarterlyAppraisal({{ $template->id }})" 
                                                class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                            Start {{ $template->period }} Appraisal
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No Quarterly Templates Available</h3>
                <p class="mt-1 text-sm text-gray-500">Contact HR to set up quarterly appraisal templates.</p>
            </div>
        @endif
    </div>

    <!-- Quarterly History -->
    @if($quarterlyHistory->count() > 0)
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Quarterly Appraisal History</h3>
                <p class="text-sm text-gray-600">Your performance review history by quarter</p>
            </div>
            
            <div class="divide-y divide-gray-200">
                @foreach($quarterlyHistory as $period => $appraisals)
                    <div class="px-6 py-4">
                        <h4 class="font-medium text-gray-900 mb-3">{{ $period }}</h4>
                        <div class="space-y-2">
                            @foreach($appraisals as $appraisal)
                                <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                                    <div class="flex items-center space-x-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            @if($appraisal->status === 'completed') bg-green-100 text-green-800
                                            @elseif($appraisal->status === 'submitted') bg-blue-100 text-blue-800
                                            @elseif($appraisal->status === 'draft') bg-yellow-100 text-yellow-800
                                            @else bg-purple-100 text-purple-800 @endif">
                                            {{ ucfirst(str_replace('_', ' ', $appraisal->status)) }}
                                        </span>
                                        @if($appraisal->total_score)
                                            <span class="text-sm font-medium text-gray-900">
                                                Score: {{ number_format($appraisal->total_score, 1) }}/5.0
                                            </span>
                                        @endif
                                        @if($appraisal->completed_at)
                                            <span class="text-xs text-gray-500">
                                                Completed: {{ is_string($appraisal->completed_at) ? $appraisal->completed_at : $appraisal->completed_at->format('M d, Y') }}
                                            </span>
                                        @endif
                                    </div>
                                    <a href="{{ route('appraisals.show', $appraisal->id) }}" 
                                       class="text-orange-600 hover:text-orange-800 text-sm font-medium">
                                        View Details →
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Quarterly Performance Insights -->
    @if($quarterlyHistory->count() > 1)
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Quarterly Performance Trends</h3>
            </div>
            <div class="p-6">
                @php
                    $completedAppraisals = $quarterlyHistory->flatten()->where('status', 'completed');
                    $averageScore = $completedAppraisals->avg('total_score') ?? 0;
                    $latestAppraisal = $completedAppraisals->sortByDesc('completed_at')->first();
                    $latestScore = $latestAppraisal ? $latestAppraisal->total_score ?? 0 : 0;
                    $previousAppraisal = $completedAppraisals->sortByDesc('completed_at')->skip(1)->first();
                    $previousScore = $previousAppraisal ? $previousAppraisal->total_score ?? 0 : 0;
                    $improvementTrend = $completedAppraisals->count() > 1 ? 
                        ($latestScore > $previousScore) : null;
                @endphp
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-orange-600">{{ $completedAppraisals->count() }}</div>
                        <div class="text-sm text-gray-600">Quarters Completed</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ number_format($averageScore, 1) }}/5.0</div>
                        <div class="text-sm text-gray-600">Average Score</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold {{ $improvementTrend === true ? 'text-green-600' : ($improvementTrend === false ? 'text-red-600' : 'text-gray-600') }}">
                            @if($improvementTrend === true) 
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                                    </svg>
                                    Improving
                                </span>
                            @elseif($improvementTrend === false)
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                                    </svg>
                                    Declining
                                </span>
                            @else 
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                    </svg>
                                    Stable
                                </span>
                            @endif
                        </div>
                        <div class="text-sm text-gray-600">Performance Trend</div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>