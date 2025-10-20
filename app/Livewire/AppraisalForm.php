<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appraisal;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use App\Models\ManagerialSkill;
use Illuminate\Support\Facades\Auth;

class AppraisalForm extends Component
{
    public $appraisal;
    public $currentSection = 'part-a';
    public $isManager = false;

    
    // Simple data structures - no complex nesting
    public $kpiData = [];
    public $competencyData = [];
    public $trainingData = [];
    public $managerialData = [];

    protected $listeners = [
        'sectionUpdated' => 'handleSectionUpdate',
        'addRowToSection' => 'handleAddRow',
        'removeRowFromSection' => 'handleRemoveRow'
    ];

    public function mount($appraisalId)
    {
        $this->appraisal = Appraisal::with(['kpis', 'competencies', 'trainingNeeds', 'managerialSkills', 'user'])->findOrFail($appraisalId);
        
        // Check if user can edit this appraisal
        if ($this->appraisal->user_id !== Auth::id() && !Auth::user()->isManager() && !Auth::user()->isHR() && !Auth::user()->isCEO()) {
            abort(403, 'Unauthorized access to this appraisal.');
        }
        
        // Check if the appraisal owner is a manager
        $this->isManager = $this->appraisal->user->isManager() || $this->appraisal->user->isCEO();
        
        $this->loadData();
    }

    public function loadData()
    {
        // Load KPI data
        $this->kpiData = $this->appraisal->kpis->map(function($kpi) {
            return [
                'id' => $kpi->id,
                'objective' => $kpi->objective ?? '',
                'key_results' => $kpi->key_results ?? '',
                'assessment_of_performance' => $kpi->assessment_of_performance ?? '',
                'weightage' => $kpi->weightage ?? '',
                'rating' => $kpi->rating ?? '',
            ];
        })->toArray();

        if (empty($this->kpiData)) {
            $this->kpiData = [['objective' => '', 'key_results' => '', 'assessment_of_performance' => '', 'weightage' => '', 'rating' => '']];
        }

        // Load Competency data
        $this->competencyData = $this->appraisal->competencies->map(function($competency) {
            return [
                'id' => $competency->id,
                'competency_name' => $competency->competency_name ?? $competency->name ?? '',
                'description' => $competency->description ?? '',
                'self_assessment' => $competency->assessment_of_performance ?? '',
                'weightage' => $competency->weightage ?? '',
                'rating' => $competency->rating ?? '',
            ];
        })->toArray();

        if (empty($this->competencyData)) {
            $this->competencyData = [['competency_name' => '', 'description' => '', 'self_assessment' => '', 'weightage' => '', 'rating' => '']];
        }

        // Load Training data
        $this->trainingData = $this->appraisal->trainingNeeds->map(function($training) {
            return [
                'id' => $training->id,
                'skill_area' => $training->skill_area ?? $training->weaknesses_identified ?? '',
                'current_level' => $training->current_level ?? '',
                'target_level' => $training->target_level ?? '',
                'priority' => $training->priority ?? 'Medium',
                'deadline' => $training->deadline ? $training->deadline->format('Y-m-d') : '',
            ];
        })->toArray();

        if (empty($this->trainingData)) {
            $this->trainingData = [['skill_area' => '', 'current_level' => '', 'target_level' => '', 'priority' => 'Medium', 'deadline' => '']];
        }

        // Load Managerial Skills data (if manager)
        if ($this->isManager) {
            $this->managerialData = $this->appraisal->managerialSkills->map(function($skill) {
                return [
                    'id' => $skill->id,
                    'skill' => $skill->skill ?? $skill->competency ?? '',
                    'description' => $skill->description ?? '',
                    'self_assessment' => $skill->self_assessment ?? $skill->assessment_of_performance ?? '',
                    'weightage' => $skill->weightage ?? '',
                    'rating' => $skill->self_rating ?? $skill->rating ?? '',
                ];
            })->toArray();

            if (empty($this->managerialData)) {
                $this->managerialData = [['skill' => '', 'description' => '', 'self_assessment' => '', 'weightage' => '', 'rating' => '']];
            }
        }
    }

    public function addKpiRow()
    {
        $this->kpiData[] = ['objective' => '', 'key_results' => '', 'assessment_of_performance' => '', 'weightage' => '', 'rating' => ''];
    }

