<?php

namespace App\Services;

use App\Models\Appraisal;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use App\Models\ManagerialSkill;

class AppraisalDataService
{
    public static function loadAppraisalData(Appraisal $appraisal): array
    {
        return [
            'kpiData' => self::loadKpiData($appraisal),
            'competencyData' => self::loadCompetencyData($appraisal),
            'trainingData' => self::loadTrainingData($appraisal),
            'managerialData' => self::loadManagerialData($appraisal),
        ];
    }

    private static function loadKpiData(Appraisal $appraisal): array
    {
        $data = $appraisal->kpis->map(function($kpi) {
            return [
                'id' => $kpi->id,
                'objective' => $kpi->objective ?? $kpi->name ?? '',
                'key_results' => $kpi->key_results ?? '',
                'assessment_of_performance' => $kpi->assessment_of_performance ?? '',
                'weightage' => $kpi->weightage ?? $kpi->weight ?? '',
                'rating' => $kpi->rating ?? '',
            ];
        })->toArray();

        return empty($data) ? [['objective' => '', 'key_results' => '', 'assessment_of_performance' => '', 'weightage' => '', 'rating' => '']] : $data;
    }

    private static function loadCompetencyData(Appraisal $appraisal): array
    {
        $data = $appraisal->competencies->map(function($competency) {
            return [
                'id' => $competency->id,
                'competency_name' => $competency->competency_name ?? $competency->name ?? '',
                'description' => $competency->description ?? '',
                'self_assessment' => $competency->assessment_of_performance ?? $competency->self_assessment ?? '',
                'weightage' => $competency->weightage ?? $competency->weight ?? '',
                'rating' => $competency->rating ?? $competency->self_rating ?? '',
            ];
        })->toArray();

        return empty($data) ? [['competency_name' => '', 'description' => '', 'self_assessment' => '', 'weightage' => '', 'rating' => '']] : $data;
    }

    private static function loadTrainingData(Appraisal $appraisal): array
    {
        $data = $appraisal->trainingNeeds->map(function($training) {
            return [
                'id' => $training->id,
                'skill_area' => $training->skill_area ?? $training->weaknesses_identified ?? '',
                'current_level' => $training->current_level ?? '',
                'target_level' => $training->target_level ?? '',
                'priority' => $training->priority ?? 'Medium',
                'deadline' => $training->deadline ? (is_string($training->deadline) ? $training->deadline : $training->deadline->format('Y-m-d')) : '',
            ];
        })->toArray();

        return empty($data) ? [['skill_area' => '', 'current_level' => '', 'target_level' => '', 'priority' => 'Medium', 'deadline' => '']] : $data;
    }

    private static function loadManagerialData(Appraisal $appraisal): array
    {
        $data = $appraisal->managerialSkills->map(function($skill) {
            return [
                'id' => $skill->id,
                'skill' => $skill->skill ?? $skill->competency ?? '',
                'description' => $skill->description ?? '',
                'self_assessment' => $skill->self_assessment ?? $skill->assessment_of_performance ?? '',
                'weightage' => $skill->weightage ?? '',
                'rating' => $skill->self_rating ?? $skill->rating ?? '',
            ];
        })->toArray();

        return empty($data) ? [['skill' => '', 'description' => '', 'self_assessment' => '', 'weightage' => '', 'rating' => '']] : $data;
    }

    public static function saveAllData(Appraisal $appraisal, array $kpiData, array $competencyData, array $trainingData, array $managerialData = [], array $goalsData = [], bool $isManager = false): void
    {
        self::saveKPIData($appraisal, $kpiData);
        self::saveCompetencyData($appraisal, $competencyData);
        self::saveTrainingData($appraisal, $trainingData);
        self::saveGoalsData($appraisal, $goalsData);
        
        if ($isManager) {
            self::saveManagerialData($appraisal, $managerialData);
        }
    }

    private static function saveKPIData(Appraisal $appraisal, array $kpiData): void
    {
        $appraisal->kpis()->delete();
        
        foreach ($kpiData as $row) {
            // Save even if objective is empty (for draft purposes)
            if (!empty($row['objective']) || !empty($row['key_results']) || !empty($row['assessment_of_performance'])) {
                KPI::create([
                    'appraisal_id' => $appraisal->id,
                    'name' => $row['objective'] ?? '',
                    'objective' => $row['objective'] ?? '',
                    'key_results' => $row['key_results'] ?? '',
                    'assessment_of_performance' => $row['assessment_of_performance'] ?? '',
                    'weightage' => is_numeric($row['weightage']) ? (float)$row['weightage'] : null,
                    'rating' => is_numeric($row['rating']) ? (int)$row['rating'] : null,
                ]);
            }
        }
    }

    private static function saveCompetencyData(Appraisal $appraisal, array $competencyData): void
    {
        $appraisal->competencies()->delete();
        
        foreach ($competencyData as $row) {
            // Save even if competency_name is empty (for draft purposes)
            if (!empty($row['competency_name']) || !empty($row['description']) || !empty($row['self_assessment'])) {
                Competency::create([
                    'appraisal_id' => $appraisal->id,
                    'name' => $row['competency_name'] ?? '',
                    'competency_name' => $row['competency_name'] ?? '',
                    'description' => $row['description'] ?? '',
                    'assessment_of_performance' => $row['self_assessment'] ?? '',
                    'self_assessment' => $row['self_assessment'] ?? '',
                    'weightage' => is_numeric($row['weightage']) ? (float)$row['weightage'] : null,
                    'rating' => is_numeric($row['rating']) ? (int)$row['rating'] : null,
                    'self_rating' => is_numeric($row['rating']) ? (int)$row['rating'] : null,
                ]);
            }
        }
    }

