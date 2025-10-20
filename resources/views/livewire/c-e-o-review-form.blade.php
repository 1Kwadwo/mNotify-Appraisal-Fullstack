<div class="max-w-4xl mx-auto py-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-200 rounded-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-purple-900">CEO Final Approval</h1>
                <p class="text-purple-700">{{ $appraisal->template->name }} - {{ $appraisal->template->period }}</p>
                <p class="text-sm text-purple-600">Employee: {{ $appraisal->user->name }} ({{ $appraisal->user->department }})</p>
            </div>
            <div class="text-right">
                <div class="bg-white rounded-lg p-3 shadow-sm">
                    <div class="text-lg font-bold text-purple-600">Final Review</div>
                    <div class="text-sm text-gray-600">CEO Approval Required</div>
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

    <!-- Performance Overview -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Performance Overview</h2>
        </div>
        <div class="p-6">
            <!-- KPIs Summary -->
            <div class="mb-6">
                <h3 class="font-medium text-gray-900 mb-3">Key Performance Indicators ({{ $appraisal->template->kpi_weight ?? 60 }}%)</h3>
                <div class="space-y-3">
                    @foreach($appraisal->kpis as $kpi)
                        <div class="flex justify-between items-center bg-gray-50 rounded-lg p-3">
                            <div>
                                <span class="font-medium">{{ $kpi->name }}</span>
                                <p class="text-sm text-gray-600">{{ $kpi->objective }}</p>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500">Self: {{ $kpi->self_rating }}/5</div>
                                <div class="text-sm font-medium">Manager: {{ $kpi->manager_rating ?? 'N/A' }}/5</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Competencies Summary -->
            <div>
                <h3 class="font-medium text-gray-900 mb-3">Competencies ({{ $appraisal->template->competency_weight ?? 40 }}%)</h3>
                <div class="space-y-3">
                    @foreach($appraisal->competencies as $competency)
                        <div class="flex justify-between items-center bg-gray-50 rounded-lg p-3">
                            <div>
                                <span class="font-medium">{{ $competency->name }}</span>
                                <p class="text-sm text-gray-600">{{ $competency->description }}</p>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500">Self: {{ $competency->self_rating }}/5</div>
                                <div class="text-sm font-medium">Manager: {{ $competency->manager_rating ?? 'N/A' }}/5</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- CEO Comments (Optional) -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">CEO Comments (Optional)</h2>
        </div>
        <div class="p-6">
            <textarea wire:model="ceoComments" 
                      rows="4" 
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                      placeholder="Add any final comments or notes (optional)..."></textarea>
            @error('ceoComments') 
                <span class="text-red-500 text-sm">{{ $message }}</span> 
            @enderror
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-between items-center">
        <a href="{{ route('dashboard') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium">
            ← Back to Dashboard
        </a>
        
        <button wire:click="approveAppraisal" 
                class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
            Approve & Complete Appraisal
        </button>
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