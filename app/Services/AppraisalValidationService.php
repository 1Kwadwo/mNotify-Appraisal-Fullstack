<?php

namespace App\Services;

class AppraisalValidationService
{
    public static function validateSectionData(string $sectionType, array $data): array
    {
        $config = AppraisalSectionConfigService::getSectionConfig($sectionType, $data);
        if (!$config) return [];

        $errors = [];
        $columns = $config['columns'];

        foreach ($data as $rowIndex => $row) {
            foreach ($columns as $column) {
                $key = $column['key'];
                $value = $row[$key] ?? '';

                // Check required fields
                if ($column['required'] && empty($value)) {
                    $errors[] = "Row " . ($rowIndex + 1) . ": {$column['label']} is required";
                }

                // Type-specific validation
                if (!empty($value)) {
                    switch ($column['type']) {
                        case 'number':
                            if (!is_numeric($value)) {
                                $errors[] = "Row " . ($rowIndex + 1) . ": {$column['label']} must be a number";
                            } elseif (isset($column['min']) && $value < $column['min']) {
                                $errors[] = "Row " . ($rowIndex + 1) . ": {$column['label']} must be at least {$column['min']}";
                            } elseif (isset($column['max']) && $value > $column['max']) {
                                $errors[] = "Row " . ($rowIndex + 1) . ": {$column['label']} must not exceed {$column['max']}";
                            }
                            break;
                        case 'select':
                            if (isset($column['options']) && !in_array($value, array_keys($column['options']))) {
                                $errors[] = "Row " . ($rowIndex + 1) . ": {$column['label']} has an invalid value";
                            }
                            break;
                        case 'date':
                            if (!strtotime($value)) {
                                $errors[] = "Row " . ($rowIndex + 1) . ": {$column['label']} must be a valid date";
                            }
                            break;
                    }
                }
            }
        }

        return $errors;
    }

    public static function validateSection(string $sectionType, array $data, bool $isManager = false): array
    {
        $config = AppraisalSectionConfigService::getSectionConfig($sectionType, $data, $isManager);
        if (!$config) return [];

        $errors = [];
        $sectionName = $config['title'];
        $keyField = AppraisalSectionConfigService::getSectionKeyField($sectionType);
        
        // Check if section has any data
        $hasData = count(array_filter($data, fn($row) => !empty($row[$keyField]))) > 0;
        
        if (!$hasData) {
            $errors[] = "At least one entry is required in {$sectionName}";
        } else {
            // Validate individual fields
            $fieldErrors = self::validateSectionData($sectionType, $data);
            $errors = array_merge($errors, $fieldErrors);

            // Check weightages for sections that require them
            if ($config['weightage_required']) {
                $filteredData = array_filter($data, fn($row) => !empty($row[$keyField]));
                $weightages = array_column($filteredData, 'weightage');
                $total = array_sum(array_map(fn($w) => is_numeric($w) ? (float)$w : 0, $weightages));
                
                if (abs($total - 100) > 0.01) {
                    $errors[] = "Weightages must total 100% (currently {$total}%)";
                }
            }
        }
        
        return $errors;
    }

    public static function validateAllSections(array $kpiData, array $competencyData, array $trainingData, array $managerialData = [], bool $isManager = false): array
    {
        $allErrors = [];

        // Validate KPI section
        $kpiErrors = self::validateSection('kpi', $kpiData, $isManager);
        if (!empty($kpiErrors)) {
            $allErrors['PART A: KEY PERFORMANCE INDICATORS'] = $kpiErrors;
        }

        // Validate Competency section
        $competencyErrors = self::validateSection('competency', $competencyData, $isManager);
        if (!empty($competencyErrors)) {
            $allErrors['PART B: COMPETENCIES'] = $competencyErrors;
        }

        // Validate Training section
        $trainingErrors = self::validateSection('training', $trainingData, $isManager);
        if (!empty($trainingErrors)) {
            $allErrors['PART C: TRAINING & DEVELOPMENT NEEDS'] = $trainingErrors;
        }

        // Validate Managerial section (if manager)
        if ($isManager && !empty($managerialData)) {
            $managerialErrors = self::validateSection('managerial', $managerialData, $isManager);
            if (!empty($managerialErrors)) {
                $allErrors['PART D: MANAGERIAL SKILLS'] = $managerialErrors;
            }
        }

        return $allErrors;
    }
}