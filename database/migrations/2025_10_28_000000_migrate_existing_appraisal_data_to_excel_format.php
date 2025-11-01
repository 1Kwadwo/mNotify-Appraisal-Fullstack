<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Appraisal;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use App\Models\ManagerialSkill;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration converts existing appraisal data from the legacy format
     * to the new Excel-based structured format with proper weightage distribution.
     */
    public function up(): void
    {
        // Wrap everything in a transaction for data integrity
        DB::transaction(function () {
            $this->migrateKPIData();
            $this->migrateCompetencyData();
            $this->migrateTrainingNeedData();
            $this->migrateManagerialSkillData();
            $this->validateDataIntegrity();
        });
    }

    /**
     * Migrate KPI data from legacy format to Excel format
     */
    private function migrateKPIData(): void
    {
        echo "Migrating KPI data to Excel format...\n";
        
        // Get all KPIs that need migration (have legacy data but missing Excel format data)
        $kpisToMigrate = KPI::whereNotNull('name')
            ->where(function ($query) {
                $query->whereNull('objective')
                      ->orWhereNull('key_results')
                      ->orWhereNull('assessment_of_performance')
                      ->orWhereNull('weightage');
            })
            ->get();

        foreach ($kpisToMigrate as $kpi) {
            // Calculate default weightage based on existing KPIs in the same appraisal
            $appraisalKPIs = KPI::where('appraisal_id', $kpi->appraisal_id)->get();
            $defaultWeightage = $this->calculateDefaultWeightage($appraisalKPIs->count());
            
            // Migrate data from legacy fields to Excel format fields
            $kpi->update([
                'objective' => $kpi->objective ?? $kpi->name ?? 'Performance Objective',
                'key_results' => $kpi->key_results ?? $kpi->description ?? 'Key results to be achieved',
                'assessment_of_performance' => $kpi->assessment_of_performance ?? 
                    'Self-assessment: ' . ($kpi->description ?? 'Performance assessment pending'),
                'weightage' => $kpi->weightage ?? $kpi->weight ?? $defaultWeightage,
                'rating' => $kpi->rating ?? $this->convertScoreToRating($kpi->score, $kpi->max_score),
            ]);
        }

        // Normalize weightages to ensure they total 100% per appraisal
        $this->normalizeWeightages('k_p_i_s', 'weightage');
        
        echo "Migrated " . $kpisToMigrate->count() . " KPI records.\n";
    }

    /**
     * Migrate Competency data from legacy format to Excel format
     */
    private function migrateCompetencyData(): void
    {
        echo "Migrating Competency data to Excel format...\n";
        
        // Get all competencies that need migration
        $competenciesToMigrate = Competency::whereNotNull('name')
            ->where(function ($query) {
                $query->whereNull('competency_name')
                      ->orWhereNull('assessment_of_performance')
                      ->orWhereNull('weightage');
            })
            ->get();

        foreach ($competenciesToMigrate as $competency) {
            // Calculate default weightage
            $appraisalCompetencies = Competency::where('appraisal_id', $competency->appraisal_id)->get();
            $defaultWeightage = $this->calculateDefaultWeightage($appraisalCompetencies->count());
            
            // Migrate data from legacy fields to Excel format fields
            $competency->update([
                'competency_name' => $competency->competency_name ?? $competency->name ?? 'Core Competency',
                'assessment_of_performance' => $competency->assessment_of_performance ?? 
                    'Self-assessment: ' . ($competency->description ?? 'Competency assessment pending'),
                'weightage' => $competency->weightage ?? $competency->weight ?? $defaultWeightage,
                'rating' => $competency->rating ?? $this->convertScoreToRating($competency->score, $competency->max_score),
            ]);
        }

        // Normalize weightages to ensure they total 100% per appraisal
        $this->normalizeWeightages('competencies', 'weightage');
        
        echo "Migrated " . $competenciesToMigrate->count() . " Competency records.\n";
    }

    /**
     * Migrate Training Need data from legacy format to Excel format
     */
    private function migrateTrainingNeedData(): void
    {
        echo "Migrating Training Need data to Excel format...\n";
        
        // Get all training needs that need migration
        $trainingNeedsToMigrate = TrainingNeed::whereNotNull('weaknesses_identified')
            ->where(function ($query) {
                $query->whereNull('skill_area')
                      ->orWhereNull('current_level')
                      ->orWhereNull('target_level')
                      ->orWhereNull('priority');
            })
            ->get();

        foreach ($trainingNeedsToMigrate as $trainingNeed) {
            // Extract skill area from weaknesses identified
            $skillArea = $this->extractSkillArea($trainingNeed->weaknesses_identified);
            
            $trainingNeed->update([
                'skill_area' => $trainingNeed->skill_area ?? $skillArea,
                'current_level' => $trainingNeed->current_level ?? 'Needs Assessment',
                'target_level' => $trainingNeed->target_level ?? 'Proficient',
                'priority' => $trainingNeed->priority ?? $this->determinePriority($trainingNeed->weaknesses_identified),
            ]);
        }
        
        echo "Migrated " . $trainingNeedsToMigrate->count() . " Training Need records.\n";
    }

    /**
     * Migrate Managerial Skill data from legacy format to Excel format
     */
    private function migrateManagerialSkillData(): void
    {
        echo "Migrating Managerial Skill data to Excel format...\n";
        
        // Get all managerial skills that need migration
        $skillsToMigrate = ManagerialSkill::whereNotNull('competency')
            ->where(function ($query) {
                $query->whereNull('skill')
                      ->orWhereNull('self_assessment')
                      ->orWhereNull('weightage');
            })
            ->get();

        foreach ($skillsToMigrate as $skill) {
            // Calculate default weightage
            $appraisalSkills = ManagerialSkill::where('appraisal_id', $skill->appraisal_id)->get();
            $defaultWeightage = $this->calculateDefaultWeightage($appraisalSkills->count());
            
            // Migrate data from legacy fields to Excel format fields
            $skill->update([
                'skill' => $skill->skill ?? $skill->competency ?? 'Leadership Skill',
                'description' => $skill->description ?? 'Managerial competency description',
                'self_assessment' => $skill->self_assessment ?? $skill->assessment_of_performance ?? 
                    'Self-assessment of managerial capability',
                'weightage' => $skill->weightage ?? $defaultWeightage,
                'self_rating' => $skill->self_rating ?? $skill->rating ?? 3, // Default to average rating
            ]);
        }

        // Normalize weightages to ensure they total 100% per appraisal
        $this->normalizeWeightages('managerial_skills', 'weightage');
        
        echo "Migrated " . $skillsToMigrate->count() . " Managerial Skill records.\n";
    }

    /**
     * Calculate default weightage based on number of items
     */
    private function calculateDefaultWeightage(int $itemCount): float
    {
        if ($itemCount <= 0) {
            return 100.0;
        }
        
        return round(100.0 / $itemCount, 2);
    }

    /**
     * Convert legacy score/max_score to 1-5 rating scale
     */
    private function convertScoreToRating(?float $score, ?float $maxScore): int
    {
        if ($score === null || !$maxScore || $maxScore <= 0) {
            return 3; // Default to average rating
        }
        
        $percentage = ($score / $maxScore) * 100;
        
        if ($percentage >= 90) return 5; // Excellent
        if ($percentage >= 80) return 4; // Good
        if ($percentage >= 70) return 3; // Average
        if ($percentage >= 60) return 2; // Below Average
        return 1; // Poor
    }

    /**
     * Extract skill area from weaknesses identified text
     */
    private function extractSkillArea(?string $weaknessText): string
    {
        if (!$weaknessText) {
            return 'General Skills';
        }
        
        // Simple extraction - take first 50 characters or until first period/comma
        $skillArea = strtok($weaknessText, '.,');
        return substr($skillArea, 0, 50) ?: 'General Skills';
    }

    /**
     * Determine priority based on weakness text content
     */
    private function determinePriority(?string $weaknessText): string
    {
        if (!$weaknessText) {
            return 'Medium';
        }
        
        $text = strtolower($weaknessText);
        
        // Look for high priority indicators
        if (strpos($text, 'critical') !== false || 
            strpos($text, 'urgent') !== false || 
            strpos($text, 'essential') !== false) {
            return 'High';
        }
        
        // Look for low priority indicators
        if (strpos($text, 'minor') !== false || 
            strpos($text, 'optional') !== false || 
            strpos($text, 'nice to have') !== false) {
            return 'Low';
        }
        
        return 'Medium';
    }

    /**
     * Normalize weightages to ensure they total 100% per appraisal
     */
    private function normalizeWeightages(string $table, string $weightageColumn): void
    {
        // Get all appraisals that have records in this table
        $appraisalIds = DB::table($table)
            ->whereNotNull('appraisal_id')
            ->distinct()
            ->pluck('appraisal_id');

        foreach ($appraisalIds as $appraisalId) {
            // Get all records for this appraisal
            $records = DB::table($table)
                ->where('appraisal_id', $appraisalId)
                ->whereNotNull($weightageColumn)
                ->get();

            if ($records->isEmpty()) {
                continue;
            }

            // Calculate current total
            $currentTotal = $records->sum($weightageColumn);
            
            if ($currentTotal <= 0) {
                // If no weightages set, distribute equally
                $equalWeight = round(100.0 / $records->count(), 2);
                foreach ($records as $record) {
                    DB::table($table)
                        ->where('id', $record->id)
                        ->update([$weightageColumn => $equalWeight]);
                }
            } elseif ($currentTotal != 100) {
                // Normalize to 100%
                $factor = 100.0 / $currentTotal;
                foreach ($records as $record) {
                    $newWeight = round($record->$weightageColumn * $factor, 2);
                    DB::table($table)
                        ->where('id', $record->id)
                        ->update([$weightageColumn => $newWeight]);
                }
            }
        }
    }

    /**
     * Validate data integrity after migration
     */
    private function validateDataIntegrity(): void
    {
        echo "Validating data integrity...\n";
        
        $issues = [];
        
        // Check KPI weightage totals
        $kpiIssues = $this->validateWeightageTotals('k_p_i_s', 'KPI');
        $issues = array_merge($issues, $kpiIssues);
        
        // Check Competency weightage totals
        $competencyIssues = $this->validateWeightageTotals('competencies', 'Competency');
        $issues = array_merge($issues, $competencyIssues);
        
        // Check Managerial Skills weightage totals
        $skillIssues = $this->validateWeightageTotals('managerial_skills', 'Managerial Skill');
        $issues = array_merge($issues, $skillIssues);
        
        if (!empty($issues)) {
            echo "Data integrity issues found:\n";
            foreach ($issues as $issue) {
                echo "- $issue\n";
            }
        } else {
            echo "Data integrity validation passed.\n";
        }
    }

    /**
     * Validate that weightages total 100% for each appraisal
     */
    private function validateWeightageTotals(string $table, string $type): array
    {
        $issues = [];
        
        // Check if weightage column exists before validating
        if (!Schema::hasColumn($table, 'weightage')) {
            return $issues; // Skip validation if column doesn't exist
        }
        
        $appraisalTotals = DB::table($table)
            ->select('appraisal_id', DB::raw('SUM(weightage) as total_weight'))
            ->whereNotNull('weightage')
            ->groupBy('appraisal_id')
            ->having('total_weight', '!=', 100)
            ->get();

        foreach ($appraisalTotals as $total) {
            $issues[] = "$type weightages for appraisal {$total->appraisal_id} total {$total->total_weight}% (should be 100%)";
        }
        
        return $issues;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is not easily reversible as it involves data transformation
        // We'll just log a warning
        echo "Warning: This migration cannot be automatically reversed as it involves data transformation.\n";
        echo "If you need to revert, you should restore from a backup taken before running this migration.\n";
    }
};