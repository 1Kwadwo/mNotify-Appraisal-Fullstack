# Design Document

## Overview

This design implements a dynamic manager assignment system that replaces hardcoded test data with real-time database queries and shifts appraisal workflow determination from employee role-based to manager role-based logic. The solution ensures proper organizational hierarchy management and streamlined approval processes.

## Architecture

### Component Structure
```
HRUserManager (Livewire Component)
├── Manager Selection Logic
├── Workflow Determination Service
└── Database Query Optimization

AppraisalForm (Livewire Component)
├── Manager-Based Workflow Logic
└── Dynamic Status Assignment

NotificationService
├── Manager-Aware Routing
└── Workflow-Specific Notifications
```

### Data Flow
1. **Manager Loading**: Real-time query of users with manager/CEO roles
2. **Assignment**: Employee gets assigned to specific manager
3. **Workflow Determination**: At appraisal submission, check assigned manager's role
4. **Routing**: Direct appraisal to appropriate workflow path

## Components and Interfaces

### 1. Enhanced HRUserManager Component

#### Manager Loading Method
```php
public function getAvailableManagers()
{
    return User::whereIn('role', ['manager', 'ceo'])
        ->where('id', '!=', $this->editingUserId) // Prevent self-assignment
        ->orderBy('name')
        ->get()
        ->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'department' => $user->department,
                'display_name' => "{$user->name} ({$user->role})"
            ];
        });
}
```

#### Validation Enhancement
```php
protected function validateManagerAssignment()
{
    // Prevent circular reporting relationships
    // Ensure manager has appropriate role
    // Validate department alignment if required
}
```

### 2. Workflow Determination Service

#### New Service Class: `AppraisalWorkflowService`
```php
class AppraisalWorkflowService
{
    public static function determineWorkflowStatus(User $employee): string
    {
        $manager = $employee->manager;
        
        if (!$manager) {
            return 'ceo_review'; // No manager = direct to CEO
        }
        
        return match($manager->role) {
            'manager' => 'submitted', // Standard workflow: Employee → Manager → CEO → HR
            'ceo' => 'ceo_review',    // CEO workflow: Employee → CEO → HR
            default => 'submitted'    // Fallback to standard
        };
    }
    
    public static function getWorkflowMessage(User $employee): string
    {
        $manager = $employee->manager;
        
        if (!$manager) {
            return 'Appraisal submitted successfully! It has been sent directly to the CEO for review.';
        }
        
        return match($manager->role) {
            'manager' => "Appraisal submitted successfully! Your manager {$manager->name} will be notified for review.",
            'ceo' => "Appraisal submitted successfully! It has been sent directly to the CEO ({$manager->name}) for review.",
            default => 'Appraisal submitted successfully! Your manager will be notified for review.'
        };
    }
}
```

### 3. Enhanced AppraisalForm Component

#### Updated Submission Logic
```php
public function submitAppraisal()
{
    // ... existing validation logic ...
    
    // NEW: Determine workflow based on assigned manager's role
    $user = $this->appraisal->user;
    $workflowStatus = AppraisalWorkflowService::determineWorkflowStatus($user);
    $message = AppraisalWorkflowService::getWorkflowMessage($user);
    
    // Special handling for HR users (override manager-based logic)
    if ($user->isHR()) {
        $workflowStatus = 'ceo_final_review';
        $message = 'Appraisal submitted successfully! It has been sent directly to the CEO for final approval.';
    }
    
    $this->appraisal->update([
        'status' => $workflowStatus,
        'submitted_at' => now(),
        'is_editable_by_employee' => false
    ]);
    
    // ... rest of submission logic ...
}
```

### 4. Enhanced NotificationService

#### Manager-Aware Notification Routing
```php
public static function sendManagerReminder(Appraisal $appraisal)
{
    // Use the employee's assigned manager, not appraisal manager_id
    $manager = $appraisal->user->manager;
    
    if (!$manager) {
        // No assigned manager, escalate to CEO
        return static::sendCEOReminder($appraisal);
    }
    
    return Notification::sendReminder(
        $manager->id,
        'Team Member Review Required',
        "Please review {$appraisal->user->name}'s performance appraisal. They are waiting for your evaluation to proceed.",
        route('appraisals.show', $appraisal->id)
    );
}
```

## Data Models

### User Model Enhancement
```php
// Add helper method to check if user can be a manager
public function canBeManager(): bool
{
    return in_array($this->role, ['manager', 'ceo']);
}

// Add method to get all manageable employees
public function getManageableEmployees()
{
    return User::where('manager_id', $this->id)->get();
}
```

### Appraisal Model Enhancement
```php
// Add method to get workflow path
public function getWorkflowPath(): array
{
    $user = $this->user;
    $manager = $user->manager;
    
    if ($user->isHR()) {
        return ['employee', 'ceo_final'];
    }
    
    if (!$manager || $manager->isCEO()) {
        return ['employee', 'ceo', 'hr'];
    }
    
    return ['employee', 'manager', 'ceo', 'hr'];
}
```

## Error Handling

### Validation Rules
1. **Circular Reference Prevention**: Ensure manager cannot report to themselves or their subordinates
2. **Role Validation**: Only users with 'manager' or 'ceo' roles can be assigned as managers
3. **Department Alignment**: Optional validation for same-department reporting (configurable)
4. **Active Status**: Only active users can be assigned as managers

### Error Scenarios
- **No Available Managers**: Show "No Manager" option and allow CEO-direct workflow
- **Manager Role Change**: Gracefully handle when a manager's role changes
- **Manager Deletion**: Reassign employees or set to "No Manager"
- **Circular Assignment**: Prevent and show clear error message

## Testing Strategy

### Unit Tests
- `AppraisalWorkflowService::determineWorkflowStatus()` with various manager scenarios
- Manager dropdown population logic
- Circular reference prevention
- Workflow message generation

### Integration Tests
- Complete appraisal submission flow with different manager types
- Manager assignment changes and their effect on workflows
- Notification routing based on manager roles
- Employee creation with manager assignment

### Edge Cases
- Employee with no manager
- Manager role changes mid-appraisal
- Manager becomes inactive
- Multiple CEO scenario
- Department-based manager restrictions

## Performance Considerations

### Database Optimization
- Index on `users.manager_id` for efficient hierarchy queries
- Cache manager lists for dropdown population
- Eager load manager relationships in user queries

### Query Optimization
```sql
-- Efficient manager loading query
SELECT id, name, role, department 
FROM users 
WHERE role IN ('manager', 'ceo') 
AND active = 1 
ORDER BY name;

-- Prevent N+1 queries when loading employees with managers
SELECT * FROM users WHERE id IN (employee_ids) WITH manager;
```

### Caching Strategy
- Cache available managers list (5-minute TTL)
- Invalidate cache when manager roles change
- Use Redis for high-traffic scenarios

## Security Considerations

### Access Control
- Only HR users can modify manager assignments
- Managers can only view their direct reports
- Prevent privilege escalation through manager assignment

### Data Validation
- Sanitize all manager assignment inputs
- Validate manager exists and has appropriate role
- Audit log all manager assignment changes

### Privacy
- Respect organizational hierarchy in data access
- Ensure managers only see appropriate employee data
- Log access to sensitive employee information