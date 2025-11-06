# Implementation Plan

- [x] 1. Create AppraisalWorkflowService for manager-based workflow determination
  - Create new service class with workflow determination logic
  - Implement methods to determine status based on manager role
  - Add workflow message generation based on manager type
  - _Requirements: 2.1, 2.2, 2.3, 2.4_

- [x] 2. Update HRUserManager component for dynamic manager loading
  - [x] 2.1 Replace hardcoded manager list with dynamic database query
    - Modify getManagers() method to query real users only
    - Filter users by 'manager' and 'ceo' roles
    - Exclude test/demo users from results
    - _Requirements: 1.1, 1.2_

  - [x] 2.2 Enhance manager dropdown display format
    - Update display format to show "Name (role)"
    - Add department information where relevant
    - Handle empty manager list scenario
    - _Requirements: 1.3, 1.4_

  - [x] 2.3 Add manager assignment validation
    - Implement circular reference prevention logic
    - Validate manager role requirements
    - Add proper error handling and messages
    - _Requirements: 3.5_

- [x] 3. Update AppraisalForm component for manager-based workflow
  - [x] 3.1 Integrate AppraisalWorkflowService into submission logic
    - Replace employee role-based workflow with manager-based logic
    - Use AppraisalWorkflowService to determine status and messages
    - Maintain special handling for HR users
    - _Requirements: 2.1, 2.2, 2.3, 2.4_

  - [x] 3.2 Update workflow status determination
    - Remove hardcoded workflow logic based on employee role
    - Implement dynamic status assignment based on assigned manager
    - Handle edge cases for employees with no manager
    - _Requirements: 2.1, 2.2, 2.3_

- [x] 4. Enhance NotificationService for manager-aware routing
  - [x] 4.1 Update manager notification logic
    - Modify sendManagerReminder to use employee's assigned manager
    - Handle cases where employee has no assigned manager
    - Ensure proper escalation to CEO when needed
    - _Requirements: 2.1, 2.2_

  - [x] 4.2 Update notification routing logic
    - Ensure notifications go to correct manager based on assignment
    - Handle workflow changes when manager assignments change
    - Maintain existing CEO and HR notification flows
    - _Requirements: 2.4, 3.1_

- [x] 5. Add User model helper methods
  - [x] 5.1 Create manager validation methods
    - Add canBeManager() method to check role eligibility
    - Add getManageableEmployees() method for hierarchy queries
    - Add helper methods for workflow determination
    - _Requirements: 1.1, 3.5_

  - [x] 5.2 Enhance manager relationship methods
    - Optimize manager-employee relationship queries
    - Add methods to prevent circular references
    - Add audit trail support for manager changes
    - _Requirements: 3.4, 3.5_

- [x] 6. Update manager dropdown UI and functionality
  - [x] 6.1 Enhance dropdown with search and filtering
    - Add type-ahead search functionality to manager dropdown
    - Implement filtering by department if needed
    - Add loading states and error handling
    - _Requirements: 4.1, 4.2, 4.3_

  - [x] 6.2 Improve dropdown performance and UX
    - Implement result limiting for large organizations
    - Add manager availability status display
    - Optimize query performance with proper indexing
    - _Requirements: 4.4, 4.5_

- [x] 7. Add validation and error handling
  - [x] 7.1 Implement comprehensive manager assignment validation
    - Add circular reference detection and prevention
    - Validate manager role requirements during assignment
    - Add proper error messages for invalid assignments
    - _Requirements: 3.5_

  - [x] 7.2 Handle manager role and status changes
    - Update workflow routing when manager roles change
    - Handle manager deactivation or deletion scenarios
    - Ensure existing appraisals remain unaffected by changes
    - _Requirements: 3.1, 3.2, 3.3_

- [ ] 8. Add comprehensive testing
  - [ ] 8.1 Create unit tests for AppraisalWorkflowService
    - Test workflow determination with different manager types
    - Test message generation for various scenarios
    - Test edge cases like no manager assigned
    - _Requirements: 2.1, 2.2, 2.3_

  - [x] 8.2 Create integration tests for manager assignment flow
    - Test complete employee creation with manager assignment
    - Test appraisal submission with different manager types
    - Test notification routing based on manager roles
    - _Requirements: 1.1, 2.4, 3.1_
