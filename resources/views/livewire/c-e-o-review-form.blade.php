<div class="max-w-6xl mx-auto py-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-200 rounded-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-purple-900">CEO Review & Approval</h1>
                <p class="text-purple-700">{{ $appraisal->template->name }} - {{ $appraisal->template->period }}</p>
                <p class="text-sm text-purple-600">Employee: {{ $appraisal->user->name }} ({{ $appraisal->user->department }})</p>
            </div>
            <div class="text-right">
                <div class="bg-white rounded-lg p-3 shadow-sm">
                    <div class="text-lg font-bold text-purple-600">CEO Review</div>
                    <div class="text-sm text-gray-600">Executive Assessment</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Appraisal Summary -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Appraisal Summary</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Manager Review Summary -->
                <div class="bg-blue-50 rounded-lg p-4">
                    <h3 class="font-semibold text-blue-900 mb-2">Manager Review</h3>
                    <p class="text-sm text-blue-700 mb-2">
                        <strong>Reviewer:</strong> {{ $appraisal->manager->name ?? 'N/A' }}
                    </p>
                    <p class="text-sm text-blue-700 mb-2">
                        <strong>Overall Rating:</strong> {{ $appraisal->manager_overall_rating ?? 'N/A' }}/5
                    </p>
                    <p class="text-sm text-blue-700">
                        <strong>Comments:</strong> {{ $appraisal->manager_comments ?? 'No comments provided' }}
                    </p>
                </div>

                <!-- HR Review Summary -->
                <div class="bg-green-50 rounded-lg p-4">
                    <h3 class="font-semibold text-green-900 mb-2">HR Review</h3>
                    <p class="text-sm text-green-700 mb-2">
                        <strong>Overall Rating:</strong> {{ $appraisal->hr_overall_rating ?? 'N/A' }}/5
                    </p>
                    <p class="text-sm text-green-700 mb-2">
                        <strong>Comments:</strong> {{ $appraisal->hr_comments ?? 'No comments provided' }}
                    </p>
                    <p class="text-sm text-green-700">
                        <strong>Recommendations:</strong> {{ $appraisal->final_recommendation ?? 'No recommendations provided' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Review Tables -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Performance Review & CEO Assessment</h2>
        </div>
        <div class="p-6">
            <!-- Part A: KPIs Review -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm">A</div>
                        <h3 class="text-lg font-semibold text-gray-900">Key Performance Indicators</h3>
                    </div>
                    <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded">Weight: {{ $appraisal->template->kpi_weight ?? 60 }}%</span>
                </div>
                
                <div class="overflow-hidden rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Objective</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Key Results</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Assessment</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Weight %</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Self Rating</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Manager Rating</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">CEO Rating</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($appraisal->kpis as $index => $kpi)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm">{{ $kpi->objective }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $kpi->key_results }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $kpi->assessment_of_performance }}</td>
                                    <td class="px-4 py-3 text-sm font-medium">{{ $kpi->weightage }}%</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $kpi->self_rating }}/5
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ $kpi->manager_rating ?? 'N/A' }}/5
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <select wire:model="ceoKpiRatings.{{ $kpi->id }}" 
                                                class="w-full border-gray-300 rounded-md text-sm focus:border-purple-500 focus:ring-purple-500">
                                            <option value="">Select Rating</option>
                                            <option value="1">1 - Needs Improvement</option>
                                            <option value="2">2 - Below Expectations</option>
                                            <option value="3">3 - Meets Expectations</option>
                                            <option value="4">4 - Exceeds Expectations</option>
                                            <option value="5">5 - Outstanding</option>
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Part B: Competencies Review -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm">B</div>
                        <h3 class="text-lg font-semibold text-gray-900">Core Competencies</h3>
                    </div>
                    <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded">Weight: {{ $appraisal->template->competency_weight ?? 40 }}%</span>
                </div>
                
                <div class="overflow-hidden rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Competency</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Description</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Self Assessment</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Weight %</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Self Rating</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Manager Rating</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">CEO Rating</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($appraisal->competencies as $competency)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-medium">{{ $competency->competency_name }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $competency->description }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $competency->self_assessment }}</td>
                                    <td class="px-4 py-3 text-sm font-medium">{{ $competency->weightage }}%</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $competency->self_rating }}/5
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ $competency->manager_rating ?? 'N/A' }}/5
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <select wire:model="ceoCompetencyRatings.{{ $competency->id }}" 
                                                class="w-full border-gray-300 rounded-md text-sm focus:border-purple-500 focus:ring-purple-500">
                                            <option value="">Select Rating</option>
                                            <option value="1">1 - Needs Improvement</option>
                                            <option value="2">2 - Below Expectations</option>
                                            <option value="3">3 - Meets Expectations</option>
                                            <option value="4">4 - Exceeds Expectations</option>
                                            <option value="5">5 - Outstanding</option>
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Part C: Training & Development (Read-only) -->
            @if($appraisal->trainingNeeds->count() > 0)
            <div class="mb-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-8 h-8 bg-yellow-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm">C</div>
                    <h3 class="text-lg font-semibold text-gray-900">Training & Development Needs</h3>
                </div>
                
                <div class="overflow-hidden rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Skill Area</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Current Level</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Target Level</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Priority</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Deadline</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($appraisal->trainingNeeds as $training)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm">{{ $training->skill_area }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $training->current_level }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $training->target_level }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                            @if($training->priority === 'High') bg-red-100 text-red-800
                                            @elseif($training->priority === 'Medium') bg-yellow-100 text-yellow-800
                                            @else bg-green-100 text-green-800 @endif">
                                            {{ $training->priority }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm">{{ $training->deadline ? \Carbon\Carbon::parse($training->deadline)->format('M d, Y') : 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Part D: Managerial Skills (if applicable) -->
            @if($appraisal->managerialSkills->count() > 0)
            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-600 text-white rounded-lg flex items-center justify-center font-semibold text-sm">D</div>
                        <h3 class="text-lg font-semibold text-gray-900">Managerial Skills</h3>
                    </div>
                    <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded">Weight: 25%</span>
                </div>
                
                <div class="overflow-hidden rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Skill</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Description</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Self Assessment</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Weight %</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Self Rating</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Manager Rating</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">CEO Rating</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($appraisal->managerialSkills as $skill)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-medium">{{ $skill->skill }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $skill->description }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $skill->self_assessment }}</td>
                                    <td class="px-4 py-3 text-sm font-medium">{{ $skill->weightage }}%</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $skill->self_rating }}/5
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ $skill->manager_rating ?? 'N/A' }}/5
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <select wire:model="ceoManagerialRatings.{{ $skill->id }}" 
                                                class="w-full border-gray-300 rounded-md text-sm focus:border-purple-500 focus:ring-purple-500">
                                            <option value="">Select Rating</option>
                                            <option value="1">1 - Needs Improvement</option>
                                            <option value="2">2 - Below Expectations</option>
                                            <option value="3">3 - Meets Expectations</option>
                                            <option value="4">4 - Exceeds Expectations</option>
                                            <option value="5">5 - Outstanding</option>
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- CEO Overall Assessment -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">CEO Overall Assessment</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- CEO Overall Rating -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">CEO Overall Rating</label>
                    <select wire:model="ceoOverallRating" 
                            class="w-full border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Select Overall Rating</option>
                        <option value="1">1 - Needs Significant Improvement</option>
                        <option value="2">2 - Below Expectations</option>
                        <option value="3">3 - Meets Expectations</option>
                        <option value="4">4 - Exceeds Expectations</option>
                        <option value="5">5 - Outstanding Performance</option>
                    </select>
                    @error('ceoOverallRating') 
                        <span class="text-red-500 text-sm">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Performance Recommendation -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Performance Recommendation</label>
                    <select wire:model="performanceRecommendation" 
                            class="w-full border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Select Recommendation</option>
                        <option value="promotion">Recommend for Promotion</option>
                        <option value="salary_increase">Recommend Salary Increase</option>
                        <option value="maintain">Maintain Current Position</option>
                        <option value="development_plan">Requires Development Plan</option>
                        <option value="performance_improvement">Performance Improvement Required</option>
                    </select>
                    @error('performanceRecommendation') 
                        <span class="text-red-500 text-sm">{{ $message }}</span> 
                    @enderror
                </div>
            </div>

            <!-- CEO Comments -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">CEO Comments & Feedback</label>
                <textarea wire:model="ceoComments" 
                          rows="4" 
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                          placeholder="Provide detailed feedback on performance, achievements, areas for improvement, and strategic recommendations..."></textarea>
                @error('ceoComments') 
                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Strategic Notes -->
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Strategic Notes (Optional)</label>
                <textarea wire:model="strategicNotes" 
                          rows="3" 
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                          placeholder="Any strategic considerations, future role alignment, or organizational impact notes..."></textarea>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-between items-center">
        <a href="{{ route('dashboard') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition-colors">
            ← Back to Dashboard
        </a>
        
        <div class="flex space-x-3">
            <button wire:click="saveDraft" 
                    wire:loading.attr="disabled"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center">
                <svg wire:loading.remove wire:target="saveDraft" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                </svg>
                <svg wire:loading wire:target="saveDraft" class="animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="saveDraft">Save Draft</span>
                <span wire:loading wire:target="saveDraft">Saving...</span>
            </button>
            
            <button wire:click="approveAndForward" 
                    wire:loading.attr="disabled"
                    class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors flex items-center">
                <svg wire:loading.remove wire:target="approveAndForward" class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                <svg wire:loading wire:target="approveAndForward" class="animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="approveAndForward">Approve & Forward to HR</span>
                <span wire:loading wire:target="approveAndForward">Processing...</span>
            </button>
        </div>
    </div>

    <!-- Notification Preview -->
    @if(session('notifications_sent'))
        <div class="mt-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <h3 class="font-semibold text-green-900 mb-2">Notifications Sent:</h3>
            <ul class="text-sm text-green-700 space-y-1">
                @foreach(session('notifications_sent') as $recipient => $message)
                    <li><strong>{{ ucfirst($recipient) }}:</strong> {{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>