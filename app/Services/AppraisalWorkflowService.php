<?php

namespace App\Services;

use App\Models\User;
use App\Models\Appraisal;
use App\Services\NotificationService;

class AppraisalWorkflowService
{
    /**
     * Determine the workflow status based on the employee's role and department structure
     * 
     * @param User $employee The employee whose appraisal workflow needs to be determined
     * @return string The workflow status
     */
    public static function determineWorkflowStatus(User $employee): string
    {
        // CEO doesn't submit appraisals
        if ($employee->isCEO()) {
            return 'not_applicable'; // CEOs don't have appraisals
        }

        // HR users submit directly to CEO for final review
        if ($employee->isHR()) {
            return 'ceo_final_review';
        }

        // Department managers submit to CEO, then HR for final review
        if ($employee->role === 'manager') {
            return 'ceo_review';
        }

        // Regular employees submit to their department manager
        if ($employee->role === 'employee') {
            return 'submitted'; // Goes to department manager first
        }
        
        // Fallback
        return 'submitted';
    }

    /**
     * Generate appropriate workflow message based on the employee's role and department structure
     * 
     * @param User $employee The employee whose appraisal was submitted
     * @return string The workflow message to display
     */
    public static function getWorkflowMessage(User $employee): string
    {
        // CEO doesn't submit appraisals
        if ($employee->isCEO()) {
            return 'CEOs do not submit appraisals.';
        }

        // HR users submit to CEO for final review
        if ($employee->isHR()) {
            return 'Appraisal submitted successfully! It has been sent to the CEO for final approval.';
        }

        // Department managers submit to CEO
        if ($employee->role === 'manager') {
            $ceo = User::where('role', 'ceo')->first();
            $ceoName = $ceo ? $ceo->name : 'CEO';
            return "Appraisal submitted successfully! It has been sent to the CEO ({$ceoName}) for review.";
        }

        // Regular employees submit to their department manager
        if ($employee->role === 'employee') {
            $manager = $employee->manager;
            if ($manager) {
                return "Appraisal submitted successfully! Your department manager {$manager->name} will be notified for review.";
            } else {
                return 'Appraisal submitted successfully! It will be routed to your department manager for review.';
            }
        }
        
        return 'Appraisal submitted successfully!';
    }

    /**
     * Get the workflow path for an employee based on their role and department structure
     * 
     * @param User $employee The employee whose workflow path needs to be determined
     * @return array Array of workflow steps
     */
    public static function getWorkflowPath(User $employee): array
    {
        // CEO doesn't have appraisal workflow
        if ($employee->isCEO()) {
            return [];
        }

        // HR users: Employee → CEO (final)
        if ($employee->isHR()) {
            return ['employee', 'ceo_final'];
        }

        // Department managers: Employee → CEO → HR (final)
        if ($employee->role === 'manager') {
            return ['employee', 'ceo', 'hr_final'];
        }

        // Regular employees: Employee → Department Manager → CEO → HR (final)
        if ($employee->role === 'employee') {
            return ['employee', 'department_manager', 'ceo', 'hr_final'];
        }
        
        return ['employee'];
    }

    /**
     * Determine the next workflow status after current status completion
     * 
     * @param User $employee The employee whose appraisal is being processed
     * @param string $currentStatus The current workflow status
     * @return string|null The next workflow status, or null if workflow is complete
     */
    public static function getNextWorkflowStatus(User $employee, string $currentStatus): ?string
    {
        // CEO doesn't have workflow
        if ($employee->isCEO()) {
            return null;
        }

        // HR workflow: draft → ceo_final_review → completed
        if ($employee->isHR()) {
            return match($currentStatus) {
                'draft' => 'ceo_final_review',
                'ceo_final_review' => 'completed',
                'completed' => null,
                default => null
            };
        }

        // Manager workflow: draft → ceo_review → hr_final_review → completed
        if ($employee->role === 'manager') {
            return match($currentStatus) {
                'draft' => 'ceo_review',
                'ceo_review' => 'hr_final_review',
                'hr_final_review' => 'completed',
                'completed' => null,
                default => null
            };
        }

        // Employee workflow: draft → submitted → ceo_review → hr_final_review → completed
        if ($employee->role === 'employee') {
            return match($currentStatus) {
                'draft' => 'submitted',
                'submitted' => 'ceo_review',
                'ceo_review' => 'hr_final_review',
                'hr_final_review' => 'completed',
                'completed' => null,
                default => null
            };
        }

        return null;
    }

