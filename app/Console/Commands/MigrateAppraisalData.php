<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Appraisal;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use App\Models\ManagerialSkill;

class MigrateAppraisalData extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'appraisal:migrate-data 
                            {--dry-run : Show what would be migrated without making changes}
                            {--force : Skip confirmation prompts}
                            {--backup : Create backup before migration}';

    /**
     * The console command description.
     */
    protected $description = 'Migrate existing appraisal data from legacy format to Excel-based structure';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Appraisal Data Migration Tool');
        $this->info('================================');

        // Check if backup is requested
        if ($this->option('backup')) {
            $this->createBackup();
        }

        // Analyze current data
        $analysis = $this->analyzeCurrentData();
        $this->displayAnalysis($analysis);

        // Confirm migration unless forced
        if (!$this->option('force') && !$this->option('dry-run')) {
            if (!$this->confirm('Do you want to proceed with the migration?')) {
                $this->info('Migration cancelled.');
                return 0;
            }
        }

        if ($this->option('dry-run')) {
            $this->info('DRY RUN MODE - No changes will be made');
            $this->performDryRun($analysis);
        } else {
            $this->performMigration($analysis);
        }

        return 0;
    }

    /**
     * Analyze current data to determine what needs migration
     */
    private function analyzeCurrentData(): array
    {
        $analysis = [
            'kpis' => [
                'total' => KPI::count(),
                'needs_migration' => KPI::whereNotNull('name')
                    ->where(function ($query) {
                        $query->whereNull('objective')
                              ->orWhereNull('key_results')
                              ->orWhereNull('assessment_of_performance')
                              ->orWhereNull('weightage');
                    })->count(),
            ],
            'competencies' => [
                'total' => Competency::count(),
                'needs_migration' => Competency::whereNotNull('name')
                    ->where(function ($query) {
                        $query->whereNull('competency_name')
                              ->orWhereNull('assessment_of_performance')
                              ->orWhereNull('weightage');
                    })->count(),
            ],
            'training_needs' => [
                'total' => TrainingNeed::count(),
                'needs_migration' => TrainingNeed::whereNotNull('weaknesses_identified')
                    ->where(function ($query) {
                        $query->whereNull('skill_area')
                              ->orWhereNull('current_level')
                              ->orWhereNull('target_level')
                              ->orWhereNull('priority');
                    })->count(),
            ],
            'managerial_skills' => [
                'total' => ManagerialSkill::count(),
                'needs_migration' => ManagerialSkill::whereNotNull('competency')
                    ->where(function ($query) {
                        $query->whereNull('skill')
                              ->orWhereNull('self_assessment')
                              ->orWhereNull('weightage');
                    })->count(),
            ],
        ];

        return $analysis;
    }

    /**
     * Display analysis results
     */
    private function displayAnalysis(array $analysis): void
    {
        $this->info('Current Data Analysis:');
        $this->table(
            ['Type', 'Total Records', 'Need Migration', 'Percentage'],
            [
                [
                    'KPIs',
                    $analysis['kpis']['total'],
                    $analysis['kpis']['needs_migration'],
                    $analysis['kpis']['total'] > 0 ? 
                        round(($analysis['kpis']['needs_migration'] / $analysis['kpis']['total']) * 100, 1) . '%' : '0%'
                ],
                [
                    'Competencies',
                    $analysis['competencies']['total'],
                    $analysis['competencies']['needs_migration'],
                    $analysis['competencies']['total'] > 0 ? 
                        round(($analysis['competencies']['needs_migration'] / $analysis['competencies']['total']) * 100, 1) . '%' : '0%'
                ],
                [
                    'Training Needs',
                    $analysis['training_needs']['total'],
                    $analysis['training_needs']['needs_migration'],
                    $analysis['training_needs']['total'] > 0 ? 
                        round(($analysis['training_needs']['needs_migration'] / $analysis['training_needs']['total']) * 100, 1) . '%' : '0%'
                ],
                [
                    'Managerial Skills',
                    $analysis['managerial_skills']['total'],
                    $analysis['managerial_skills']['needs_migration'],
                    $analysis['managerial_skills']['total'] > 0 ? 
                        round(($analysis['managerial_skills']['needs_migration'] / $analysis['managerial_skills']['total']) * 100, 1) . '%' : '0%'
                ],
            ]
        );
    }

    /**
     * Perform dry run to show what would be migrated
     */
    private function performDryRun(array $analysis): void
    {
        $this->info('DRY RUN: The following changes would be made:');

        // Show sample KPI migration
        if ($analysis['kpis']['needs_migration'] > 0) {
            $this->info('KPI Migration Examples:');
            $sampleKPIs = KPI::whereNotNull('name')
                ->whereNull('objective')
                ->limit(3)
                ->get();

            foreach ($sampleKPIs as $kpi) {
                $this->line("  KPI ID {$kpi->id}:");
                $this->line("    objective: '{$kpi->name}' -> '{$kpi->name}'");
                $this->line("    key_results: null -> '{$kpi->description}'");
                $this->line("    assessment_of_performance: null -> 'Self-assessment: {$kpi->description}'");
                $this->line("    weightage: null -> calculated based on appraisal");
            }
        }

        // Show sample Competency migration
        if ($analysis['competencies']['needs_migration'] > 0) {
            $this->info('Competency Migration Examples:');
            $sampleCompetencies = Competency::whereNotNull('name')
                ->whereNull('competency_name')
                ->limit(2)
                ->get();

            foreach ($sampleCompetencies as $competency) {
                $this->line("  Competency ID {$competency->id}:");
                $this->line("    competency_name: null -> '{$competency->name}'");
                $this->line("    assessment_of_performance: null -> 'Self-assessment: {$competency->description}'");
                $this->line("    weightage: null -> calculated based on appraisal");
            }
        }

        $this->info('No actual changes were made (dry run mode).');
    }

    /**
     * Perform the actual migration
     */
    private function performMigration(array $analysis): void
    {
        $this->info('Starting migration...');

        DB::transaction(function () use ($analysis) {
            $bar = $this->output->createProgressBar(
                $analysis['kpis']['needs_migration'] + 
                $analysis['competencies']['needs_migration'] + 
                $analysis['training_needs']['needs_migration'] + 
                $analysis['managerial_skills']['needs_migration']
            );

            $bar->start();

            // Migrate KPIs
            $this->migrateKPIs($bar);

            // Migrate Competencies
            $this->migrateCompetencies($bar);

            // Migrate Training Needs
            $this->migrateTrainingNeeds($bar);

            // Migrate Managerial Skills
            $this->migrateManagerialSkills($bar);

            $bar->finish();
            $this->newLine();
        });

        $this->info('Migration completed successfully!');
        
        // Validate results
        $this->validateMigration();
    }

    /**
     * Migrate KPI data
     */
    private function migrateKPIs($bar): void
    {
        $kpis = KPI::whereNotNull('name')
            ->where(function ($query) {
                $query->whereNull('objective')
                      ->orWhereNull('key_results')
                      ->orWhereNull('assessment_of_performance')
                      ->orWhereNull('weightage');
            })->get();

        foreach ($kpis as $kpi) {
            $appraisalKPIs = KPI::where('appraisal_id', $kpi->appraisal_id)->get();
            $defaultWeightage = round(100.0 / $appraisalKPIs->count(), 2);
            
            $kpi->update([
                'objective' => $kpi->objective ?? $kpi->name ?? 'Performance Objective',
                'key_results' => $kpi->key_results ?? $kpi->description ?? 'Key results to be achieved',
                'assessment_of_performance' => $kpi->assessment_of_performance ?? 
                    'Self-assessment: ' . ($kpi->description ?? 'Performance assessment pending'),
                'weightage' => $kpi->weightage ?? $kpi->weight ?? $defaultWeightage,
                'rating' => $kpi->rating ?? $this->convertScoreToRating($kpi->score, $kpi->max_score),
            ]);

            $bar->advance();
        }

        $this->normalizeWeightages('k_p_i_s', 'weightage');
    }

    /**
     * Migrate Competency data
     */
    private function migrateCompetencies($bar): void
    {
        $competencies = Competency::whereNotNull('name')
            ->where(function ($query) {
                $query->whereNull('competency_name')
                      ->orWhereNull('assessment_of_performance')
                      ->orWhereNull('weightage');
            })->get();

        foreach ($competencies as $competency) {
            $appraisalCompetencies = Competency::where('appraisal_id', $competency->appraisal_id)->get();
            $defaultWeightage = round(100.0 / $appraisalCompetencies->count(), 2);
            
            $competency->update([
                'competency_name' => $competency->competency_name ?? $competency->name ?? 'Core Competency',
                'assessment_of_performance' => $competency->assessment_of_performance ?? 
                    'Self-assessment: ' . ($competency->description ?? 'Competency assessment pending'),
                'weightage' => $competency->weightage ?? $competency->weight ?? $defaultWeightage,
                'rating' => $competency->rating ?? $this->convertScoreToRating($competency->score, $competency->max_score),
            ]);

            $bar->advance();
        }

        $this->normalizeWeightages('competencies', 'weightage');
    }

    /**
     * Migrate Training Need data
     */
    private function migrateTrainingNeeds($bar): void
    {
        $trainingNeeds = TrainingNeed::whereNotNull('weaknesses_identified')
            ->where(function ($query) {
                $query->whereNull('skill_area')
                      ->orWhereNull('current_level')
                      ->orWhereNull('target_level')
                      ->orWhereNull('priority');
            })->get();

        foreach ($trainingNeeds as $trainingNeed) {
            $skillArea = $this->extractSkillArea($trainingNeed->weaknesses_identified);
            
            $trainingNeed->update([
                'skill_area' => $trainingNeed->skill_area ?? $skillArea,
                'current_level' => $trainingNeed->current_level ?? 'Needs Assessment',
                'target_level' => $trainingNeed->target_level ?? 'Proficient',
                'priority' => $trainingNeed->priority ?? $this->determinePriority($trainingNeed->weaknesses_identified),
            ]);

            $bar->advance();
        }
    }

    /**
     * Migrate Managerial Skill data
     */
    private function migrateManagerialSkills($bar): void
    {
        $skills = ManagerialSkill::whereNotNull('competency')
            ->where(function ($query) {
                $query->whereNull('skill')
                      ->orWhereNull('self_assessment')
                      ->orWhereNull('weightage');
            })->get();

        foreach ($skills as $skill) {
            $appraisalSkills = ManagerialSkill::where('appraisal_id', $skill->appraisal_id)->get();
            $defaultWeightage = round(100.0 / $appraisalSkills->count(), 2);
            
            $skill->update([
                'skill' => $skill->skill ?? $skill->competency ?? 'Leadership Skill',
                'description' => $skill->description ?? 'Managerial competency description',
                'self_assessment' => $skill->self_assessment ?? $skill->assessment_of_performance ?? 
                    'Self-assessment of managerial capability',
                'weightage' => $skill->weightage ?? $defaultWeightage,
                'self_rating' => $skill->self_rating ?? $skill->rating ?? 3,
            ]);

            $bar->advance();
        }

        $this->normalizeWeightages('managerial_skills', 'weightage');
    }

    /**
     * Convert legacy score to rating
     */
    private function convertScoreToRating(?float $score, ?float $maxScore): int
    {
        if ($score === null || !$maxScore || $maxScore <= 0) {
            return 3;
        }
        
        $percentage = ($score / $maxScore) * 100;
        
        if ($percentage >= 90) return 5;
        if ($percentage >= 80) return 4;
        if ($percentage >= 70) return 3;
        if ($percentage >= 60) return 2;
        return 1;
    }

    /**
     * Extract skill area from text
     */
    private function extractSkillArea(?string $text): string
    {
        if (!$text) {
            return 'General Skills';
        }
        
        $skillArea = strtok($text, '.,');
        return substr($skillArea, 0, 50) ?: 'General Skills';
    }

    /**
     * Determine priority from text
     */
    private function determinePriority(?string $text): string
    {
        if (!$text) {
            return 'Medium';
        }
        
        $text = strtolower($text);
        
        if (strpos($text, 'critical') !== false || 
            strpos($text, 'urgent') !== false || 
            strpos($text, 'essential') !== false) {
            return 'High';
        }
        
        if (strpos($text, 'minor') !== false || 
            strpos($text, 'optional') !== false || 
            strpos($text, 'nice to have') !== false) {
            return 'Low';
        }
        
        return 'Medium';
    }

    /**
     * Normalize weightages to 100%
     */
    private function normalizeWeightages(string $table, string $column): void
    {
        $appraisalIds = DB::table($table)
            ->whereNotNull('appraisal_id')
            ->distinct()
            ->pluck('appraisal_id');

        foreach ($appraisalIds as $appraisalId) {
            $records = DB::table($table)
                ->where('appraisal_id', $appraisalId)
                ->whereNotNull($column)
                ->get();

            if ($records->isEmpty()) continue;

            $currentTotal = $records->sum($column);
            
            if ($currentTotal <= 0) {
                $equalWeight = round(100.0 / $records->count(), 2);
                foreach ($records as $record) {
                    DB::table($table)
                        ->where('id', $record->id)
                        ->update([$column => $equalWeight]);
                }
            } elseif ($currentTotal != 100) {
                $factor = 100.0 / $currentTotal;
                foreach ($records as $record) {
                    $newWeight = round($record->$column * $factor, 2);
                    DB::table($table)
                        ->where('id', $record->id)
                        ->update([$column => $newWeight]);
                }
            }
        }
    }

    /**
     * Validate migration results
     */
    private function validateMigration(): void
    {
        $this->info('Validating migration results...');

        $issues = [];
        
        // Check weightage totals
        $tables = [
            'k_p_i_s' => 'KPI',
            'competencies' => 'Competency',
            'managerial_skills' => 'Managerial Skill'
        ];

        foreach ($tables as $table => $type) {
            $badTotals = DB::table($table)
                ->select('appraisal_id', DB::raw('SUM(weightage) as total'))
                ->whereNotNull('weightage')
                ->groupBy('appraisal_id')
                ->havingRaw('ABS(SUM(weightage) - 100) > 0.01')
                ->get();

            foreach ($badTotals as $total) {
                $issues[] = "$type weightages for appraisal {$total->appraisal_id} total {$total->total}%";
            }
        }

        if (empty($issues)) {
            $this->info('✓ All validation checks passed!');
        } else {
            $this->warn('⚠ Validation issues found:');
            foreach ($issues as $issue) {
                $this->line("  - $issue");
            }
        }
    }

    /**
     * Create backup of current data
     */
    private function createBackup(): void
    {
        $this->info('Creating backup...');
        
        $timestamp = now()->format('Y_m_d_H_i_s');
        $backupFile = storage_path("app/backups/appraisal_backup_{$timestamp}.sql");
        
        // Create backup directory if it doesn't exist
        if (!file_exists(dirname($backupFile))) {
            mkdir(dirname($backupFile), 0755, true);
        }

        // Simple backup using mysqldump (if available)
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        $command = "mysqldump -h{$host} -u{$username} -p{$password} {$database} " .
                  "k_p_i_s competencies training_needs managerial_skills > {$backupFile}";

        exec($command, $output, $returnCode);

        if ($returnCode === 0) {
            $this->info("✓ Backup created: {$backupFile}");
        } else {
            $this->warn("⚠ Backup failed. Proceeding without backup.");
        }
    }
}