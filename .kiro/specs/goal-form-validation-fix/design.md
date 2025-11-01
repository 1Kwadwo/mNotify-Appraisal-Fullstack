# Design Document

## Overview

This design addresses the database constraint violation in the Employee Goal Form by implementing a two-tier validation approach: relaxed validation for drafts and strict validation for final submissions. The solution involves both database schema modifications and application logic updates to handle nullable target dates appropriately.

## Architecture

### Current Architecture Issues
- Database schema enforces NOT NULL constraint on target_date
- Application logic attempts to save null values during draft operations
- No distinction between draft and submission validation rules

### Proposed Architecture
- Modified database schema allowing nullable target_date for drafts
- Enhanced validation service with context-aware rules
- Improved UI feedback system for different validation states

## Components and Interfaces

### 1. Database Schema Updates

**Migration: make_target_date_nullable_in_goal_items**
```php
// New migration to modify existing constraint
Schema::table('goal_items', function (Blueprint $table) {
    $table->date('target_date')->nullable()->change();
});
```

### 2. Enhanced Validation Service

**GoalItemValidationService**
```php
class GoalItemValidationService
{
    public function getDraftRules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'priority' => 'required|in:High,Medium,Low',
            'category' => 'required|in:Performance,Development,Innovation,Leadership,Other',
            'target_date' => 'nullable|date|after:today',
            // Other fields optional for drafts
        ];
    }
    
    public function getSubmissionRules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'success_criteria' => 'required|string|max:1000',
            'priority' => 'required|in:High,Medium,Low',
            'target_date' => 'required|date|after:today',
            'category' => 'required|in:Performance,Development,Innovation,Leadership,Other',
            'weightage' => 'required|numeric|min:0|max:100',
        ];
    }
}
```

### 3. Updated EmployeeGoalForm Component

**Key Changes:**
- Separate validation methods for draft vs submission
- Enhanced error handling and user feedback
- Improved data sanitization before database operations

**Methods:**
- `validateForDraft()`: Applies minimal validation rules
- `validateForSubmission()`: Applies complete validation rules
- `sanitizeGoalItemData()`: Ensures data consistency before save
- `handleValidationErrors()`: Provides context-specific error messages

### 4. UI Enhancements

**Form Field Indicators:**
- Visual distinction between required and optional fields in draft mode
- Dynamic validation feedback based on current mode (draft/submission)
- Clear messaging about what's needed for final submission

## Data Models

### GoalItem Model Updates

**Enhanced Attributes:**
```php
protected $fillable = [
    'employee_goal_id',
    'title',
    'description',
    'success_criteria', 
    'priority',
    'target_date', // Now nullable
    'category',
    'weightage',
];

protected $casts = [
    'target_date' => 'date',
    'weightage' => 'decimal:2',
];
```

**New Methods:**
```php
public function hasRequiredFieldsForSubmission(): bool
{
    return !empty($this->title) && 
           !empty($this->description) && 
           !empty($this->success_criteria) && 
           !is_null($this->target_date) &&
           $this->weightage > 0;
}

public function isDraftReady(): bool
{
    return !empty($this->title);
}
```

## Error Handling

### Database Constraint Handling
- Graceful handling of existing NOT NULL constraints during migration
- Rollback strategy if migration fails
- Data integrity checks post-migration

### Application Error Handling
- Specific error messages for draft vs submission validation failures
- User-friendly error display with actionable guidance
- Preservation of user input during validation failures

### Validation Error Categories
1. **Draft Validation Errors**: Minimal requirements not met
2. **Submission Validation Errors**: Complete requirements not met
3. **Business Logic Errors**: Weightage totals, date logic, etc.
4. **Database Errors**: Constraint violations, connection issues

## Testing Strategy

### Unit Tests
- GoalItemValidationService rule testing
- GoalItem model method testing
- Data sanitization function testing

### Integration Tests
- Draft save workflow testing
- Submission workflow testing
- Migration rollback testing

### Feature Tests
- End-to-end goal creation and submission
- Error handling scenarios
- UI feedback validation

### Database Tests
- Schema migration verification
- Data integrity after migration
- Constraint behavior validation

## Migration Strategy

### Phase 1: Database Schema Update
1. Create migration to make target_date nullable
2. Test migration on development environment
3. Verify existing data integrity

### Phase 2: Application Logic Updates
1. Update EmployeeGoalForm validation logic
2. Implement GoalItemValidationService
3. Update GoalItem model methods

### Phase 3: UI Enhancements
1. Update form validation feedback
2. Implement draft/submission mode indicators
3. Enhance error message display

### Phase 4: Testing and Deployment
1. Run comprehensive test suite
2. Deploy to staging environment
3. Conduct user acceptance testing
4. Deploy to production with monitoring