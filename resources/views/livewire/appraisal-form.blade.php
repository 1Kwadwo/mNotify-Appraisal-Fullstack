<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-orange-600">Performance Appraisal</h1>
                <p class="text-gray-600">{{ $appraisal->template->name }} - {{ $appraisal->template->period }}</p>
                <p class="text-sm text-gray-500">Employee: {{ $appraisal->user->name }} ({{ $appraisal->user->department }})</p>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                    @if($appraisal->status === 'draft') bg-gray-100 text-gray-800
                    @elseif($appraisal->status === 'submitted') bg-blue-100 text-blue-800
                    @else bg-yellow-100 text-yellow-800 @endif">
                    {{ ucfirst(str_replace('_', ' ', $appraisal->status)) }}
                </span>

            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {!! session('message') !!}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {!! session('error') !!}
        </div>
    @endif

    <!-- Section Navigation -->
    <div class="mb-6">
        <nav class="flex space-x-8 border-b border-gray-200">
            <button wire:click="switchSection('part-a')" 
                    class="py-3 px-1 border-b-2 font-medium text-sm
                    @if($currentSection === 'part-a') border-orange-500 text-orange-600 @else border-transparent text-gray-500 hover:text-gray-700 @endif">
                Part A: Key Performance Indicators ({{ $isManager ? '45%' : '60%' }})
            </button>
            <button wire:click="switchSection('part-b')" 
                    class="py-3 px-1 border-b-2 font-medium text-sm
                    @if($currentSection === 'part-b') border-orange-500 text-orange-600 @else border-transparent text-gray-500 hover:text-gray-700 @endif">
                Part B: Competencies ({{ $isManager ? '30%' : '40%' }})
            </button>
            <button wire:click="switchSection('part-c')" 
                    class="py-3 px-1 border-b-2 font-medium text-sm
                    @if($currentSection === 'part-c') border-orange-500 text-orange-600 @else border-transparent text-gray-500 hover:text-gray-700 @endif">
                Part C: Training & Development Needs
            </button>
            @if($isManager)
                <button wire:click="switchSection('part-d')" 
                        class="py-3 px-1 border-b-2 font-medium text-sm
                        @if($currentSection === 'part-d') border-orange-500 text-orange-600 @else border-transparent text-gray-500 hover:text-gray-700 @endif">
                    Part D: Managerial Skills (25%)
                </button>
            @endif
        </nav>
    </div>

    <!-- Part A: Key Performance Indicators -->
    @if($currentSection === 'part-a')
        <div class="space-y-4">
            <!-- Weightage Summary -->
            <div class="bg-white rounded-lg shadow p-4 border-l-4 
                @if(abs($this->kpiWeightageTotal - 100) <= 0.01) border-green-500 bg-green-50
                @else border-orange-500 bg-orange-50 @endif">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-medium 
                            @if(abs($this->kpiWeightageTotal - 100) <= 0.01) text-green-800
                            @else text-orange-800 @endif">
                            Weightage Total: {{ number_format($this->kpiWeightageTotal, 1) }}%
                        </h4>
                        <p class="text-sm 
                            @if(abs($this->kpiWeightageTotal - 100) <= 0.01) text-green-600
                            @else text-orange-600 @endif">
                            @if(abs($this->kpiWeightageTotal - 100) <= 0.01)
                                ✓ Perfect! Weightages total 100%
                            @else
                                ⚠ Weightages must total 100% (Currently: {{ number_format($this->kpiWeightageTotal - 100, 1) }}% {{ $this->kpiWeightageTotal > 100 ? 'over' : 'under' }})
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="w-16 h-16 rounded-full border-4 flex items-center justify-center font-bold text-lg
                            @if(abs($this->kpiWeightageTotal - 100) <= 0.01) border-green-500 text-green-600
                            @else border-orange-500 text-orange-600 @endif">
                            {{ number_format($this->kpiWeightageTotal, 0) }}%
                        </div>
                    </div>
                </div>
            </div>

            <!-- Simple KPI Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">PART A: KEY PERFORMANCE INDICATORS</h3>
                
                @foreach($kpiData as $index => $row)
                    <div class="grid grid-cols-5 gap-4 mb-4 p-4 border rounded">
                        <div>
                            <label class="block text-sm font-medium mb-1">Objective</label>
                            <textarea wire:model="kpiData.{{ $index }}.objective" class="w-full border rounded px-3 py-2" rows="2"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Key Results</label>
                            <textarea wire:model="kpiData.{{ $index }}.key_results" class="w-full border rounded px-3 py-2" rows="2"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Assessment</label>
                            <textarea wire:model="kpiData.{{ $index }}.assessment_of_performance" class="w-full border rounded px-3 py-2" rows="2"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Weightage (%)</label>
                            <input type="number" wire:model="kpiData.{{ $index }}.weightage" class="w-full border rounded px-3 py-2" min="0" max="100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Rating (1-5)</label>
                            <input type="number" wire:model="kpiData.{{ $index }}.rating" class="w-full border rounded px-3 py-2" min="1" max="5">
                        </div>
                    </div>
                @endforeach
                
                <div class="flex justify-between mt-4">
                    <button wire:click="addKpiRow" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Add KPI Row
                    </button>
                    @if(count($kpiData) > 1)
                        <button wire:click="removeKpiRow({{ count($kpiData) - 1 }})" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                            Remove Last Row
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Part B: Competencies -->
    @if($currentSection === 'part-b')
        <div class="space-y-4">
            <!-- Weightage Summary -->
            <div class="bg-white rounded-lg shadow p-4 border-l-4 
                @if(abs($this->competencyWeightageTotal - 100) <= 0.01) border-green-500 bg-green-50
                @else border-orange-500 bg-orange-50 @endif">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-medium 
                            @if(abs($this->competencyWeightageTotal - 100) <= 0.01) text-green-800
                            @else text-orange-800 @endif">
                            Weightage Total: {{ number_format($this->competencyWeightageTotal, 1) }}%
                        </h4>
                        <p class="text-sm 
                            @if(abs($this->competencyWeightageTotal - 100) <= 0.01) text-green-600
                            @else text-orange-600 @endif">
                            @if(abs($this->competencyWeightageTotal - 100) <= 0.01)
                                ✓ Perfect! Weightages total 100%
                            @else
                                ⚠ Weightages must total 100% (Currently: {{ number_format($this->competencyWeightageTotal - 100, 1) }}% {{ $this->competencyWeightageTotal > 100 ? 'over' : 'under' }})
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="w-16 h-16 rounded-full border-4 flex items-center justify-center font-bold text-lg
                            @if(abs($this->competencyWeightageTotal - 100) <= 0.01) border-green-500 text-green-600
                            @else border-orange-500 text-orange-600 @endif">
                            {{ number_format($this->competencyWeightageTotal, 0) }}%
                        </div>
                    </div>
                </div>
            </div>

            <!-- Simple Competency Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">PART B: COMPETENCIES</h3>
                
                @foreach($competencyData as $index => $row)
                    <div class="grid grid-cols-5 gap-4 mb-4 p-4 border rounded">
                        <div>
                            <label class="block text-sm font-medium mb-1">Competency</label>
                            <input type="text" wire:model="competencyData.{{ $index }}.competency_name" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Description</label>
                            <textarea wire:model="competencyData.{{ $index }}.description" class="w-full border rounded px-3 py-2" rows="2"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Self Assessment</label>
                            <textarea wire:model="competencyData.{{ $index }}.self_assessment" class="w-full border rounded px-3 py-2" rows="2"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Weightage (%)</label>
                            <input type="number" wire:model="competencyData.{{ $index }}.weightage" class="w-full border rounded px-3 py-2" min="0" max="100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Rating (1-5)</label>
                            <input type="number" wire:model="competencyData.{{ $index }}.rating" class="w-full border rounded px-3 py-2" min="1" max="5">
                        </div>
                    </div>
                @endforeach
                
                <div class="flex justify-between mt-4">
                    <button wire:click="addCompetencyRow" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Add Competency Row
                    </button>
                    @if(count($competencyData) > 1)
                        <button wire:click="removeCompetencyRow({{ count($competencyData) - 1 }})" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                            Remove Last Row
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Part C: Training & Development Needs -->
    @if($currentSection === 'part-c')
        <!-- Simple Training Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">PART C: TRAINING & DEVELOPMENT NEEDS</h3>
            
            @foreach($trainingData as $index => $row)
                <div class="grid grid-cols-5 gap-4 mb-4 p-4 border rounded">
                    <div>
                        <label class="block text-sm font-medium mb-1">Skill Area</label>
                        <input type="text" wire:model="trainingData.{{ $index }}.skill_area" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Current Level</label>
                        <input type="text" wire:model="trainingData.{{ $index }}.current_level" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Target Level</label>
                        <input type="text" wire:model="trainingData.{{ $index }}.target_level" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Priority</label>
                        <select wire:model="trainingData.{{ $index }}.priority" class="w-full border rounded px-3 py-2">
                            <option value="Low">Low</option>
                            <option value="Medium">Medium</option>
                            <option value="High">High</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Deadline</label>
                        <input type="date" wire:model="trainingData.{{ $index }}.deadline" class="w-full border rounded px-3 py-2">
                    </div>
                </div>
            @endforeach
            
            <div class="flex justify-between mt-4">
                <button wire:click="addTrainingRow" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Add Training Row
                </button>
                @if(count($trainingData) > 1)
                    <button wire:click="removeTrainingRow({{ count($trainingData) - 1 }})" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Remove Last Row
                    </button>
                @endif
            </div>
        </div>
    @endif

    <!-- Part D: Managerial Skills (Only for Managers) -->
    @if($currentSection === 'part-d' && $isManager)
        <div class="space-y-4">
            <!-- Weightage Summary -->
            <div class="bg-white rounded-lg shadow p-4 border-l-4 
                @if(abs($this->managerialWeightageTotal - 100) <= 0.01) border-green-500 bg-green-50
                @else border-orange-500 bg-orange-50 @endif">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-medium 
                            @if(abs($this->managerialWeightageTotal - 100) <= 0.01) text-green-800
                            @else text-orange-800 @endif">
                            Weightage Total: {{ number_format($this->managerialWeightageTotal, 1) }}%
                        </h4>
                        <p class="text-sm 
                            @if(abs($this->managerialWeightageTotal - 100) <= 0.01) text-green-600
                            @else text-orange-600 @endif">
                            @if(abs($this->managerialWeightageTotal - 100) <= 0.01)
                                ✓ Perfect! Weightages total 100%
                            @else
                                ⚠ Weightages must total 100% (Currently: {{ number_format($this->managerialWeightageTotal - 100, 1) }}% {{ $this->managerialWeightageTotal > 100 ? 'over' : 'under' }})
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="w-16 h-16 rounded-full border-4 flex items-center justify-center font-bold text-lg
                            @if(abs($this->managerialWeightageTotal - 100) <= 0.01) border-green-500 text-green-600
                            @else border-orange-500 text-orange-600 @endif">
                            {{ number_format($this->managerialWeightageTotal, 0) }}%
                        </div>
                    </div>
                </div>
            </div>

            <!-- Simple Managerial Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">PART D: MANAGERIAL SKILLS</h3>
                
                @foreach($managerialData as $index => $row)
                    <div class="grid grid-cols-5 gap-4 mb-4 p-4 border rounded">
                        <div>
                            <label class="block text-sm font-medium mb-1">Managerial Skill</label>
                            <input type="text" wire:model="managerialData.{{ $index }}.skill" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Description</label>
                            <textarea wire:model="managerialData.{{ $index }}.description" class="w-full border rounded px-3 py-2" rows="2"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Self Assessment</label>
                            <textarea wire:model="managerialData.{{ $index }}.self_assessment" class="w-full border rounded px-3 py-2" rows="2"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Weightage (%)</label>
                            <input type="number" wire:model="managerialData.{{ $index }}.weightage" class="w-full border rounded px-3 py-2" min="0" max="100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Rating (1-5)</label>
                            <input type="number" wire:model="managerialData.{{ $index }}.rating" class="w-full border rounded px-3 py-2" min="1" max="5">
                        </div>
                    </div>
                @endforeach
                
                <div class="flex justify-between mt-4">
                    <button wire:click="addManagerialRow" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Add Managerial Row
                    </button>
                    @if(count($managerialData) > 1)
                        <button wire:click="removeManagerialRow({{ count($managerialData) - 1 }})" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                            Remove Last Row
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    @if($appraisal->status === 'draft' || ($appraisal->status === 'submitted' && auth()->user()->id === $appraisal->user_id))
        <div class="mt-8 space-y-4">
            <!-- Validation Summary -->
            @php
                $kpiValid = abs($this->kpiWeightageTotal - 100) <= 0.01;
                $competencyValid = abs($this->competencyWeightageTotal - 100) <= 0.01;
                $managerialValid = !$isManager || abs($this->managerialWeightageTotal - 100) <= 0.01;
                $allValid = $kpiValid && $competencyValid && $managerialValid;
                
                $hasKpis = count(array_filter($kpiData, fn($row) => !empty($row['objective']))) > 0;
                $hasCompetencies = count(array_filter($competencyData, fn($row) => !empty($row['competency_name']))) > 0;
                $hasTraining = count(array_filter($trainingData, fn($row) => !empty($row['skill_area']))) > 0;
                $hasManagerial = !$isManager || count(array_filter($managerialData, fn($row) => !empty($row['skill']))) > 0;
                
                $readyToSubmit = $allValid && $hasKpis && $hasCompetencies && $hasTraining && $hasManagerial;
            @endphp

            @if(!$readyToSubmit)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <h4 class="text-yellow-800 font-medium mb-2">Complete these items before submitting:</h4>
                            <ul class="text-sm text-yellow-700 space-y-1">
                                @if(!$hasKpis)
                                    <li>• Add at least one KPI in Part A</li>
                                @endif
                                @if(!$kpiValid && $hasKpis)
                                    <li>• Fix KPI weightages to total 100% (currently {{ number_format($this->kpiWeightageTotal, 1) }}%)</li>
                                @endif
                                @if(!$hasCompetencies)
                                    <li>• Add at least one Competency in Part B</li>
                                @endif
                                @if(!$competencyValid && $hasCompetencies)
                                    <li>• Fix Competency weightages to total 100% (currently {{ number_format($this->competencyWeightageTotal, 1) }}%)</li>
                                @endif
                                @if(!$hasTraining)
                                    <li>• Add at least one Training Need in Part C</li>
                                @endif
                                @if($isManager && !$hasManagerial)
                                    <li>• Add at least one Managerial Skill in Part D</li>
                                @endif
                                @if($isManager && !$managerialValid && $hasManagerial)
                                    <li>• Fix Managerial Skills weightages to total 100% (currently {{ number_format($this->managerialWeightageTotal, 1) }}%)</li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="text-green-800 font-medium">Ready to Submit!</p>
                            <p class="text-green-700 text-sm">All sections are complete and weightages are properly balanced.</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex justify-between items-center bg-white rounded-lg shadow p-6">
                <div class="text-sm text-gray-600">
                    <p>Use "Save Draft" to save your progress, then "Submit for Review" when complete.</p>
                    @if($readyToSubmit)
                        <p class="text-xs mt-1 text-green-600">✓ All validation checks passed</p>
                    @else
                        <p class="text-xs mt-1 text-yellow-600">⚠ Please complete validation items above</p>
                    @endif
                </div>
                
                <div class="flex space-x-4">
                    <button wire:click="saveDraft" 
                            class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                        Save Draft
                    </button>
                    
                    <button wire:click="submitAppraisal" 
                            class="px-6 py-3 rounded-lg font-medium transition-colors
                            @if($readyToSubmit) 
                                bg-orange-600 hover:bg-orange-700 text-white
                            @else 
                                bg-gray-300 text-gray-500 cursor-not-allowed
                            @endif"
                            @if(!$readyToSubmit) disabled @endif>
                        Submit for Review
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Read-only message for submitted appraisals -->
    @if($appraisal->status !== 'draft' && auth()->user()->id === $appraisal->user_id)
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-blue-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <p class="text-blue-800 font-medium">Appraisal Submitted</p>
                    <p class="text-blue-700 text-sm">Your appraisal has been submitted and is currently under review. You can view the details but cannot make changes.</p>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add visual feedback for weightage inputs
    document.addEventListener('input', function(e) {
        if (e.target.name && e.target.name.includes('weightage')) {
            const value = parseFloat(e.target.value) || 0;
            
            // Add visual feedback classes
            e.target.classList.remove('border-green-500', 'border-red-500', 'border-yellow-500');
            
            if (value > 0 && value <= 100) {
                e.target.classList.add('border-green-500');
            } else if (value > 100) {
                e.target.classList.add('border-red-500');
            } else {
                e.target.classList.add('border-yellow-500');
            }
        }
    });
});
</script>