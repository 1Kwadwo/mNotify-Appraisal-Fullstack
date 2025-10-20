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

    <!-- KPIs Review Section -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold">Key Performance Indicators Review</h2>
        </div>
        <div class="p-6 space-y-6">
            @foreach($appraisal->kpis as $kpi)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ $kpi->name }}</h3>
                        <span class="text-sm text-gray-500">Weight: {{ $kpi->weight }}%</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Objective</h4>
                            <p class="text-gray-600 text-sm">{{ $kpi->objective }}</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Key Results</h4>
                            <p class="text-gray-600 text-sm">{{ $kpi->key_results }}</p>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700 mb-2">Employee's Assessment</h4>
                        <p class="text-gray-600 text-sm bg-gray-50 p-3 rounded">{{ $kpi->assessment_of_performance }}</p>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Employee Rating: </span>
                            <span class="text-lg font-bold text-blue-600">{{ $kpi->rating ?? 'Not rated' }}/5</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <label class="text-sm font-medium text-gray-700">Manager Rating:</label>
                            <select wire:model="kpiRatings.{{ $kpi->id }}" 
                                    class="border border-gray-300 rounded px-3 py-1 text-sm">
                                <option value="">Select</option>
                                <option value="1">1 - Poor</option>
                                <option value="2">2 - Below Average</option>
                                <option value="3">3 - Average</option>
                                <option value="4">4 - Good</option>
                                <option value="5">5 - Excellent</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Competencies Review Section -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold">Competencies Review</h2>
        </div>
        <div class="p-6 space-y-6">
            @foreach($appraisal->competencies as $competency)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ $competency->competency_name ?? $competency->name ?? 'Competency' }}</h3>
                        <span class="text-sm text-gray-500">Weight: {{ $competency->weightage }}%</span>
                    </div>
                    
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700 mb-2">Employee's Assessment</h4>
                        <p class="text-gray-600 text-sm bg-gray-50 p-3 rounded">{{ $competency->assessment_of_performance }}</p>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Employee Rating: </span>
                            <span class="text-lg font-bold text-green-600">{{ $competency->rating ?? 'Not rated' }}/5</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <label class="text-sm font-medium text-gray-700">Manager Rating:</label>
                            <select wire:model="competencyRatings.{{ $competency->id }}" 
                                    class="border border-gray-300 rounded px-3 py-1 text-sm">
                                <option value="">Select</option>
                                <option value="1">1 - Poor</option>
                                <option value="2">2 - Below Average</option>
                                <option value="3">3 - Average</option>
                                <option value="4">4 - Good</option>
                                <option value="5">5 - Excellent</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Training Needs Review -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold">Training & Development Needs</h2>
        </div>
        <div class="p-6 space-y-4">
            @foreach($appraisal->trainingNeeds as $training)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Weaknesses Identified</h4>
                            <p class="text-gray-600 text-sm bg-red-50 p-3 rounded">{{ $training->weaknesses_identified }}</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Intervention Strategies</h4>
                            <p class="text-gray-600 text-sm bg-blue-50 p-3 rounded">{{ $training->intervention_strategies }}</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-sm font-medium text-gray-700">Deadline: </span>
                        <span class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($training->deadline)->format('M d, Y') }}</span>
                    </div>
                </div>
            @endforeach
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
            Approve & Send to HR
        </button>
    </div>
</div>