    /**
     * Check if a user can be assigned as a manager
     * 
     * @param User $user The user to check
     * @return bool True if user can be a manager
     */
    public static function canBeManager(User $user): bool
    {
        return in_array($user->role, ['manager', 'ceo']);
    }

    /**
     * Validate manager assignment to prevent circular references
     * 
     * @param User $employee The employee being assigned a manager
     * @param User $manager The proposed manager
     * @return bool True if assignment is valid
     */
    public static function validateManagerAssignment(User $employee, User $manager): bool
    {
        // Cannot assign self as manager
        if ($employee->id === $manager->id) {
            return false;
        }

        // Manager must have appropriate role
        if (!self::canBeManager($manager)) {
            return false;
        }

        // Check for circular reference - employee cannot be in manager's reporting chain
        return !self::isInReportingChain($manager, $employee);
    }

    /**
     * Check if a user is in another user's reporting chain (to prevent circular references)
     * 
     * @param User $user The user to check
     * @param User $potentialSubordinate The potential subordinate
     * @return bool True if user is in the reporting chain
     */
    private static function isInReportingChain(User $user, User $potentialSubordinate): bool
    {
        $currentManager = $user->manager;
        $visited = [];

        while ($currentManager && !in_array($currentManager->id, $visited)) {
            if ($currentManager->id === $potentialSubordinate->id) {
                return true;
            }
            
            $visited[] = $currentManager->id;
            $currentManager = $currentManager->manager;
        }

        return false;
    }

    /**
     * Get workflow status display name
     * 
     * @param string $status The workflow status
     * @return string Human-readable status name
     */
    public static function getStatusDisplayName(string $status): string
    {
        return match($status) {
            'draft' => 'Draft',
            'submitted' => 'Department Manager Review',
            'ceo_review' => 'CEO Review',
            'ceo_final_review' => 'CEO Final Review',
            'hr_review' => 'HR Review',
            'hr_final_review' => 'HR Final Review',
            'completed' => 'Completed',
            'not_applicable' => 'Not Applicable',
            default => ucfirst(str_replace('_', ' ', $status))
        };
    }

    /**
     * Get the appropriate reviewer for the current workflow status
     * 
     * @param User $employee The employee whose appraisal needs review
     * @param string $status The current workflow status
     * @return User|null The user who should review at this stage
     */
    public static function getReviewerForStatus(User $employee, string $status): ?User
    {
        return match($status) {
            'submitted' => $employee->manager, // Department manager reviews employee submissions
            'ceo_review', 'ceo_final_review' => User::where('role', 'ceo')->first(),
            'hr_review', 'hr_final_review' => User::where('role', 'hr')->first(),
            default => null
        };
    }

