<?php

namespace App\Services;

class AppraisalSectionConfigService
{
    public static function getKpiColumns(): array
    {
        return [
            [
                'key' => 'objective', 
                'label' => 'Objective', 
                'type' => 'textarea',
                'required' => true,
                'validation' => 'required|string|max:1000',
                'placeholder' => 'Enter your strategic objective...'
            ],
            [
                'key' => 'key_results', 
                'label' => 'Key Results', 
                'type' => 'textarea',
                'required' => true,
                'validation' => 'required|string|max:1000',
                'placeholder' => 'Define measurable key results...'
            ],
            [
                'key' => 'assessment_of_performance', 
                'label' => 'Assessment of Performance', 
                'type' => 'textarea',
                'required' => true,
                'validation' => 'required|string|max:1000',
                'placeholder' => 'Assess your performance against this objective...'
            ],
            [
                'key' => 'weightage', 
                'label' => 'Weightage (%)', 
                'type' => 'number',
                'required' => true,
                'validation' => 'required|numeric|min:0|max:100',
                'min' => 0,
                'max' => 100,
                'step' => 0.1,
                'placeholder' => '0.0'
            ],
            [
                'key' => 'rating', 
                'label' => 'Self Rating (1-5)', 
                'type' => 'select',
                'required' => true,
                'validation' => 'required|integer|min:1|max:5',
                'options' => [
                    1 => '1 - Poor',
                    2 => '2 - Below Average', 
                    3 => '3 - Average',
                    4 => '4 - Good',
                    5 => '5 - Excellent'
                ],
                'placeholder' => 'Select rating...'
            ],
        ];
    }

    public static function getCompetencyColumns(): array
    {
        return [
            [
                'key' => 'competency_name', 
                'label' => 'Competency', 
                'type' => 'text',
                'required' => true,
                'validation' => 'required|string|max:255',
                'placeholder' => 'Enter competency name...'
            ],
            [
                'key' => 'description', 
                'label' => 'Description', 
                'type' => 'textarea',
                'required' => true,
                'validation' => 'required|string|max:1000',
                'placeholder' => 'Describe this competency...'
            ],
            [
                'key' => 'self_assessment', 
                'label' => 'Self Assessment', 
                'type' => 'textarea',
                'required' => true,
                'validation' => 'required|string|max:1000',
                'placeholder' => 'Assess your competency level...'
            ],
            [
                'key' => 'weightage', 
                'label' => 'Weightage (%)', 
                'type' => 'number',
                'required' => true,
                'validation' => 'required|numeric|min:0|max:100',
                'min' => 0,
                'max' => 100,
                'step' => 0.1,
                'placeholder' => '0.0'
            ],
            [
                'key' => 'rating', 
                'label' => 'Self Rating (1-5)', 
                'type' => 'select',
                'required' => true,
                'validation' => 'required|integer|min:1|max:5',
                'options' => [
                    1 => '1 - Poor',
                    2 => '2 - Below Average', 
                    3 => '3 - Average',
                    4 => '4 - Good',
                    5 => '5 - Excellent'
                ],
                'placeholder' => 'Select rating...'
            ],
        ];
    }

    public static function getTrainingColumns(): array
    {
        return [
            [
                'key' => 'skill_area', 
                'label' => 'Skill Area', 
                'type' => 'text',
                'required' => true,
                'validation' => 'required|string|max:255',
                'placeholder' => 'Enter skill area for development...'
            ],
            [
                'key' => 'current_level', 
                'label' => 'Current Level', 
                'type' => 'select',
                'required' => true,
                'validation' => 'required|string',
                'options' => [
                    'Beginner' => 'Beginner',
                    'Intermediate' => 'Intermediate',
                    'Advanced' => 'Advanced',
                    'Expert' => 'Expert'
                ],
                'placeholder' => 'Select current level...'
            ],
            [
                'key' => 'target_level', 
                'label' => 'Target Level', 
                'type' => 'select',
                'required' => true,
                'validation' => 'required|string',
                'options' => [
                    'Beginner' => 'Beginner',
                    'Intermediate' => 'Intermediate',
                    'Advanced' => 'Advanced',
                    'Expert' => 'Expert'
                ],
                'placeholder' => 'Select target level...'
            ],
            [
                'key' => 'priority', 
                'label' => 'Priority', 
                'type' => 'select',
                'required' => true,
                'validation' => 'required|in:Low,Medium,High',
                'options' => [
                    'High' => 'High',
                    'Medium' => 'Medium',
                    'Low' => 'Low'
                ],
                'placeholder' => 'Select priority...'
            ],
            [
                'key' => 'deadline', 
                'label' => 'Deadline', 
                'type' => 'date',
                'required' => false,
                'validation' => 'nullable|date|after:today',
                'placeholder' => 'Select target completion date...'
            ],
        ];
    }

