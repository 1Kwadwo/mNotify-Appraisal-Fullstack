# Implementation Plan

- [x] 1. Create database migration to make target_date nullable
  - Create migration to modify goal_items table target_date column to be nullable
  - _Requirements: 2.1, 2.2_

- [x] 2. Fix EmployeeGoalForm saveDraft method
  - Update saveDraft() method to handle empty target_date properly
  - Ensure null target_date values don't cause database constraint violations
  - _Requirements: 1.1, 1.2_

- [x] 3. Add validation for final submission
  - Ensure submitGoals() method validates target_date is not null before submission
  - Add clear error message when target_date is missing on submission
  - _Requirements: 1.5, 3.2_