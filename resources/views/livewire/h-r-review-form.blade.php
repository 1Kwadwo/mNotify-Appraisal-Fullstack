<div class="max-w-6xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">HR Final Review</h1>
                <p class="text-gray-600">{{ $appraisal->template->name }} - {{ $appraisal->template->period }}</p>
                <p class="text-sm text-gray-500">
                    Employee: {{ $appraisal->user->name }} ({{ $appraisal->user->department }}) • 
                    Manager: {{ $appraisal->manager->name ?? 'N/A' }}
                </p>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    Ready for HR Final Approval
                </span>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('message') }}
        </div>
    @endif
    
    @if (session()->has('error'))
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif
    
    @if ($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Performance Summary -->
    <div class="bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 rounded-lg p-6 mb-8">
        <h2 class="text-xl font-semibold text-blue-900 mb-4">Performance Score Summary</h2>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="bg-white rounded p-4 text-center">
                <h3 class="font-medium text-gray-700">KPI Score</h3>
                <p class="text-2xl font-bold text-orange-600">{{ number_format($this->calculateSectionScore($appraisal->kpis, 'manager_rating'), 2) }}/5</p>
                <p class="text-xs text-gray-500">{{ $appraisal->managerialSkills->count() > 0 ? '45%' : '60%' }} weight</p>
            </div>
            <div class="bg-white rounded p-4 text-center">
                <h3 class="font-medium text-gray-700">Competency Score</h3>
                <p class="text-2xl font-bold text-green-600">{{ number_format($this->calculateSectionScore($appraisal->competencies, 'manager_rating'), 2) }}/5</p>
                <p class="text-xs text-gray-500">{{ $appraisal->managerialSkills->count() > 0 ? '30%' : '40%' }} weight</p>
            </div>
            @if($appraisal->managerialSkills->count() > 0)
                <div class="bg-white rounded p-4 text-center">
                    <h3 class="font-medium text-gray-700">Managerial Score</h3>
                    <p class="text-2xl font-bold text-indigo-600">{{ number_format($this->calculateSectionScore($appraisal->managerialSkills, 'manager_rating'), 2) }}/5</p>
                    <p class="text-xs text-gray-500">25% weight</p>
                </div>
            @endif
            <div class="bg-white rounded p-4 text-center">
                <h3 class="font-medium text-gray-700">Manager Total</h3>
                <p class="text-2xl font-bold text-blue-600">{{ number_format($appraisal->manager_score ?? 0, 2) }}/5</p>
                <p class="text-xs text-gray-500">Manager Assessment</p>
            </div>
            <div class="bg-white rounded p-4 text-center">
                <h3 class="font-medium text-gray-700">Final Score</h3>
                <p class="text-3xl font-bold text-purple-600">{{ number_format($appraisal->hr_final_score ?? $appraisal->total_score ?? 0, 2) }}/5</p>
                @php $performance = $this->getPerformanceLevel(); @endphp
                <p class="text-xs text-{{ $performance['color'] }}-600 font-medium">{{ $performance['level'] }}</p>
            </div>
        </div>
    </div>

    <!-- CEO Assessment Summary -->
    @if($appraisal->ceo_overall_rating || $appraisal->ceo_comments)
    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-200 rounded-lg p-6 mb-8">
        <h2 class="text-xl font-semibold text-purple-900 mb-4">CEO Assessment & Recommendations</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- CEO Rating & Recommendation -->
            <div class="bg-white rounded-lg p-4">
                <h3 class="font-semibold text-purple-900 mb-3">Executive Assessment</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-700">CEO Overall Rating:</span>
                        <span class="font-bold text-purple-600">{{ $appraisal->ceo_overall_rating ?? 'N/A' }}/5</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-700">Recommendation:</span>
                        <span class="font-medium text-purple-800 capitalize">
                            {{ str_replace('_', ' ', $appraisal->performance_recommendation ?? 'N/A') }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-700">Reviewed By:</span>
                        <span class="text-gray-600">CEO</span>
                    </div>
                </div>
            </div>

            <!-- CEO Comments -->
            <div class="bg-white rounded-lg p-4">
                <h3 class="font-semibold text-purple-900 mb-3">CEO Feedback</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Comments:</label>
                        <p class="text-sm text-gray-800 mt-1 bg-gray-50 p-2 rounded">
                            {{ $appraisal->ceo_comments ?? 'No comments provided' }}
                        </p>
                    </div>
                    @if($appraisal->strategic_notes)
                    <div>
                        <label class="text-sm font-medium text-gray-700">Strategic Notes:</label>
                        <p class="text-sm text-gray-800 mt-1 bg-gray-50 p-2 rounded">
                            {{ $appraisal->strategic_notes }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Part A: KPIs Review Data -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-orange-50">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-orange-800">Part A: Key Performance Indicators</h2>
                <div class="text-sm text-gray-600">
                    Total Weightage: <span class="font-semibold {{ $this->getKpiWeightageTotal() == 100 ? 'text-green-600' : 'text-red-600' }}">{{ $this->getKpiWeightageTotal() }}%</span>
                </div>
            </div>
        </div>
        
        @if($appraisal->kpis->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Objective</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Key Results</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Assessment</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Weight (%)</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Employee</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Manager</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">CEO</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($appraisal->kpis as $index => $kpi)
                            <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $kpi->objective ?? $kpi->name ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $kpi->key_results ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $kpi->assessment_of_performance ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    <span class="font-semibold">{{ $kpi->weightage ?? $kpi->weight ?? 0 }}%</span>
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $kpi->rating ?? 'N/A' }}/5
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                        {{ $kpi->manager_rating ?? 'N/A' }}/5
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        {{ $kpi->ceo_rating ?? 'N/A' }}/5
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center text-gray-500">No KPIs found for this appraisal.</div>
        @endif
    </div>

    <!-- Part B: Competencies Review Data -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-green-50">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-green-800">Part B: Competencies</h2>
                <div class="text-sm text-gray-600">
                    Total Weightage: <span class="font-semibold {{ $this->getCompetencyWeightageTotal() == 100 ? 'text-green-600' : 'text-red-600' }}">{{ $this->getCompetencyWeightageTotal() }}%</span>
                </div>
            </div>
        </div>
        
        @if($appraisal->competencies->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Competency</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Self Assessment</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Weight (%)</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Employee</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Manager</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($appraisal->competencies as $index => $competency)
                            <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $competency->competency_name ?? $competency->name ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $competency->description ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $competency->assessment_of_performance ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    <span class="font-semibold">{{ $competency->weightage ?? $competency->weight ?? 0 }}%</span>
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $competency->rating ?? 'N/A' }}/5
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ $competency->manager_rating ?? 'N/A' }}/5
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center text-gray-500">No competencies found for this appraisal.</div>
        @endif
    </div>

    <!-- Part C: Training & Development Needs -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-purple-50">
            <h2 class="text-xl font-semibold text-purple-800">Part C: Training & Development Needs</h2>
        </div>
        
        @if($appraisal->trainingNeeds->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Skill Area</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Current Level</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Target Level</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Priority</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Deadline</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Certificate</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($appraisal->trainingNeeds as $index => $training)
                            <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $training->skill_area ?? $training->weaknesses_identified ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    {{ $training->current_level ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    {{ $training->target_level ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    @if($training->priority)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            {{ $training->priority === 'High' ? 'bg-red-100 text-red-800' : 
                                               ($training->priority === 'Medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                            {{ $training->priority }}
                                        </span>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    {{ $training->deadline ? \Carbon\Carbon::parse($training->deadline)->format('M d, Y') : 'N/A' }}
                                </td>
                                <td class="px-4 py-4 text-sm text-center">
                                    @if($training->certificate_path)
                                        <a href="{{ Storage::url($training->certificate_path) }}" 
                                           target="_blank" 
                                           class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full hover:bg-blue-200 transition-colors">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            View Certificate
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-xs">No certificate</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center text-gray-500">No training needs identified for this appraisal.</div>
        @endif
    </div>

    <!-- Part D: Managerial Skills (if applicable) -->
    @if($appraisal->managerialSkills->count() > 0)
        <div class="bg-white rounded-lg shadow-md mb-8">
            <div class="px-6 py-4 border-b border-gray-200 bg-indigo-50">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-indigo-800">Part D: Managerial Skills</h2>
                    <div class="text-sm text-gray-600">
                        Total Weightage: <span class="font-semibold {{ $this->getManagerialSkillWeightageTotal() == 100 ? 'text-green-600' : 'text-red-600' }}">{{ $this->getManagerialSkillWeightageTotal() }}%</span>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Skill</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Self Assessment</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Weight (%)</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Employee</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Manager</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($appraisal->managerialSkills as $index => $skill)
                            <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $skill->skill ?? $skill->competency ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $skill->description ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900 border-r max-w-xs">
                                    <div class="break-words">{{ $skill->self_assessment ?? $skill->assessment_of_performance ?? 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    <span class="font-semibold">{{ $skill->weightage ?? $skill->weight ?? 0 }}%</span>
                                </td>
                                <td class="px-4 py-4 text-sm text-center border-r">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $skill->self_rating ?? $skill->rating ?? 'N/A' }}/5
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ $skill->manager_rating ?? 'N/A' }}/5
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Manager's Review Summary -->
    @if($appraisal->manager_comments)
        <div class="bg-white rounded-lg shadow-md mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold">Manager's Review Summary</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-medium text-gray-700 mb-2">Manager Overall Rating</h3>
                        <p class="text-2xl font-bold text-blue-600">{{ $appraisal->manager_overall_rating ?? 'N/A' }}/5</p>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-700 mb-2">Promotion Recommendation</h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $appraisal->recommend_for_promotion ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $appraisal->recommend_for_promotion ? 'Recommended' : 'Not Recommended' }}
                        </span>
                    </div>
                </div>
                <div class="mt-4">
                    <h3 class="font-medium text-gray-700 mb-2">Manager Comments</h3>
                    <p class="text-gray-600 bg-gray-50 p-4 rounded">{{ $appraisal->manager_comments }}</p>
                </div>
                @if($appraisal->development_recommendations)
                    <div class="mt-4">
                        <h3 class="font-medium text-gray-700 mb-2">Development Recommendations</h3>
                        <p class="text-gray-600 bg-blue-50 p-4 rounded">{{ $appraisal->development_recommendations }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Audit Trail -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-semibold text-gray-800">Appraisal Audit Trail</h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($auditTrail as $entry)
                    <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <h4 class="text-sm font-medium text-gray-900">{{ str_replace('_', ' ', $entry['action']) }}</h4>
                                <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($entry['timestamp'])->format('M d, Y H:i') }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">
                                <span class="font-medium">{{ $entry['user'] }}</span> - 
                                @if(is_array($entry['details']))
                                    {{ $entry['details']['description'] ?? 'Completed action' }}
                                @else
                                    {{ $entry['details'] }}
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- HR Final Review Form -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold">HR Final Review & Decisions</h2>
        </div>
        <div class="p-6 space-y-6">
            <!-- HR Overall Rating -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">HR Overall Rating *</label>
                <select wire:model="hrOverallRating" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select HR final rating</option>
                    <option value="1">1 - Poor (Requires immediate improvement)</option>
                    <option value="2">2 - Below Average (Needs development)</option>
                    <option value="3">3 - Average (Meets company standards)</option>
                    <option value="4">4 - Good (Strong performer)</option>
                    <option value="5">5 - Excellent (Top performer)</option>
                </select>
                @error('hrOverallRating') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- HR Comments -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">HR Comments *</label>
                <textarea wire:model="hrComments" rows="6"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                          placeholder="Provide comprehensive HR feedback including performance assessment, career development recommendations, and any HR-specific observations..."></textarea>
                @error('hrComments') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Final Recommendation -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Final Recommendation *</label>
                <select wire:model="finalRecommendation" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select final recommendation</option>
                    <option value="continue_current_role">Continue in Current Role</option>
                    <option value="promotion_ready">Ready for Promotion</option>
                    <option value="lateral_move">Consider Lateral Move</option>
                    <option value="development_needed">Additional Development Needed</option>
                    <option value="performance_improvement">Performance Improvement Plan Required</option>
                </select>
                @error('finalRecommendation') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Compensation & Benefits -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Salary Increase (%)</label>
                    <input type="number" wire:model="salaryIncrease" min="0" max="100" step="0.1"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="e.g., 5.0">
                    <p class="text-xs text-gray-500 mt-1">Recommended salary increase percentage</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Training Budget Approved ($)</label>
                    <input type="number" wire:model="trainingBudgetApproved" min="0" step="100"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="e.g., 2000">
                    <p class="text-xs text-gray-500 mt-1">Budget approved for training and development</p>
                </div>
            </div>

            <!-- Action Checkboxes -->
            <div class="space-y-3">
                <div class="flex items-center">
                    <input type="checkbox" wire:model="promotionRecommendation" 
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label class="ml-2 block text-sm text-gray-700">
                        Recommend for promotion in next cycle
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" wire:model="performanceImprovement" 
                           class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                    <label class="ml-2 block text-sm text-gray-700">
                        Requires Performance Improvement Plan (PIP)
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Test Button for Debugging -->
    <div class="mb-4">
        <button wire:click="testButton" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium">
            Test Button (Debug)
        </button>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-between">
        <button wire:click="sendBackToManager" 
                wire:loading.attr="disabled"
                wire:loading.class="opacity-50 cursor-not-allowed"
                onclick="console.log('Send Back to Manager clicked')"
                class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-medium disabled:opacity-50">
            <span wire:loading.remove wire:target="sendBackToManager">Send Back to Manager</span>
            <span wire:loading wire:target="sendBackToManager">Processing...</span>
        </button>
        
        <button wire:click="approveAppraisal" 
                wire:loading.attr="disabled"
                wire:loading.class="opacity-50 cursor-not-allowed"
                onclick="console.log('Final Approval clicked')"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium disabled:opacity-50">
            <span wire:loading.remove wire:target="approveAppraisal">Final Approval & Complete</span>
            <span wire:loading wire:target="approveAppraisal">Processing...</span>
        </button>
    </div>
</div>