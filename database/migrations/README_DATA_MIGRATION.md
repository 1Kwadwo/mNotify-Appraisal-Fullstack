# Appraisal Data Migration Guide

## Overview

This document explains how to migrate existing appraisal data from the legacy format to the new Excel-based structured format.

## Migration Files

1. **Migration File**: `2025_10_28_000000_migrate_existing_appraisal_data_to_excel_format.php`
   - Database migration that transforms existing data
   - Handles KPIs, Competencies, Training Needs, and Managerial Skills

2. **Artisan Command**: `app/Console/Commands/MigrateAppraisalData.php`
   - Interactive command with dry-run capability
   - Provides detailed analysis and validation

## Usage

### 1. Analyze Current Data (Recommended First Step)

```bash
php artisan appraisal:migrate-data --dry-run
```

This will show:
- How many records need migration
- Examples of what changes would be made
- No actual changes are performed

### 2. Create Backup (Optional but Recommended)

```bash
php artisan appraisal:migrate-data --backup --dry-run
```

### 3. Run Migration

```bash
php artisan appraisal:migrate-data --force
```

Or run interactively (will prompt for confirmation):

```bash
php artisan appraisal:migrate-data
```

## What Gets Migrated

### KPIs (Key Performance Indicators)
- **Legacy Format**: `name`, `description`, `weight`, `score`, `max_score`
- **New Format**: `objective`, `key_results`, `assessment_of_performance`, `weightage`, `rating`

**Migration Logic**:
- `objective` ← `name`
- `key_results` ← `description`
- `assessment_of_performance` ← "Self-assessment: " + `description`
- `weightage` ← `weight` (normalized to total 100% per appraisal)
- `rating` ← converted from `score`/`max_score` percentage to 1-5 scale

### Competencies
- **Legacy Format**: `name`, `description`, `weight`, `score`, `max_score`
- **New Format**: `competency_name`, `assessment_of_performance`, `weightage`, `rating`

**Migration Logic**:
- `competency_name` ← `name`
- `assessment_of_performance` ← "Self-assessment: " + `description`
- `weightage` ← `weight` (normalized to total 100% per appraisal)
- `rating` ← converted from `score`/`max_score` percentage to 1-5 scale

### Training Needs
- **Legacy Format**: `weaknesses_identified`, `intervention_strategies`, `deadline`
- **New Format**: `skill_area`, `current_level`, `target_level`, `priority`, `deadline`

**Migration Logic**:
- `skill_area` ← extracted from `weaknesses_identified` (first 50 chars)
- `current_level` ← "Needs Assessment"
- `target_level` ← "Proficient"
- `priority` ← determined from keywords in `weaknesses_identified`
- `deadline` ← preserved

### Managerial Skills
- **Legacy Format**: `competency`, `assessment_of_performance`, `rating`
- **New Format**: `skill`, `description`, `self_assessment`, `weightage`, `self_rating`

**Migration Logic**:
- `skill` ← `competency`
- `description` ← "Managerial competency description"
- `self_assessment` ← `assessment_of_performance`
- `weightage` ← calculated (normalized to total 100% per appraisal)
- `self_rating` ← `rating`

## Score to Rating Conversion

Legacy scores are converted to 1-5 ratings based on percentage:

- **90-100%** → Rating 5 (Excellent)
- **80-89%** → Rating 4 (Good)
- **70-79%** → Rating 3 (Average)
- **60-69%** → Rating 2 (Below Average)
- **0-59%** → Rating 1 (Poor)

## Priority Determination

Training need priorities are determined by keywords:

- **High Priority**: "critical", "urgent", "essential"
- **Low Priority**: "minor", "optional", "nice to have"
- **Medium Priority**: Default for all others

## Weightage Normalization

All weightages are automatically normalized to total exactly 100% per appraisal:

1. If no weightages exist, items are distributed equally
2. If weightages exist but don't total 100%, they are proportionally adjusted
3. Final validation ensures all appraisals have 100% total weightage

## Validation

After migration, the system validates:

- All weightages total 100% per appraisal (within 0.01% tolerance)
- All required fields are populated
- Data integrity is maintained

## Rollback

**Important**: This migration involves data transformation and is not easily reversible. 

To rollback:
1. Restore from backup created before migration
2. Or manually revert using the down() method (not recommended for production)

## Troubleshooting

### Common Issues

1. **Weightage totals not exactly 100%**
   - Small rounding differences (e.g., 100.01%) are normal
   - The system tolerates differences within 0.01%

2. **Missing data after migration**
   - Check that original data exists in legacy fields
   - Verify appraisal_id relationships are correct

3. **Command not found**
   - Ensure Laravel 11+ auto-discovery is working
   - Try `php artisan list` to see available commands

### Manual Verification

After migration, you can verify data manually:

```sql
-- Check KPI weightage totals
SELECT appraisal_id, SUM(weightage) as total_weight 
FROM k_p_i_s 
WHERE weightage IS NOT NULL 
GROUP BY appraisal_id;

-- Check competency weightage totals  
SELECT appraisal_id, SUM(weightage) as total_weight 
FROM competencies 
WHERE weightage IS NOT NULL 
GROUP BY appraisal_id;

-- Check managerial skills weightage totals
SELECT appraisal_id, SUM(weightage) as total_weight 
FROM managerial_skills 
WHERE weightage IS NOT NULL 
GROUP BY appraisal_id;
```

## Support

If you encounter issues during migration:

1. Run with `--dry-run` first to identify problems
2. Check the validation output for specific issues
3. Ensure all database migrations are up to date
4. Verify model relationships are correct

The migration is designed to be safe and preserve all existing data while adding the new Excel format structure.