# Requirements Document

## Introduction

This specification addresses a critical database constraint violation in the Employee Goal Form system where users encounter a NOT NULL constraint failure when saving goal items with empty target dates. The system currently allows draft saves with null target dates, but the database schema requires target_date to be non-null, causing application crashes.

## Glossary

- **Goal_Form_System**: The employee goal setting and management interface
- **Goal_Item**: Individual goal entries within an employee's goal submission
- **Draft_Mode**: Partial goal saving functionality allowing incomplete data
- **Target_Date**: The date field specifying when a goal should be achieved
- **Database_Schema**: The SQLite database structure defining table constraints

## Requirements

### Requirement 1

**User Story:** As an employee, I want to save incomplete goal drafts without encountering database errors, so that I can work on my goals progressively without losing data.

#### Acceptance Criteria

1. WHEN an employee saves a goal draft with empty target_date, THE Goal_Form_System SHALL store a default future date instead of null
2. WHEN an employee saves a goal draft with partial information, THE Goal_Form_System SHALL validate only required database constraints
3. IF a target_date field is empty during draft save, THEN THE Goal_Form_System SHALL set a default date of 30 days from current date
4. WHERE draft mode is active, THE Goal_Form_System SHALL allow saving with minimal validation
5. WHEN final submission occurs, THE Goal_Form_System SHALL enforce full validation rules including user-specified target dates

### Requirement 2

**User Story:** As a system administrator, I want the database schema to be consistent with application logic, so that constraint violations do not occur during normal operations.

#### Acceptance Criteria

1. THE Database_Schema SHALL allow nullable target_date fields for draft goal items
2. WHEN migrating existing data, THE Goal_Form_System SHALL preserve all existing target_date values
3. THE Database_Schema SHALL maintain referential integrity for all goal item relationships
4. WHERE target_date is null in drafts, THE Goal_Form_System SHALL display appropriate placeholder text in the UI
5. WHEN upgrading the schema, THE Goal_Form_System SHALL handle existing non-null constraints gracefully

### Requirement 3

**User Story:** As an employee, I want clear feedback about validation requirements, so that I understand what information is needed for draft versus final submission.

#### Acceptance Criteria

1. WHEN saving a draft, THE Goal_Form_System SHALL display success message indicating draft status
2. WHEN attempting final submission with missing target dates, THE Goal_Form_System SHALL show specific validation errors
3. THE Goal_Form_System SHALL distinguish between draft validation and submission validation in error messages
4. WHERE target_date is required for submission, THE Goal_Form_System SHALL highlight this field clearly
5. WHEN validation fails, THE Goal_Form_System SHALL preserve user input and show actionable error messages