    /**
     * Update appraisal status and trigger email notifications
     * 
     * @param Appraisal $appraisal The appraisal to update
     * @param string $newStatus The new status to set
     * @param array $additionalData Additional data to update
     * @return bool Success status
     */
    public static function updateAppraisalStatus(Appraisal $appraisal, string $newStatus, array $additionalData = []): bool
    {
        try {
            // Update the appraisal status and any additional data
            $updateData = array_merge(['status' => $newStatus], $additionalData);
            $appraisal->update($updateData);
            
            // Send in-app and email notifications
            NotificationService::sendAppraisalStatusUpdate($appraisal, $newStatus);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to update appraisal status', [
                'appraisal_id' => $appraisal->id,
                'new_status' => $newStatus,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Handle appraisal submission with proper workflow routing and notifications
     * 
     * @param Appraisal $appraisal The appraisal being submitted
     * @return array Result with success status and message
     */
    public static function handleAppraisalSubmission(Appraisal $appraisal): array
    {
        try {
            $user = $appraisal->user;
            $newStatus = self::determineWorkflowStatus($user);
            $message = self::getWorkflowMessage($user);
            
            // Update appraisal with submission data and new status
            $updateData = [
                'submitted_at' => now(),
                'is_editable_by_employee' => false
            ];
            
            $success = self::updateAppraisalStatus($appraisal, $newStatus, $updateData);
            
            if ($success) {
                return [
                    'success' => true,
                    'message' => $message,
                    'status' => $newStatus
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to submit appraisal. Please try again.',
                    'status' => $appraisal->status
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Appraisal submission failed', [
                'appraisal_id' => $appraisal->id,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'An error occurred while submitting the appraisal.',
                'status' => $appraisal->status
            ];
        }
    }

    /**
     * Handle manager review completion with proper workflow routing
     * 
     * @param Appraisal $appraisal The appraisal being reviewed
     * @param array $reviewData Manager review data
     * @return array Result with success status and message
     */
    public static function handleManagerReviewCompletion(Appraisal $appraisal, array $reviewData): array
    {
        try {
            $user = $appraisal->user;
            $nextStatus = self::getNextWorkflowStatus($user, 'submitted');
            
            if (!$nextStatus) {
                return [
                    'success' => false,
                    'message' => 'Unable to determine next workflow step.',
                    'status' => $appraisal->status
                ];
            }
            
            $success = self::updateAppraisalStatus($appraisal, $nextStatus, $reviewData);
            
            if ($success) {
                $message = match($nextStatus) {
                    'ceo_review' => 'Manager review completed. Appraisal sent to CEO for review.',
                    'hr_review' => 'Manager review completed. Appraisal sent to HR for final review.',
                    'completed' => 'Manager review completed. Appraisal is now finalized.',
                    default => 'Manager review completed successfully.'
                };
                
                return [
                    'success' => true,
                    'message' => $message,
                    'status' => $nextStatus
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to complete manager review. Please try again.',
                    'status' => $appraisal->status
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Manager review completion failed', [
                'appraisal_id' => $appraisal->id,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'An error occurred while completing the review.',
                'status' => $appraisal->status
            ];
        }
    }

    /**
     * Handle CEO review completion with proper workflow routing
     * 
     * @param Appraisal $appraisal The appraisal being reviewed
     * @param array $reviewData CEO review data
     * @return array Result with success status and message
     */
    public static function handleCEOReviewCompletion(Appraisal $appraisal, array $reviewData): array
    {
        try {
            $user = $appraisal->user;
            
            // For HR employees, CEO review is final
            if ($user->isHR()) {
                $nextStatus = 'completed';
                $reviewData['completed_at'] = now();
            } else {
                // For all other employees (including managers), send to HR
                $nextStatus = 'hr_review';
            }
            
            $reviewData['approved_by_ceo_at'] = now();
            
            $success = self::updateAppraisalStatus($appraisal, $nextStatus, $reviewData);
            
            if ($success) {
                $message = match($nextStatus) {
                    'completed' => 'CEO review completed. HR appraisal is now finalized.',
                    'hr_review' => 'CEO review completed. Appraisal sent to HR for final review.',
                    default => 'CEO review completed successfully.'
                };
                
                return [
                    'success' => true,
                    'message' => $message,
                    'status' => $nextStatus
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to complete CEO review. Please try again.',
                    'status' => $appraisal->status
                ];
            }
        } catch (\Exception $e) {
            \Log::error('CEO review completion failed', [
                'appraisal_id' => $appraisal->id,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'An error occurred while completing the CEO review.',
                'status' => $appraisal->status
            ];
        }
    }

    /**
     * Handle HR review completion (final step)
     * 
     * @param Appraisal $appraisal The appraisal being reviewed
     * @param array $reviewData HR review data
     * @return array Result with success status and message
     */
    public static function handleHRReviewCompletion(Appraisal $appraisal, array $reviewData): array
    {
        try {
            $reviewData['completed_at'] = now();
            
            $success = self::updateAppraisalStatus($appraisal, 'completed', $reviewData);
            
            if ($success) {
                return [
                    'success' => true,
                    'message' => 'HR review completed. Appraisal is now finalized.',
                    'status' => 'completed'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to complete HR review. Please try again.',
                    'status' => $appraisal->status
                ];
            }
        } catch (\Exception $e) {
            \Log::error('HR review completion failed', [
                'appraisal_id' => $appraisal->id,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'An error occurred while completing the HR review.',
                'status' => $appraisal->status
            ];
        }
    }
}