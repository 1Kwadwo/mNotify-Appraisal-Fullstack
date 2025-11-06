<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\AppraisalTemplate;
use App\Models\GoalTemplate;
use App\Models\EmployeeGoal;
use App\Models\GoalItem;
use App\Models\KPI;
use App\Models\Competency;
use App\Models\TrainingNeed;
use App\Models\ManagerialSkill;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class EmployeePerformanceAnalyticsSeeder extends Seeder
{
    /**
     * Run the database seeds for employee performance analytics demonstration.
     * Implements requirements 4.1, 4.2, 4.3, 4.4, 4.5
     */
    public function run(): void
    {
        // Create test employee with complete profile and manager assignment
        $testEmployee = $this->createTestEmployee();
        
        // Generate 4 quarters of realistic appraisal data with varied performance trends
        $appraisals = $this->generateQuarterlyAppraisals($testEmployee);
        
        // Create corresponding OKR submissions with achievement rates and goal data
        $this->generateQuarterlyOKRs($testEmployee);
        
        // Add varied development needs and training completion data across quarters
        $this->generateDevelopmentData($appraisals);
        
        $this->command->info('Employee Performance Analytics test data generated successfully!');
        $this->command->info("Test Employee: {$testEmployee->name} ({$testEmployee->email})");
        $this->command->info('Generated 4 quarters of appraisal and OKR data with realistic performance trends.');
    }

    /**
     * Create test employee with complete profile and manager assignment
     * Implements requirement 4.1: Create test employee with complete profile
     */
    private function createTestEmployee(): User
    {
        // Check if test employee already exists
        $existingEmployee = User::where('email', 'analytics.test@mnotify.com')->first();
        if ($existingEmployee) {
            // Clean up existing data for fresh test data
            $existingEmployee->appraisals()->delete();
            $existingEmployee->employeeGoals()->delete();
            return $existingEmployee;
        }

        // Find or create a manager for the test employee
        $manager = User::where('role', 'manager')->first();
        if (!$manager) {
            $manager = User::firstOrCreate([
                'email' => 'analytics.manager@mnotify.com',
            ], [
                'name' => 'Analytics Manager',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'department' => 'Analytics Department',
                'manager_id' => User::where('role', 'ceo')->first()?->id,
            ]);
        }

        // Create test employee with complete profile
        $testEmployee = User::create([
            'name' => 'Analytics Test Employee',
            'email' => 'analytics.test@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'department' => 'Analytics Department',
            'manager_id' => $manager->id,
            'bio' => 'Test employee created for performance analytics demonstration with 4 quarters of comprehensive data.',
            'phone' => '+1-555-0123',
            'location' => 'Remote',
            'date_of_birth' => Carbon::now()->subYears(28),
        ]);

        return $testEmployee;
    }

    /**
     * Generate 4 quarters of realistic appraisal data with varied performance trends
     * Implements requirements 4.2, 4.3: Generate realistic performance scores with trends
     */
    private function generateQuarterlyAppraisals(User $testEmployee): array
    {
        $appraisals = [];
        $template = AppraisalTemplate::first();
        
        if (!$template) {
            $template = AppraisalTemplate::create([
                'name' => 'Analytics Test Template',
                'period' => 'Quarterly',
                'description' => 'Test template for analytics demonstration',
                'is_active' => true,
            ]);
        }

        // Define performance trend: baseline → improvement → slight decline → strong recovery
        $quarters = [
            [
                'period' => 'Q1 2024',
                'date' => Carbon::create(2024, 3, 31),
                'performance_trend' => 'baseline',
                'kpi_avg' => 3.8,
                'competency_avg' => 3.7,
                'overall_score' => 3.75,
            ],
            [
                'period' => 'Q2 2024', 
                'date' => Carbon::create(2024, 6, 30),
                'performance_trend' => 'improvement',
                'kpi_avg' => 4.2,
                'competency_avg' => 4.1,
                'overall_score' => 4.15,
            ],
            [
                'period' => 'Q3 2024',
                'date' => Carbon::create(2024, 9, 30),
                'performance_trend' => 'slight_decline',
                'kpi_avg' => 3.9,
                'competency_avg' => 3.8,
                'overall_score' => 3.85,
            ],
            [
                'period' => 'Q4 2024',
                'date' => Carbon::create(2024, 12, 31),
                'performance_trend' => 'strong_recovery',
                'kpi_avg' => 4.5,
                'competency_avg' => 4.4,
                'overall_score' => 4.45,
            ],
        ];

        foreach ($quarters as $quarter) {
            $appraisal = Appraisal::create([
                'user_id' => $testEmployee->id,
                'template_id' => $template->id,
                'manager_id' => $testEmployee->manager_id,
                'hr_id' => User::where('role', 'hr')->first()?->id,
                'ceo_id' => User::where('role', 'ceo')->first()?->id,
                'period' => $quarter['period'],
                'status' => 'completed',
                'personal_rating' => $quarter['overall_score'],
                'kpi_score' => $quarter['kpi_avg'],
                'competency_score' => $quarter['competency_avg'],
                'total_score' => $quarter['overall_score'],
                'comments' => $this->generateQuarterlyComment($quarter['performance_trend']),
                'manager_comments' => $this->generateManagerComment($quarter['performance_trend']),
                'manager_overall_rating' => $quarter['overall_score'],
                'hr_comments' => $this->generateHRComment($quarter['performance_trend']),
                'hr_overall_rating' => $quarter['overall_score'],
                'ceo_comments' => $this->generateOverallComment($quarter['performance_trend']),
                'ceo_overall_rating' => $quarter['overall_score'],
                'final_recommendation' => $this->generateFinalRecommendation($quarter['performance_trend']),
                'submitted_at' => $quarter['date']->copy()->subDays(5),
                'completed_at' => $quarter['date'],
                'created_at' => $quarter['date']->copy()->subDays(10),
                'updated_at' => $quarter['date'],
            ]);

            // Generate KPIs for this appraisal
            $this->generateKPIsForAppraisal($appraisal, $quarter);
            
            // Generate Competencies for this appraisal
            $this->generateCompetenciesForAppraisal($appraisal, $quarter);
            
            // Generate Managerial Skills if applicable
            $this->generateManagerialSkillsForAppraisal($appraisal, $quarter);

            $appraisals[] = $appraisal;
        }

        return $appraisals;
    }

    /**
     * Generate KPIs for an appraisal with realistic data
     */
    private function generateKPIsForAppraisal(Appraisal $appraisal, array $quarter): void
    {
        $kpis = [
            [
                'objective' => 'Increase customer satisfaction scores',
                'key_results' => 'Achieve 90% customer satisfaction rating through improved service delivery',
                'weightage' => 30,
            ],
            [
                'objective' => 'Complete project deliverables on time',
                'key_results' => 'Deliver all assigned projects within agreed timelines with quality standards',
                'weightage' => 25,
            ],
            [
                'objective' => 'Improve technical skills and knowledge',
                'key_results' => 'Complete 2 professional development courses and apply learnings to work',
                'weightage' => 20,
            ],
            [
                'objective' => 'Enhance team collaboration',
                'key_results' => 'Actively participate in team meetings and contribute to team goals',
                'weightage' => 25,
            ],
        ];

        foreach ($kpis as $kpiData) {
            $rating = $this->generateRatingBasedOnTrend($quarter['performance_trend'], $quarter['kpi_avg']);
            
            KPI::create([
                'appraisal_id' => $appraisal->id,
                'name' => $kpiData['objective'], // Required field
                'objective' => $kpiData['objective'],
                'key_results' => $kpiData['key_results'],
                'assessment_of_performance' => $this->generateKPIAssessment($kpiData['objective'], $quarter['performance_trend']),
                'weightage' => $kpiData['weightage'],
                'rating' => $rating,
                'manager_rating' => $rating, // Manager agrees with self-assessment
                'ceo_rating' => $rating,
            ]);
        }
    }

    /**
     * Generate Competencies for an appraisal with realistic data
     */
    private function generateCompetenciesForAppraisal(Appraisal $appraisal, array $quarter): void
    {
        $competencies = [
            [
                'name' => 'Communication Skills',
                'description' => 'Ability to communicate effectively with team members and stakeholders',
                'weightage' => 25,
            ],
            [
                'name' => 'Problem Solving',
                'description' => 'Capability to identify, analyze and solve complex problems',
                'weightage' => 30,
            ],
            [
                'name' => 'Adaptability',
                'description' => 'Flexibility to adapt to changing requirements and environments',
                'weightage' => 20,
            ],
            [
                'name' => 'Initiative',
                'description' => 'Proactive approach to identifying opportunities and taking action',
                'weightage' => 25,
            ],
        ];

        foreach ($competencies as $compData) {
            $rating = $this->generateRatingBasedOnTrend($quarter['performance_trend'], $quarter['competency_avg']);
            
            Competency::create([
                'appraisal_id' => $appraisal->id,
                'name' => $compData['name'], // Required field
                'competency_name' => $compData['name'],
                'description' => $compData['description'],
                'assessment_of_performance' => $this->generateCompetencyAssessment($compData['name'], $quarter['performance_trend']),
                'weightage' => $compData['weightage'],
                'rating' => $rating,
                'manager_rating' => $rating,
                'ceo_rating' => $rating,
            ]);
        }
    }

    /**
     * Generate Managerial Skills for an appraisal (if applicable)
     */
    private function generateManagerialSkillsForAppraisal(Appraisal $appraisal, array $quarter): void
    {
        // Only generate managerial skills for some quarters to show progression
        if (!in_array($quarter['period'], ['Q2 2024', 'Q4 2024'])) {
            return;
        }

        $skills = [
            [
                'skill' => 'Leadership',
                'description' => 'Ability to guide and motivate team members',
                'weightage' => 40,
            ],
            [
                'skill' => 'Decision Making',
                'description' => 'Capability to make informed decisions under pressure',
                'weightage' => 35,
            ],
            [
                'skill' => 'Delegation',
                'description' => 'Effective assignment of tasks and responsibilities',
                'weightage' => 25,
            ],
        ];

        foreach ($skills as $skillData) {
            $rating = $this->generateRatingBasedOnTrend($quarter['performance_trend'], $quarter['competency_avg']);
            
            ManagerialSkill::create([
                'appraisal_id' => $appraisal->id,
                'skill' => $skillData['skill'],
                'description' => $skillData['description'],
                'self_assessment' => $this->generateSkillAssessment($skillData['skill'], $quarter['performance_trend']),
                'weightage' => $skillData['weightage'],
                'self_rating' => $rating,
                'manager_rating' => $rating,
                'ceo_rating' => $rating,
            ]);
        }
    }

    /**
     * Create corresponding OKR submissions with achievement rates and goal data
     * Implements requirement 4.2: Generate OKR submissions with achievement rates
     */
    private function generateQuarterlyOKRs(User $testEmployee): void
    {
        // Define OKR achievement trends that correlate with appraisal performance
        $quarters = [
            [
                'period' => 'Q1 2024',
                'date' => Carbon::create(2024, 3, 31),
                'achievement_rate' => 75, // 6/8 goals achieved
                'total_goals' => 8,
                'achieved_goals' => 6,
            ],
            [
                'period' => 'Q2 2024',
                'date' => Carbon::create(2024, 6, 30),
                'achievement_rate' => 90, // 9/10 goals achieved
                'total_goals' => 10,
                'achieved_goals' => 9,
            ],
            [
                'period' => 'Q3 2024',
                'date' => Carbon::create(2024, 9, 30),
                'achievement_rate' => 80, // 8/10 goals achieved
                'total_goals' => 10,
                'achieved_goals' => 8,
            ],
            [
                'period' => 'Q4 2024',
                'date' => Carbon::create(2024, 12, 31),
                'achievement_rate' => 95, // 19/20 goals achieved
                'total_goals' => 20,
                'achieved_goals' => 19,
            ],
        ];

        foreach ($quarters as $quarter) {
            // Create or find goal template for this quarter
            $goalTemplate = GoalTemplate::firstOrCreate([
                'period' => $quarter['period'],
            ], [
                'name' => "OKR Template - {$quarter['period']}",
                'description' => "Quarterly OKR template for {$quarter['period']}",
                'instructions' => 'Please set your quarterly objectives and key results.',
                'start_date' => $quarter['date']->copy()->subMonths(3),
                'deadline' => $quarter['date'],
                'is_active' => true,
                'is_published' => true,
                'published_at' => $quarter['date']->copy()->subMonths(3),
                'published_by' => User::where('role', 'hr')->first()?->id,
            ]);

            // Create employee goal submission
            $employeeGoal = EmployeeGoal::create([
                'goal_template_id' => $goalTemplate->id,
                'user_id' => $testEmployee->id,
                'status' => 'completed',
                'hr_status' => 'approved',
                'submitted_at' => $quarter['date']->copy()->subDays(3),
                'hr_comments' => $this->generateHROKRComment($quarter['achievement_rate']),
                'hr_reviewed_at' => $quarter['date'],
                'hr_reviewed_by' => User::where('role', 'hr')->first()?->id,
            ]);

            // Generate goal items with varied achievement rates
            $this->generateGoalItemsForQuarter($employeeGoal, $quarter);
        }
    }

    /**
     * Generate goal items for a quarter with realistic achievement data
     */
    private function generateGoalItemsForQuarter(EmployeeGoal $employeeGoal, array $quarter): void
    {
        $goalTemplates = [
            'Increase revenue by 15%',
            'Improve customer retention rate',
            'Launch new product feature',
            'Reduce operational costs',
            'Enhance team productivity',
            'Complete professional certification',
            'Implement process improvements',
            'Expand market reach',
            'Improve quality metrics',
            'Develop team capabilities',
        ];

        $achievedCount = 0;
        $totalGoals = $quarter['total_goals'];
        $targetAchieved = $quarter['achieved_goals'];

        for ($i = 0; $i < $totalGoals; $i++) {
            $isAchieved = $achievedCount < $targetAchieved;
            $achievementPercentage = $isAchieved ? rand(85, 100) : rand(40, 75);
            
            if ($isAchieved) {
                $achievedCount++;
            }

            GoalItem::create([
                'employee_goal_id' => $employeeGoal->id,
                'title' => $goalTemplates[$i % count($goalTemplates)] . " - Goal " . ($i + 1),
                'description' => $this->generateGoalDescription($goalTemplates[$i % count($goalTemplates)]),
                'success_criteria' => $this->generateSuccessCriteria($goalTemplates[$i % count($goalTemplates)]),
                'priority' => $this->getRandomPriority(),
                'target_date' => $quarter['date'],
                'category' => $this->getRandomCategory(),
                'weightage' => round(100 / $totalGoals, 2),
                'achievement_status' => $isAchieved ? 'achieved' : 'partially_achieved',
                'achievement_percentage' => $achievementPercentage,
                'achievement_comments' => $this->generateAchievementComment($isAchieved, $achievementPercentage),
                'self_rating' => $isAchieved ? rand(4, 5) : rand(2, 3),
                'achievement_evidence' => $this->generateAchievementEvidence($isAchieved),
            ]);
        }
    }

    /**
     * Add varied development needs and training completion data across quarters
     * Implements requirements 4.4, 4.5: Generate development data with consistency
     */
    private function generateDevelopmentData(array $appraisals): void
    {
        $developmentProgression = [
            'Q1 2024' => [
                'training_needs' => [
                    ['skill' => 'Data Analysis', 'priority' => 'High', 'completed' => false],
                    ['skill' => 'Project Management', 'priority' => 'Medium', 'completed' => false],
                    ['skill' => 'Communication Skills', 'priority' => 'Medium', 'completed' => false],
                ],
            ],
            'Q2 2024' => [
                'training_needs' => [
                    ['skill' => 'Data Analysis', 'priority' => 'High', 'completed' => true],
                    ['skill' => 'Project Management', 'priority' => 'Medium', 'completed' => true],
                    ['skill' => 'Leadership Development', 'priority' => 'High', 'completed' => false],
                ],
            ],
            'Q3 2024' => [
                'training_needs' => [
                    ['skill' => 'Communication Skills', 'priority' => 'Medium', 'completed' => true],
                    ['skill' => 'Leadership Development', 'priority' => 'High', 'completed' => false],
                    ['skill' => 'Technical Writing', 'priority' => 'Low', 'completed' => false],
                ],
            ],
            'Q4 2024' => [
                'training_needs' => [
                    ['skill' => 'Leadership Development', 'priority' => 'High', 'completed' => true],
                    ['skill' => 'Strategic Planning', 'priority' => 'High', 'completed' => false],
                    ['skill' => 'Advanced Analytics', 'priority' => 'Medium', 'completed' => false],
                ],
            ],
        ];

        foreach ($appraisals as $appraisal) {
            $quarterData = $developmentProgression[$appraisal->period] ?? [];
            
            foreach ($quarterData['training_needs'] ?? [] as $need) {
                TrainingNeed::create([
                    'appraisal_id' => $appraisal->id,
                    'skill_area' => $need['skill'],
                    'current_level' => $need['completed'] ? 'Advanced' : 'Beginner',
                    'target_level' => 'Expert',
                    'priority' => $need['priority'],
                    'deadline' => Carbon::parse($appraisal->completed_at)->addMonths(6),
                ]);
            }
        }
    }

    /**
     * Generate rating based on performance trend and target average
     */
    private function generateRatingBasedOnTrend(string $trend, float $targetAvg): int
    {
        $baseRating = round($targetAvg);
        $variance = match($trend) {
            'baseline' => rand(-1, 0),
            'improvement' => rand(0, 1),
            'slight_decline' => rand(-1, 0),
            'strong_recovery' => rand(0, 1),
            default => 0,
        };
        
        return max(1, min(5, $baseRating + $variance));
    }

    /**
     * Generate contextual comments based on performance trend
     */
    private function generateQuarterlyComment(string $trend): string
    {
        return match($trend) {
            'baseline' => 'Solid foundation established with consistent performance across key areas. Ready to build upon current achievements.',
            'improvement' => 'Significant improvement demonstrated across multiple competencies. Exceeded expectations in several key areas.',
            'slight_decline' => 'Minor challenges encountered this quarter, but maintained overall good performance. Areas for improvement identified.',
            'strong_recovery' => 'Outstanding recovery and exceptional performance. Demonstrated resilience and strong commitment to excellence.',
            default => 'Consistent performance maintained throughout the quarter.',
        };
    }

    private function generateOverallComment(string $trend): string
    {
        return match($trend) {
            'baseline' => 'Employee shows strong potential and maintains consistent performance standards.',
            'improvement' => 'Exceptional growth and development demonstrated. Highly recommended for advancement opportunities.',
            'slight_decline' => 'Temporary setback addressed through focused development. Strong recovery expected.',
            'strong_recovery' => 'Remarkable turnaround and outstanding achievement. Exemplary performance across all areas.',
            default => 'Solid contributor with consistent performance.',
        };
    }

    private function generateManagerComment(string $trend): string
    {
        return match($trend) {
            'baseline' => 'Employee demonstrates reliability and meets expectations consistently. Good foundation for future growth.',
            'improvement' => 'Impressive development and proactive approach. Exceeded targets and showed strong initiative.',
            'slight_decline' => 'Addressed performance concerns through coaching. Employee is responsive to feedback and improving.',
            'strong_recovery' => 'Exceptional turnaround and commitment to excellence. Outstanding contribution to team success.',
            default => 'Reliable team member with consistent contributions.',
        };
    }

    private function generateHRComment(string $trend): string
    {
        return match($trend) {
            'baseline' => 'Employee maintains good standing and shows potential for development. Recommended for skill enhancement programs.',
            'improvement' => 'Excellent progress and professional growth. Consider for leadership development opportunities.',
            'slight_decline' => 'Performance improvement plan implemented successfully. Employee shows commitment to development.',
            'strong_recovery' => 'Outstanding performance recovery. Excellent example of resilience and professional growth.',
            default => 'Satisfactory performance with room for continued development.',
        };
    }

    private function generateKPIAssessment(string $objective, string $trend): string
    {
        $assessments = [
            'baseline' => 'Met basic requirements and established good foundation for this objective.',
            'improvement' => 'Exceeded expectations and delivered exceptional results for this objective.',
            'slight_decline' => 'Faced some challenges but maintained acceptable performance level.',
            'strong_recovery' => 'Outstanding achievement and exceeded all targets for this objective.',
        ];
        
        return $assessments[$trend] ?? 'Consistent performance maintained for this objective.';
    }

    private function generateCompetencyAssessment(string $competency, string $trend): string
    {
        $assessments = [
            'baseline' => "Demonstrated solid {$competency} skills with room for growth.",
            'improvement' => "Significant improvement in {$competency} with excellent application.",
            'slight_decline' => "Minor challenges in {$competency} but overall competent performance.",
            'strong_recovery' => "Exceptional {$competency} demonstrated with outstanding results.",
        ];
        
        return $assessments[$trend] ?? "Consistent {$competency} performance maintained.";
    }

    private function generateSkillAssessment(string $skill, string $trend): string
    {
        $assessments = [
            'baseline' => "Developing {$skill} capabilities with good foundation established.",
            'improvement' => "Strong {$skill} demonstrated with excellent practical application.",
            'slight_decline' => "Some challenges in {$skill} but showing improvement with support.",
            'strong_recovery' => "Outstanding {$skill} with exceptional leadership impact.",
        ];
        
        return $assessments[$trend] ?? "Consistent {$skill} performance maintained.";
    }

    private function generateHROKRComment(int $achievementRate): string
    {
        if ($achievementRate >= 90) {
            return 'Exceptional OKR achievement rate. Outstanding performance and goal execution.';
        } elseif ($achievementRate >= 80) {
            return 'Strong OKR performance with good goal achievement. Minor areas for improvement identified.';
        } elseif ($achievementRate >= 70) {
            return 'Satisfactory OKR achievement with room for improvement in goal execution.';
        } else {
            return 'OKR achievement below expectations. Development plan recommended for goal setting and execution.';
        }
    }

    private function generateGoalDescription(string $goalTitle): string
    {
        return "Detailed description for {$goalTitle} including specific actions, timelines, and expected outcomes.";
    }

    private function generateSuccessCriteria(string $goalTitle): string
    {
        return "Measurable success criteria for {$goalTitle} with specific metrics and benchmarks.";
    }

    private function getRandomPriority(): string
    {
        return ['High', 'Medium', 'Low'][rand(0, 2)];
    }

    private function getRandomCategory(): string
    {
        return ['Revenue', 'Operations', 'Customer', 'Innovation', 'Team'][rand(0, 4)];
    }

    private function generateAchievementComment(bool $isAchieved, int $percentage): string
    {
        if ($isAchieved) {
            return "Successfully achieved goal with {$percentage}% completion. Exceeded expectations and delivered strong results.";
        } else {
            return "Partially achieved goal with {$percentage}% completion. Faced challenges but made significant progress.";
        }
    }

    private function generateAchievementEvidence(bool $isAchieved): string
    {
        if ($isAchieved) {
            return 'Documented results, stakeholder feedback, and measurable outcomes demonstrate successful achievement.';
        } else {
            return 'Progress documented with lessons learned and action plan for future improvement.';
        }
    }

    private function generateFinalRecommendation(string $trend): string
    {
        return match($trend) {
            'baseline' => 'Continue current development path with focus on skill enhancement.',
            'improvement' => 'Recommend for advanced opportunities and leadership development.',
            'slight_decline' => 'Provide additional support and mentoring to address performance gaps.',
            'strong_recovery' => 'Excellent candidate for promotion and increased responsibilities.',
            default => 'Maintain current performance standards with continued development.',
        };
    }
}