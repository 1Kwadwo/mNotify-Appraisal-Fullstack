# Enhanced Appraisal Form Structure - Design Document

## Overview

This design document outlines the technical implementation for restructuring the employee appraisal form to match a professional Excel-based format. The new design will replace the current simple form with a structured, multi-section table format that includes dynamic row management, automatic calculations, and professional styling.

## Architecture

### Component Structure
```
AppraisalForm (Main Component)
├── AppraisalHeader (Employee info, template details)
├── AppraisalSection (Reusable for Parts A, B, C, D)
│   ├── SectionHeader (Part title, progress indicator)
│   ├── EditableTable (Dynamic table with add/remove rows)
│   │   ├── TableHeader (Fixed column names)
│   │   ├── TableRow (Editable cells, validation)
│   │   └── TableFooter (Totals, add/remove buttons)
│   └── SectionSummary (Calculations, validation status)
├── ProgressTracker (Overall completion status)
└── FormActions (Save, Submit, Navigation)
```

### Data Flow
1. **Load**: Fetch appraisal data and populate sections
2. **Edit**: Real-time validation and auto-save
3. **Calculate**: Automatic weightage and score calculations
4. **Validate**: Section-level and form-level validation
5. **Save**: Persist data with audit trail
6. **Submit**: Final validation and workflow progression

## Components and Interfaces

### 1. Enhanced Database Schema

#### KPIs Table Updates
```sql
ALTER TABLE kpis ADD COLUMN key_results TEXT;
ALTER TABLE kpis ADD COLUMN assessment_of_performance TEXT;
ALTER TABLE kpis ADD COLUMN weightage DECIMAL(5,2);
ALTER TABLE kpis MODIFY COLUMN objective TEXT NOT NULL;
```

#### Competencies Table Updates
```sql
ALTER TABLE competencies ADD COLUMN competency_name VARCHAR(255);
ALTER TABLE competencies ADD COLUMN weightage DECIMAL(5,2);
ALTER TABLE competencies MODIFY COLUMN description TEXT;
```

#### Training Needs Table Updates
```sql
ALTER TABLE training_needs ADD COLUMN skill_area VARCHAR(255);
ALTER TABLE training_needs ADD COLUMN current_level VARCHAR(100);
ALTER TABLE training_needs ADD COLUMN target_level VARCHAR(100);
ALTER TABLE training_needs ADD COLUMN priority ENUM('High', 'Medium', 'Low');
```

#### New Managerial Skills Table
```sql
CREATE TABLE managerial_skills (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appraisal_id BIGINT UNSIGNED NOT NULL,
    skill VARCHAR(255) NOT NULL,
    description TEXT,
    self_assessment TEXT,
    self_rating INT CHECK (self_rating BETWEEN 1 AND 5),
    manager_rating INT CHECK (manager_rating BETWEEN 1 AND 5),
    weightage DECIMAL(5,2),
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (appraisal_id) REFERENCES appraisals(id) ON DELETE CASCADE
);
```

### 2. AppraisalForm Component (Livewire)

#### Properties
```php
public $appraisal;
public $currentSection = 'part-a';
public $kpis = [];
public $competencies = [];
public $trainingNeeds = [];
public $managerialSkills = [];
public $validationErrors = [];
public $autoSaveStatus = 'saved';
```

#### Key Methods
```php
public function addRow($section)
public function removeRow($section, $index)
public function updateCell($section, $rowIndex, $field, $value)
public function calculateSectionTotal($section)
public function validateSection($section)
public function autoSave()
public function submitAppraisal()
```

### 3. EditableTable Component

#### Structure
- Dynamic table with configurable columns
- Inline editing with real-time validation
- Add/remove row functionality
- Automatic calculations
- Progress indicators

#### Column Configurations

**Part A: Key Performance Indicators**
```php
$columns = [
    'objective' => ['type' => 'textarea', 'required' => true],
    'key_results' => ['type' => 'textarea', 'required' => true],
    'assessment_of_performance' => ['type' => 'textarea', 'required' => true],
    'weightage' => ['type' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.1],
    'self_rating' => ['type' => 'select', 'options' => [1,2,3,4,5]]
];
```

**Part B: Competencies**
```php
$columns = [
    'competency_name' => ['type' => 'text', 'required' => true],
    'description' => ['type' => 'textarea', 'required' => true],
    'self_assessment' => ['type' => 'textarea', 'required' => true],
    'weightage' => ['type' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.1],
    'self_rating' => ['type' => 'select', 'options' => [1,2,3,4,5]]
];
```

## Data Models

### Enhanced KPI Model
```php
class KPI extends Model
{
    protected $fillable = [
        'appraisal_id', 'name', 'objective', 'key_results',
        'assessment_of_performance', 'self_rating', 'manager_rating',
        'weightage', 'weight'
    ];
    
    public function getWeightedScoreAttribute()
    {
        return ($this->self_rating * $this->weightage) / 100;
    }
}
```

### Enhanced Competency Model
```php
class Competency extends Model
{
    protected $fillable = [
        'appraisal_id', 'competency_name', 'description',
        'self_assessment', 'self_rating', 'manager_rating',
        'weightage', 'weight'
    ];
}
```

### New ManagerialSkill Model
```php
class ManagerialSkill extends Model
{
    protected $fillable = [
        'appraisal_id', 'skill', 'description', 'self_assessment',
        'self_rating', 'manager_rating', 'weightage'
    ];
}
```

## Error Handling

### Validation Rules
1. **Weightage Validation**: Each section must total exactly 100%
2. **Rating Validation**: All ratings must be between 1-5
3. **Required Fields**: Objective, Key Results, Assessment fields mandatory
4. **Data Types**: Numeric validation for weightage and ratings
5. **Row Limits**: Minimum 1, maximum 10 rows per section

### Error Display
- Inline field validation with red borders
- Section-level error summaries
- Toast notifications for save/submit actions
- Progress indicators showing completion status

## Testing Strategy

### Unit Tests
- Model validation and calculations
- Component method testing
- Database relationship integrity
- Weightage calculation accuracy

### Integration Tests
- Form submission workflow
- Auto-save functionality
- Section navigation
- Manager/HR review integration

### User Acceptance Tests
- Complete appraisal workflow
- Dynamic row management
- Calculation accuracy
- Cross-browser compatibility
- Mobile responsiveness

## Implementation Phases

### Phase 1: Database Schema Updates
- Create migration files
- Update existing tables
- Create new managerial_skills table
- Seed test data

### Phase 2: Backend Models and Logic
- Update existing models
- Create ManagerialSkill model
- Implement calculation methods
- Add validation rules

### Phase 3: Frontend Components
- Create EditableTable component
- Update AppraisalForm component
- Implement dynamic row management
- Add real-time calculations

### Phase 4: Styling and UX
- Professional table styling
- Progress indicators
- Responsive design
- mNotify branding integration

### Phase 5: Integration and Testing
- Manager/HR review updates
- End-to-end testing
- Performance optimization
- Bug fixes and refinements