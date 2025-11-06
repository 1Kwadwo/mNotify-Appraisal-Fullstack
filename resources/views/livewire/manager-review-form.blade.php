<div class="max-w-6xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-orange-600">Manager Review</h1>
                <p class="text-gray-600">{{ $appraisal->template->name }} - {{ $appraisal->template->period }}</p>
                <p class="text-sm text-gray-500">Employee: {{ $appraisal->user->name }} ({{ $appraisal->user->department }})</p>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                    Pending Manager Review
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

    <!-- Employee's Self-Assessment Summary -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
        <h2 class="text-xl font-semibold text-blue-900 mb-4">Employee Self-Assessment Summary</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded p-4">
                <h3 class="font-medium text-gray-700">KPIs</h3>
                <p class="text-2xl font-bold text-blue-600">{{ $appraisal->kpis->count() }}</p>
                <p class="text-sm text-gray-500">items completed</p>
            </div>
            <div class="bg-white rounded p-4">
                <h3 class="font-medium text-gray-700">Competencies</h3>
                <p class="text-2xl font-bold text-green-600">{{ $appraisal->competencies->count() }}</p>
                <p class="text-sm text-gray-500">items completed</p>
            </div>
            <div class="bg-white rounded p-4">
                <h3 class="font-medium text-gray-700">Training Needs</h3>
                <p class="text-2xl font-bold text-purple-600">{{ $appraisal->trainingNeeds->count() }}</p>
                <p class="text-sm text-gray-500">items identified</p>
            </div>
        </div>
    </div>

    <!-- Part A: KPIs Review Section -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-orange-50">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-orange-800">Part A: Key Performance Indicators Review</h2>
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
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Assessment of Performance</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Weightage (%)</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Employee Rating</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Manager Rating</th>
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
                                <td class="px-4 py-4 text-sm text-center">
                                    <select wire:model="kpiRatings.{{ $kpi->id }}" 
                                            class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                                        <option value="">Select</option>
                                        <option value="1">1 - Poor</option>
                                        <option value="2">2 - Below Average</option>
                                        <option value="3">3 - Average</option>
                                        <option value="4">4 - Good</option>
                                        <option value="5">5 - Excellent</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center text-gray-500">
                No KPIs found for this appraisal.
            </div>
        @endif
    </div>

    <!-- Part B: Competencies Review Section -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-green-50">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-green-800">Part B: Competencies Review</h2>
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
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Weightage (%)</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Employee Rating</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Manager Rating</th>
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
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ $competency->rating ?? 'N/A' }}/5
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-center">
                                    <select wire:model="competencyRatings.{{ $competency->id }}" 
                                            class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <option value="">Select</option>
                                        <option value="1">1 - Poor</option>
                                        <option value="2">2 - Below Average</option>
                                        <option value="3">3 - Average</option>
                                        <option value="4">4 - Good</option>
                                        <option value="5">5 - Excellent</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center text-gray-500">
                No competencies found for this appraisal.
            </div>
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
            <div class="p-6 text-center text-gray-500">
                No training needs identified for this appraisal.
            </div>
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
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Weightage (%)</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Employee Rating</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Manager Rating</th>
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
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ $skill->self_rating ?? $skill->rating ?? 'N/A' }}/5
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-center">
                                    <select wire:model="managerialSkillRatings.{{ $skill->id }}" 
                                            class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                        <option value="">Select</option>
                                        <option value="1">1 - Poor</option>
                                        <option value="2">2 - Below Average</option>
                                        <option value="3">3 - Average</option>
                                        <option value="4">4 - Good</option>
                                        <option value="5">5 - Excellent</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Score Summary -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-semibold text-gray-800">Performance Score Summary</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-orange-50 rounded-lg p-4 text-center">
                    <h3 class="text-sm font-medium text-orange-800 mb-2">KPI Score</h3>
                    <p class="text-2xl font-bold text-orange-600">{{ number_format($this->calculateManagerScore($appraisal->kpis, $kpiRatings), 2) }}/5</p>
                </div>
                <div class="bg-green-50 rounded-lg p-4 text-center">
                    <h3 class="text-sm font-medium text-green-800 mb-2">Competency Score</h3>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($this->calculateManagerScore($appraisal->competencies, $competencyRatings), 2) }}/5</p>
                </div>
                @if($appraisal->managerialSkills->count() > 0)
                    <div class="bg-indigo-50 rounded-lg p-4 text-center">
                        <h3 class="text-sm font-medium text-indigo-800 mb-2">Managerial Score</h3>
                        <p class="text-2xl font-bold text-indigo-600">{{ number_format($this->calculateManagerScore($appraisal->managerialSkills, $managerialSkillRatings), 2) }}/5</p>
                    </div>
                @endif
                <div class="bg-blue-50 rounded-lg p-4 text-center">
                    <h3 class="text-sm font-medium text-blue-800 mb-2">Overall Score</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($this->calculateManagerWeightedScores()['overall_score'], 2) }}/5</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Manager Feedback Form -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold">Manager Feedback</h2>
        </div>
        <div class="p-6 space-y-6">
            <!-- Overall Rating -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Overall Performance Rating *</label>
                <select wire:model="overallRating" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select overall rating</option>
                    <option value="1">1 - Poor (Does not meet expectations)</option>
                    <option value="2">2 - Below Average (Partially meets expectations)</option>
                    <option value="3">3 - Average (Meets expectations)</option>
                    <option value="4">4 - Good (Exceeds expectations)</option>
                    <option value="5">5 - Excellent (Far exceeds expectations)</option>
                </select>
                @error('overallRating') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Manager Comments -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Manager Comments *</label>
                <textarea wire:model="managerComments" rows="6"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                          placeholder="Provide detailed feedback on the employee's performance, achievements, areas for improvement, and overall assessment..."></textarea>
                @error('managerComments') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Development Recommendations -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Development Recommendations</label>
                <textarea wire:model="developmentRecommendations" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                          placeholder="Suggest specific development opportunities, training programs, or career advancement recommendations..."></textarea>
            </div>

            <!-- Promotion Recommendation -->
            <div class="flex items-center">
                <input type="checkbox" wire:model="recommendForPromotion" 
                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label class="ml-2 block text-sm text-gray-700">
                    I recommend this employee for promotion consideration
                </label>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-between">
        <button wire:click="sendBackToEmployee" 
                class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-medium">
            Send Back for Revision
        </button>
        
        <button wire:click="approveAppraisal" 
                class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg font-medium">
            Approve & Send to CEO
        </button>
    </div>
</div>