    public function removeKpiRow($index)
    {
        if (count($this->kpiData) > 1) {
            unset($this->kpiData[$index]);
            $this->kpiData = array_values($this->kpiData);
        }
    }

    public function addCompetencyRow()
    {
        $this->competencyData[] = ['competency_name' => '', 'description' => '', 'self_assessment' => '', 'weightage' => '', 'rating' => ''];
    }

    public function removeCompetencyRow($index)
    {
        if (count($this->competencyData) > 1) {
            unset($this->competencyData[$index]);
            $this->competencyData = array_values($this->competencyData);
        }
    }

    public function addTrainingRow()
    {
        $this->trainingData[] = ['skill_area' => '', 'current_level' => '', 'target_level' => '', 'priority' => 'Medium', 'deadline' => ''];
    }

    public function removeTrainingRow($index)
    {
        if (count($this->trainingData) > 1) {
            unset($this->trainingData[$index]);
            $this->trainingData = array_values($this->trainingData);
        }
    }

    public function addManagerialRow()
    {
        if ($this->isManager) {
            $this->managerialData[] = ['skill' => '', 'description' => '', 'self_assessment' => '', 'weightage' => '', 'rating' => ''];
        }
    }

    public function removeManagerialRow($index)
    {
        if ($this->isManager && count($this->managerialData) > 1) {
            unset($this->managerialData[$index]);
            $this->managerialData = array_values($this->managerialData);
        }
    }

    public function switchSection($section)
    {
        $this->currentSection = $section;
    }

    public function handleSectionUpdate($sectionType, $rows)
    {
        switch ($sectionType) {
            case 'kpi':
                $this->kpiData = $rows;
                break;
            case 'competency':
                $this->competencyData = $rows;
                break;
            case 'training':
                $this->trainingData = $rows;
                break;
            case 'managerial':
                $this->managerialData = $rows;
                break;
        }
    }

    public function handleAddRow($sectionType)
    {
        switch ($sectionType) {
            case 'kpi':
                $this->addKpiRow();
                break;
            case 'competency':
                $this->addCompetencyRow();
                break;
            case 'training':
                $this->addTrainingRow();
                break;
            case 'managerial':
                $this->addManagerialRow();
                break;
        }
    }

    public function handleRemoveRow($sectionType, $index)
    {
        switch ($sectionType) {
            case 'kpi':
                $this->removeKpiRow($index);
                break;
            case 'competency':
                $this->removeCompetencyRow($index);
                break;
            case 'training':
                $this->removeTrainingRow($index);
                break;
            case 'managerial':
                $this->removeManagerialRow($index);
                break;
        }
    }



    public function saveDraft()
    {
        $this->saveAllData();
        $this->appraisal->update(['status' => 'draft']);
        session()->flash('message', 'Draft saved successfully!');
    }

    public function submitAppraisal()
    {
        // Validate first
        $errors = $this->validateForm();
        if (!empty($errors)) {
            session()->flash('error', 'Please fix the following issues:<br>• ' . implode('<br>• ', $errors));
            return;
        }

        $this->saveAllData();
        $this->calculateScores();
        
        $this->appraisal->update([
            'status' => 'submitted',
            'submitted_at' => now()
        ]);
        
        session()->flash('message', 'Appraisal submitted successfully!');
        return redirect()->route('dashboard');
    }

    private function saveAllData()
    {
        $this->saveKPIData();
        $this->saveCompetencyData();
        $this->saveTrainingData();
        if ($this->isManager) {
            $this->saveManagerialData();
        }
    }

    private function saveKPIData()
    {
        $this->appraisal->kpis()->delete();
        
        foreach ($this->kpiData as $row) {
            if (!empty($row['objective'])) {
                KPI::create([
                    'appraisal_id' => $this->appraisal->id,
                    'name' => $row['objective'], // Use objective as name
                    'objective' => $row['objective'],
                    'key_results' => $row['key_results'] ?? '',
                    'assessment_of_performance' => $row['assessment_of_performance'] ?? '',
                    'weightage' => is_numeric($row['weightage']) ? $row['weightage'] : 0,
                    'rating' => is_numeric($row['rating']) ? $row['rating'] : null,
                ]);
            }
        }
    }