    public static function getManagerialColumns(): array
    {
        return [
            [
                'key' => 'skill', 
                'label' => 'Managerial Skill', 
                'type' => 'text',
                'required' => true,
                'validation' => 'required|string|max:255',
                'placeholder' => 'Enter managerial skill...'
            ],
            [
                'key' => 'description', 
                'label' => 'Description', 
                'type' => 'textarea',
                'required' => true,
                'validation' => 'required|string|max:1000',
                'placeholder' => 'Describe this managerial skill...'
            ],
            [
                'key' => 'self_assessment', 
                'label' => 'Self Assessment', 
                'type' => 'textarea',
                'required' => true,
                'validation' => 'required|string|max:1000',
                'placeholder' => 'Assess your managerial skill level...'
            ],
            [
                'key' => 'weightage', 
                'label' => 'Weightage (%)', 
                'type' => 'number',
                'required' => true,
                'validation' => 'required|numeric|min:0|max:100',
                'min' => 0,
                'max' => 100,
                'step' => 0.1,
                'placeholder' => '0.0'
            ],
            [
                'key' => 'rating', 
                'label' => 'Self Rating (1-5)', 
                'type' => 'select',
                'required' => true,
                'validation' => 'required|integer|min:1|max:5',
                'options' => [
                    1 => '1 - Poor',
                    2 => '2 - Below Average', 
                    3 => '3 - Average',
                    4 => '4 - Good',
                    5 => '5 - Excellent'
                ],
                'placeholder' => 'Select rating...'
            ],
        ];
    }

    public static function getSectionConfig(string $sectionType, array $data, bool $isManager = false): ?array
    {
        switch ($sectionType) {
            case 'kpi':
            case 'part-a':
                return [
                    'title' => 'PART A: OKR (OBJECTIVES & KEY RESULTS)',
                    'columns' => self::getKpiColumns(),
                    'data' => $data,
                    'weightage_required' => true,
                    'description' => 'Define your strategic objectives and assess your achievement against measurable key results.'
                ];
            case 'competency':
            case 'part-b':
                return [
                    'title' => 'PART B: COMPETENCIES',
                    'columns' => self::getCompetencyColumns(),
                    'data' => $data,
                    'weightage_required' => true,
                    'description' => 'Evaluate your competencies and skills relevant to your role.'
                ];
            case 'training':
            case 'part-c':
                return [
                    'title' => 'PART C: TRAINING & DEVELOPMENT NEEDS',
                    'columns' => self::getTrainingColumns(),
                    'data' => $data,
                    'weightage_required' => false,
                    'description' => 'Identify areas for professional development and skill enhancement.'
                ];
            case 'managerial':
            case 'part-d':
                return [
                    'title' => 'PART D: MANAGERIAL SKILLS',
                    'columns' => self::getManagerialColumns(),
                    'data' => $data,
                    'weightage_required' => true,
                    'description' => 'Assess your managerial and leadership capabilities.',
                    'conditional' => $isManager
                ];
            default:
                return null;
        }
    }

    public static function getSectionKeyField(string $sectionType): string
    {
        return match($sectionType) {
            'kpi', 'part-a' => 'objective',
            'competency', 'part-b' => 'competency_name',
            'training', 'part-c' => 'skill_area',
            'managerial', 'part-d' => 'skill',
            default => 'name'
        };
    }
}