    private static function saveTrainingData(Appraisal $appraisal, array $trainingData): void
    {
        $appraisal->trainingNeeds()->delete();
        
        foreach ($trainingData as $row) {
            // Save even if skill_area is empty (for draft purposes)
            if (!empty($row['skill_area']) || !empty($row['current_level']) || !empty($row['target_level'])) {
                TrainingNeed::create([
                    'appraisal_id' => $appraisal->id,
                    'skill_area' => $row['skill_area'] ?? '',
                    'current_level' => $row['current_level'] ?? '',
                    'target_level' => $row['target_level'] ?? '',
                    'priority' => $row['priority'] ?? 'Medium',
                    'deadline' => !empty($row['deadline']) ? $row['deadline'] : null,
                    'weaknesses_identified' => $row['skill_area'] ?? '', // Backward compatibility
                ]);
            }
        }
    }

    private static function saveManagerialData(Appraisal $appraisal, array $managerialData): void
    {
        $appraisal->managerialSkills()->delete();
        
        foreach ($managerialData as $row) {
            // Save even if skill is empty (for draft purposes)
            if (!empty($row['skill']) || !empty($row['description']) || !empty($row['self_assessment'])) {
                ManagerialSkill::create([
                    'appraisal_id' => $appraisal->id,
                    'skill' => $row['skill'] ?? '',
                    'description' => $row['description'] ?? '',
                    'self_assessment' => $row['self_assessment'] ?? '',
                    'weightage' => is_numeric($row['weightage']) ? (float)$row['weightage'] : null,
                    'self_rating' => is_numeric($row['rating']) ? (int)$row['rating'] : null,
                ]);
            }
        }
    }

    private static function saveGoalsData(Appraisal $appraisal, array $goalsData): void
    {
        // Update goal items with achievement data
        foreach ($goalsData as $goalData) {
            if (isset($goalData['id']) && $goalData['id']) {
                $goalItem = \App\Models\GoalItem::find($goalData['id']);
                if ($goalItem) {
                    $goalItem->update([
                        'achievement_status' => $goalData['achievement_status'] ?? 'pending',
                        'achievement_percentage' => is_numeric($goalData['achievement_percentage']) ? (int)$goalData['achievement_percentage'] : 0,
                        'achievement_comments' => $goalData['achievement_comments'] ?? '',
                        'self_rating' => is_numeric($goalData['self_rating']) ? (int)$goalData['self_rating'] : 0,
                        'achievement_evidence' => $goalData['achievement_evidence'] ?? '',
                    ]);
                }
            }
        }
    }

    public static function calculateScores(Appraisal $appraisal, array $kpiData, array $competencyData, array $managerialData = [], bool $isManager = false): void
    {
        // Calculate KPI score
        $kpiTotal = 0;
        $kpiWeight = 0;
        foreach ($kpiData as $row) {
            if (!empty($row['objective']) && is_numeric($row['weightage']) && is_numeric($row['rating'])) {
                $kpiTotal += ($row['rating'] * $row['weightage']);
                $kpiWeight += $row['weightage'];
            }
        }
        if ($kpiWeight > 0) {
            $appraisal->update(['kpi_score' => $kpiTotal / $kpiWeight]);
        }

        // Calculate Competency score
        $compTotal = 0;
        $compWeight = 0;
        foreach ($competencyData as $row) {
            if (!empty($row['competency_name']) && is_numeric($row['weightage']) && is_numeric($row['rating'])) {
                $compTotal += ($row['rating'] * $row['weightage']);
                $compWeight += $row['weightage'];
            }
        }
        if ($compWeight > 0) {
            $appraisal->update(['competency_score' => $compTotal / $compWeight]);
        }

        // Calculate Managerial score (if manager)
        if ($isManager) {
            $manTotal = 0;
            $manWeight = 0;
            foreach ($managerialData as $row) {
                if (!empty($row['skill']) && is_numeric($row['weightage']) && is_numeric($row['rating'])) {
                    $manTotal += ($row['rating'] * $row['weightage']);
                    $manWeight += $row['weightage'];
                }
            }
            if ($manWeight > 0) {
                $appraisal->update(['managerial_score' => $manTotal / $manWeight]);
            }
        }

        // Calculate total score
        $appraisal->refresh();
        $kpiScore = $appraisal->kpi_score;
        $competencyScore = $appraisal->competency_score;
        $managerialScore = $appraisal->managerial_score;
        
        if ($isManager && $kpiScore && $competencyScore && $managerialScore) {
            $totalScore = ($kpiScore * 0.45) + ($competencyScore * 0.30) + ($managerialScore * 0.25);
            $appraisal->update(['total_score' => $totalScore]);
        } elseif (!$isManager && $kpiScore && $competencyScore) {
            $totalScore = ($kpiScore * 0.6) + ($competencyScore * 0.4);
            $appraisal->update(['total_score' => $totalScore]);
        }
    }
}