    private function saveCompetencyData()
    {
        $this->appraisal->competencies()->delete();
        
        foreach ($this->competencyData as $row) {
            if (!empty($row['competency_name'])) {
                Competency::create([
                    'appraisal_id' => $this->appraisal->id,
                    'name' => $row['competency_name'], // Use competency_name as name
                    'competency_name' => $row['competency_name'],
                    'description' => $row['description'] ?? '',
                    'assessment_of_performance' => $row['self_assessment'] ?? '',
                    'weightage' => is_numeric($row['weightage']) ? $row['weightage'] : 0,
                    'rating' => is_numeric($row['rating']) ? $row['rating'] : null,
                ]);
            }
        }
    }

    private function saveTrainingData()
    {
        $this->appraisal->trainingNeeds()->delete();
        
        foreach ($this->trainingData as $row) {
            if (!empty($row['skill_area'])) {
                TrainingNeed::create([
                    'appraisal_id' => $this->appraisal->id,
                    'skill_area' => $row['skill_area'],
                    'current_level' => $row['current_level'] ?? '',
                    'target_level' => $row['target_level'] ?? '',
                    'priority' => $row['priority'] ?? 'Medium',
                    'deadline' => $row['deadline'] ?? null,
                    // Provide backward compatibility with legacy field
                    'weaknesses_identified' => $row['skill_area'], // Use skill_area as weaknesses_identified for compatibility
                ]);
            }
        }
    }

    private function saveManagerialData()
    {
        if (!$this->isManager) return;
        
        $this->appraisal->managerialSkills()->delete();
        
        foreach ($this->managerialData as $row) {
            if (!empty($row['skill'])) {
                ManagerialSkill::create([
                    'appraisal_id' => $this->appraisal->id,
                    'skill' => $row['skill'],
                    'description' => $row['description'] ?? '',
                    'self_assessment' => $row['self_assessment'] ?? '',
                    'weightage' => is_numeric($row['weightage']) ? $row['weightage'] : 0,
                    'self_rating' => is_numeric($row['rating']) ? $row['rating'] : null,
                ]);
            }
        }
    }

    private function validateForm()
    {
        $errors = [];
        
        // Check if sections have data
        $hasKpis = count(array_filter($this->kpiData, fn($row) => !empty($row['objective']))) > 0;
        $hasCompetencies = count(array_filter($this->competencyData, fn($row) => !empty($row['competency_name']))) > 0;
        $hasTraining = count(array_filter($this->trainingData, fn($row) => !empty($row['skill_area']))) > 0;
        $hasManagerial = !$this->isManager || count(array_filter($this->managerialData, fn($row) => !empty($row['skill']))) > 0;
        
        if (!$hasKpis) $errors[] = 'Add at least one KPI';
        if (!$hasCompetencies) $errors[] = 'Add at least one Competency';
        if (!$hasTraining) $errors[] = 'Add at least one Training Need';
        if (!$hasManagerial) $errors[] = 'Add at least one Managerial Skill';
        
        // Check weightages
        $kpiTotal = array_sum(array_column(array_filter($this->kpiData, fn($row) => !empty($row['objective'])), 'weightage'));
        $competencyTotal = array_sum(array_column(array_filter($this->competencyData, fn($row) => !empty($row['competency_name'])), 'weightage'));
        
        if ($hasKpis && abs($kpiTotal - 100) > 0.01) {
            $errors[] = "KPI weightages must total 100% (currently {$kpiTotal}%)";
        }
        if ($hasCompetencies && abs($competencyTotal - 100) > 0.01) {
            $errors[] = "Competency weightages must total 100% (currently {$competencyTotal}%)";
        }
        
        if ($this->isManager) {
            $managerialTotal = array_sum(array_column(array_filter($this->managerialData, fn($row) => !empty($row['skill'])), 'weightage'));
            if ($hasManagerial && abs($managerialTotal - 100) > 0.01) {
                $errors[] = "Managerial Skills weightages must total 100% (currently {$managerialTotal}%)";
            }
        }
        
        return $errors;
    }

