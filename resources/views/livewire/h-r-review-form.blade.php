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

    <!-- Performance Summary -->
    <div class="bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 rounded-lg p-6 mb-8">
        <h2 class="text-xl font-semibold text-blue-900 mb-4">Performance Summary</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded p-4 text-center">
                <h3 class="font-medium text-gray-700">KPI Score</h3>
                <p class="text-2xl font-bold text-blue-600">{{ number_format($appraisal->kpi_score ?? 0, 1) }}/5.0</p>
                <p class="text-xs text-gray-500">{{ $appraisal->user->isManager() ? '45%' : '60%' }} weight</p>
            </div>
            <div class="bg-white rounded p-4 text-center">
                <h3 class="font-medium text-gray-700">Competency Score</h3>
                <p class="text-2xl font-bold text-green-600">{{ number_format($appraisal->competency_score ?? 0, 1) }}/5.0</p>
                <p class="text-xs text-gray-500">{{ $appraisal->user->isManager() ? '30%' : '40%' }} weight</p>
            </div>
            @if($appraisal->user->isManager() && $appraisal->managerial_score)
                <div class="bg-white rounded p-4 text-center">
                    <h3 class="font-medium text-gray-700">Managerial Score</h3>
                    <p class="text-2xl font-bold text-purple-600">{{ number_format($appraisal->managerial_score, 1) }}/5.0</p>
                    <p class="text-xs text-gray-500">25% weight</p>
                </div>
            @endif
            <div class="bg-white rounded p-4 text-center">
                <h3 class="font-medium text-gray-700">Total Score</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ number_format($appraisal->total_score ?? 0, 1) }}/5.0</p>
                @php $performance = $this->getPerformanceLevel(); @endphp
                <p class="text-xs text-{{ $performance['color'] }}-600 font-medium">{{ $performance['level'] }}</p>
            </div>
        </div>
    </div>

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

    <!-- Training Needs & Budget -->
    @if($appraisal->trainingNeeds->count() > 0)
        <div class="bg-white rounded-lg shadow-md mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold">Training & Development Needs</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($appraisal->trainingNeeds as $training)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-gray-700 mb-2">Intervention Strategy</h4>
                                    <p class="text-gray-600 text-sm">{{ $training->intervention_strategies }}</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-700 mb-2">Deadline</h4>
                                    <p class="text-gray-600 text-sm">{{ \Carbon\Carbon::parse($training->deadline)->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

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

    <!-- Action Buttons -->
    <div class="flex justify-between">
        <button wire:click="sendBackToManager" 
                class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-medium">
            Send Back to Manager
        </button>
        
        <button wire:click="approveAppraisal" 
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium">
            Final Approval & Complete
        </button>
    </div>
</div>