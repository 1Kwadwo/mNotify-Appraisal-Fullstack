# Enhanced Appraisal Form Structure - Implementation Plan

- [x] 1. Database Schema Updates and Migrations
  - Create migration to add new columns to existing tables (kpis, competencies, training_needs)
  - Create new managerial_skills table with proper relationships
  - Update model fillable arrays and relationships
  - _Requirements: 1.1, 2.1, 3.1, 3.4_

- [ ] 2. Enhanced Model Classes and Calculations
  - [x] 2.1 Update KPI model with new fields and weighted score calculations
    - Add key_results, assessment_of_performance, weightage fields
    - Implement getWeightedScoreAttribute method
    - Add validation rules for new fields
    - _Requirements: 1.1, 4.1, 4.4_
  
  - [x] 2.2 Update Competency model with enhanced structure
    - Add competency_name, weightage fields
    - Update fillable array and validation rules
    - Implement weighted score calculations
    - _Requirements: 3.2, 4.1, 4.4_
  
  - [x] 2.3 Create ManagerialSkill model for Part D
    - Define model with skill, description, self_assessment, weightage fields
    - Add relationship to Appraisal model
    - Implement validation and calculation methods
    - _Requirements: 3.4, 4.1, 4.4_
  
  - [x] 2.4 Update TrainingNeed model structure
    - Add skill_area, current_level, target_level, priority fields
    - Update model relationships and validation
    - _Requirements: 3.3_

- [ ] 3. Core EditableTable Component
  - [x] 3.1 Create base EditableTable Livewire component
    - Implement dynamic table structure with configurable columns
    - Add inline editing functionality for text, textarea, number, and select fields
    - Create add/remove row methods with proper validation
    - _Requirements: 2.1, 2.2, 5.1, 5.2_
  
  - [x] 3.2 Implement real-time validation and calculations
    - Add weightage total calculation and 100% validation
    - Implement inline error display for invalid data
    - Create auto-save functionality with 30-second intervals
    - _Requirements: 4.1, 4.2, 4.3, 5.4_
  
  - [x] 3.3 Add professional table styling and UX
    - Create Excel-like table appearance with alternating row colors
    - Add progress indicators and completion status
    - Implement responsive design for desktop and tablet
    - Apply mNotify branding and color scheme
    - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5_

- [ ] 4. Enhanced AppraisalForm Component
  - [x] 4.1 Update main AppraisalForm component structure
    - Integrate EditableTable components for all four sections
    - Implement section navigation and progress tracking
    - Add form-level validation and submission logic
    - _Requirements: 1.1, 3.1, 3.2, 3.3, 3.4_
  
  - [ ] 4.2 Implement section-specific configurations
    - Configure Part A: KPI columns (Objective, Key Results, Assessment, Weightage, Rating)
    - Configure Part B: Competency columns (Competency, Description, Assessment, Weightage, Rating)
    - Configure Part C: Training columns (Skill Area, Current Level, Target Level, Priority, Deadline)
    - Configure Part D: Managerial Skills columns (conditional display for managers)
    - _Requirements: 1.1, 3.1, 3.2, 3.3, 3.4_
  
  - [ ] 4.3 Add comprehensive form validation and error handling
    - Implement section-level validation with error summaries
    - Add required field highlighting and validation messages
    - Create overall form completion validation before submission
    - _Requirements: 5.1, 5.2, 5.3_

- [ ] 5. Manager and HR Review Integration
  - [ ] 5.1 Update ManagerReviewForm component
    - Display employee data in read-only structured format
    - Add manager rating columns alongside employee self-ratings
    - Implement weighted score calculations for manager reviews
    - _Requirements: 7.1, 7.2, 7.4_
  
  - [ ] 5.2 Update HRReviewForm component
    - Show both employee and manager structured data
    - Add HR final review capabilities with score calculations
    - Maintain audit trail of all review changes
    - _Requirements: 7.3, 7.4, 7.5_

- [ ] 6. Frontend Views and Templates
  - [ ] 6.1 Create enhanced appraisal form blade template
    - Design professional multi-section layout
    - Integrate EditableTable components for each section
    - Add section headers, progress indicators, and navigation
    - _Requirements: 6.1, 6.2, 6.3_
  
  - [ ] 6.2 Create EditableTable blade component template
    - Build responsive table structure with dynamic rows
    - Implement inline editing interface elements
    - Add add/remove row buttons and validation displays
    - _Requirements: 2.1, 2.2, 5.1, 6.5_

- [ ] 7. Data Migration and Testing
  - [ ] 7.1 Create data migration script for existing appraisals
    - Migrate existing KPI and competency data to new structure
    - Populate default weightage values for existing records
    - Ensure data integrity during migration process
    - _Requirements: 1.1, 3.1, 3.2_
  
  - [ ]* 7.2 Write comprehensive unit tests
    - Test model validation and calculation methods
    - Test component add/remove row functionality
    - Test weightage calculation and validation logic
    - _Requirements: 4.1, 4.2, 4.3_
  
  - [ ]* 7.3 Create integration tests for form workflow
    - Test complete appraisal submission process
    - Test manager and HR review integration
    - Test auto-save and data persistence
    - _Requirements: 5.4, 7.1, 7.2, 7.3_

- [ ] 8. Performance Optimization and Polish
  - [ ] 8.1 Optimize component performance
    - Implement efficient re-rendering for large tables
    - Add loading states and progress indicators
    - Optimize auto-save to prevent excessive database calls
    - _Requirements: 5.4, 6.2_
  
  - [ ] 8.2 Final styling and user experience improvements
    - Fine-tune table styling to match Excel appearance exactly
    - Add smooth animations for row add/remove operations
    - Implement keyboard navigation and accessibility features
    - _Requirements: 6.1, 6.2, 6.5_