    private function calculateScores()
    {
        // Calculate KPI score
        $kpiTotal = 0;
        $kpiWeight = 0;
        foreach ($this->kpiData as $row) {
            if (!empty($row['objective']) && is_numeric($row['weightage']) && is_numeric($row['rating'])) {
                $kpiTotal += ($row['rating'] * $row['weightage']);
                $kpiWeight += $row['weightage'];
            }
        }
        if ($kpiWeight > 0) {
            $this->appraisal->update(['kpi_score' => $kpiTotal / $kpiWeight]);
        }

        // Calculate Competency score
        $compTotal = 0;
        $compWeight = 0;
        foreach ($this->competencyData as $row) {
            if (!empty($row['competency_name']) && is_numeric($row['weightage']) && is_numeric($row['rating'])) {
                $compTotal += ($row['rating'] * $row['weightage']);
                $compWeight += $row['weightage'];
            }
        }
        if ($compWeight > 0) {
            $this->appraisal->update(['competency_score' => $compTotal / $compWeight]);
        }

        // Calculate Managerial score (if manager)
        if ($this->isManager) {
            $manTotal = 0;
            $manWeight = 0;
            foreach ($this->managerialData as $row) {
                if (!empty($row['skill']) && is_numeric($row['weightage']) && is_numeric($row['rating'])) {
                    $manTotal += ($row['rating'] * $row['weightage']);
                    $manWeight += $row['weightage'];
                }
            }
            if ($manWeight > 0) {
                $this->appraisal->update(['managerial_score' => $manTotal / $manWeight]);
            }
        }

        // Calculate total score
        $kpiScore = $this->appraisal->fresh()->kpi_score;
        $competencyScore = $this->appraisal->fresh()->competency_score;
        $managerialScore = $this->appraisal->fresh()->managerial_score;
        
        if ($this->isManager && $kpiScore && $competencyScore && $managerialScore) {
            $totalScore = ($kpiScore * 0.45) + ($competencyScore * 0.30) + ($managerialScore * 0.25);
            $this->appraisal->update(['total_score' => $totalScore]);
        } elseif (!$this->isManager && $kpiScore && $competencyScore) {
            $totalScore = ($kpiScore * 0.6) + ($competencyScore * 0.4);
            $this->appraisal->update(['total_score' => $totalScore]);
        }
    }

    public function getKpiWeightageTotalProperty()
    {
        return array_sum(array_column(array_filter($this->kpiData, fn($row) => !empty($row['objective'])), 'weightage'));
    }

    public function getCompetencyWeightageTotalProperty()
    {
        return array_sum(array_column(array_filter($this->competencyData, fn($row) => !empty($row['competency_name'])), 'weightage'));
    }

    public function getManagerialWeightageTotalProperty()
    {
        return array_sum(array_column(array_filter($this->managerialData, fn($row) => !empty($row['skill'])), 'weightage'));
    }

    public function getKpiColumnsProperty()
    {
        return [
            ['key' => 'objective', 'label' => 'Objective', 'type' => 'textarea'],
            ['key' => 'key_results', 'label' => 'Key Results', 'type' => 'textarea'],
            ['key' => 'assessment_of_performance', 'label' => 'Assessment of Performance', 'type' => 'textarea'],
            ['key' => 'weightage', 'label' => 'Weightage (%)', 'type' => 'number'],
            ['key' => 'rating', 'label' => 'Self Rating (1-5)', 'type' => 'number'],
        ];
    }

    public function getCompetencyColumnsProperty()
    {
        return [
            ['key' => 'competency_name', 'label' => 'Competency', 'type' => 'text'],
            ['key' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['key' => 'self_assessment', 'label' => 'Self Assessment', 'type' => 'textarea'],
            ['key' => 'weightage', 'label' => 'Weightage (%)', 'type' => 'number'],
            ['key' => 'rating', 'label' => 'Self Rating (1-5)', 'type' => 'number'],
        ];
    }

    public function getTrainingColumnsProperty()
    {
        return [
            ['key' => 'skill_area', 'label' => 'Skill Area', 'type' => 'text'],
            ['key' => 'current_level', 'label' => 'Current Level', 'type' => 'text'],
            ['key' => 'target_level', 'label' => 'Target Level', 'type' => 'text'],
            ['key' => 'priority', 'label' => 'Priority', 'type' => 'select', 'options' => ['Low', 'Medium', 'High']],
            ['key' => 'deadline', 'label' => 'Deadline', 'type' => 'date'],
        ];
    }

    public function getManagerialColumnsProperty()
    {
        return [
            ['key' => 'skill', 'label' => 'Managerial Skill', 'type' => 'text'],
            ['key' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['key' => 'self_assessment', 'label' => 'Self Assessment', 'type' => 'textarea'],
            ['key' => 'weightage', 'label' => 'Weightage (%)', 'type' => 'number'],
            ['key' => 'rating', 'label' => 'Self Rating (1-5)', 'type' => 'number'],
        ];
    }

    public function render()
    {
        return view('livewire.appraisal-form');
    }
}