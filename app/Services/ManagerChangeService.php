<?php

namespace App\Services;

use App\Models\User;
use App\Models\Appraisal;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * Service to handle manager role and status changes
 * Implements requirements 3.1, 3.2, 3.3 from dynamic-manager-assignment spec
 */
class ManagerChangeService
{
    /**
     * Handle a manager role change and all its implications
     * 
     * @param User $user The user whose role is changing
     * @param string $oldRole The previous role
     * @param string $newRole The new role
     */
    public static function handleManagerRoleChange(User $user, string $oldRole, string $newRole): array
    {
        $results = [
            'success' => true,
            'actions_taken' => [],
            'affected_employees' => [],
            'errors' => []
        ];
        
        try {
            DB::beginTransaction();
            
            // Log the role change
            Log::info('Processing manager role change', [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'old_role' => $oldRole,
                'new_role' => $newRole,
                'timestamp' => now()
            ]);
            
            // Handle loss of manager privileges
            if (static::isLosingManagerPrivileges($oldRole, $newRole)) {
                $reassignmentResults = static::reassignDirectReports($user);
                $results['actions_taken'][] = 'Reassigned direct reports';
                $results['affected_employees'] = array_merge($results['affected_employees'], $reassignmentResults['affected_employees']);
            }
            
            // Handle gaining manager privileges
            if (static::isGainingManagerPrivileges($oldRole, $newRole)) {
                $results['actions_taken'][] = 'Granted manager privileges';
                Log::info('User gained manager privileges', [
                    'user_id' => $user->id,
                    'new_role' => $newRole
                ]);
            }
            
            // Update workflow routing for affected employees
            static::updateWorkflowRouting($user);
            $results['actions_taken'][] = 'Updated workflow routing';
            
            // Preserve existing appraisals (requirement 3.3)
            $preservedAppraisals = static::preserveExistingAppraisals($user);
            $results['actions_taken'][] = "Preserved {$preservedAppraisals} existing appraisals";
            
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $results['success'] = false;
            $results['errors'][] = $e->getMessage();
            
            Log::error('Failed to process manager role change', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
        
        return $results;
    }
    
    /**
     * Handle manager deactivation or deletion
     */
    public static function handleManagerDeactivation(User $manager, string $reason = 'deactivation'): array
    {
        $results = [
            'success' => true,
            'reassigned_employees' => [],
            'notifications_sent' => 0,
            'errors' => []
        ];
        
        try {
            DB::beginTransaction();
            
            Log::warning('Processing manager deactivation', [
                'manager_id' => $manager->id,
                'manager_name' => $manager->name,
                'reason' => $reason,
                'timestamp' => now()
            ]);
            
            // Get all direct reports before any changes
            $directReports = $manager->getManageableEmployees();
            
            if ($directReports->isNotEmpty()) {
                // Find replacement manager
                $replacementManager = static::findReplacementManager($manager);
                
                // Reassign each employee
                foreach ($directReports as $employee) {
                    $oldManagerId = $employee->manager_id;
                    $employee->manager_id = $replacementManager?->id;
                    $employee->save();
                    
                    $results['reassigned_employees'][] = [
                        'employee_id' => $employee->id,
                        'employee_name' => $employee->name,
                        'old_manager_id' => $oldManagerId,
                        'new_manager_id' => $replacementManager?->id,
                        'new_manager_name' => $replacementManager?->name ?? 'No Manager'
                    ];
                    
                    // Send notification to employee
                    static::notifyEmployeeOfManagerChange($employee, $replacementManager);
                    $results['notifications_sent']++;
                    
                    Log::info('Employee reassigned due to manager deactivation', [
                        'employee_id' => $employee->id,
                        'old_manager_id' => $oldManagerId,
                        'new_manager_id' => $replacementManager?->id,
                        'reason' => $reason
                    ]);
                }
            }
            
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $results['success'] = false;
            $results['errors'][] = $e->getMessage();
            
            Log::error('Failed to process manager deactivation', [
                'manager_id' => $manager->id,
                'error' => $e->getMessage()
            ]);
        }
        
        return $results;
    }
    
    /**
     * Check if user is losing manager privileges
     */
    protected static function isLosingManagerPrivileges(string $oldRole, string $newRole): bool
    {
        $managerRoles = ['manager', 'ceo'];
        return in_array($oldRole, $managerRoles) && !in_array($newRole, $managerRoles);
    }
    
    /**
     * Check if user is gaining manager privileges
     */
    protected static function isGainingManagerPrivileges(string $oldRole, string $newRole): bool
    {
        $managerRoles = ['manager', 'ceo'];
        return !in_array($oldRole, $managerRoles) && in_array($newRole, $managerRoles);
    }
    
    /**
     * Reassign direct reports when manager loses privileges
     */
    protected static function reassignDirectReports(User $formerManager): array
    {
        $results = [
            'affected_employees' => [],
            'new_manager_id' => null
        ];
        
        $directReports = $formerManager->getManageableEmployees();
        
        if ($directReports->isEmpty()) {
            return $results;
        }
        
        // Find replacement manager
        $replacementManager = static::findReplacementManager($formerManager);
        $results['new_manager_id'] = $replacementManager?->id;
        
        foreach ($directReports as $employee) {
            $employee->manager_id = $replacementManager?->id;
            $employee->save();
            
            $results['affected_employees'][] = [
                'id' => $employee->id,
                'name' => $employee->name,
                'new_manager_name' => $replacementManager?->name ?? 'No Manager'
            ];
            
            // Notify employee of change
            static::notifyEmployeeOfManagerChange($employee, $replacementManager);
        }
        
        return $results;
    }
    
    /**
     * Find an appropriate replacement manager
     */
    protected static function findReplacementManager(User $formerManager): ?User
    {
        // Strategy 1: Use the former manager's manager
        if ($formerManager->manager_id) {
            $manager = User::find($formerManager->manager_id);
            if ($manager && $manager->canBeManager()) {
                return $manager;
            }
        }
        
        // Strategy 2: Find CEO
        $ceo = User::where('role', 'ceo')->first();
        if ($ceo && $ceo->id !== $formerManager->id) {
            return $ceo;
        }
        
        // Strategy 3: Find manager in same department
        $departmentManager = User::where('role', 'manager')
            ->where('department', $formerManager->department)
            ->where('id', '!=', $formerManager->id)
            ->first();
            
        if ($departmentManager) {
            return $departmentManager;
        }
        
        // Strategy 4: Find any available manager
        $anyManager = User::where('role', 'manager')
            ->where('id', '!=', $formerManager->id)
            ->first();
            
        return $anyManager;
    }
    
    /**
     * Update workflow routing for affected employees
     */
    protected static function updateWorkflowRouting(User $manager): void
    {
        $directReports = $manager->getManageableEmployees();
        
        foreach ($directReports as $employee) {
            // Workflow routing is automatically updated on next appraisal submission
            // due to dynamic determination in AppraisalWorkflowService
            Log::info('Workflow routing updated for employee', [
                'employee_id' => $employee->id,
                'manager_id' => $manager->id,
                'manager_role' => $manager->role
            ]);
        }
    }
    
    /**
     * Preserve existing appraisals (requirement 3.3)
     */
    protected static function preserveExistingAppraisals(User $user): int
    {
        // Get all in-progress appraisals for employees reporting to this user
        $inProgressAppraisals = Appraisal::whereHas('user', function($query) use ($user) {
            $query->where('manager_id', $user->id);
        })
        ->whereNotIn('status', ['completed', 'cancelled'])
        ->get();
        
        // Log preservation of existing appraisals
        Log::info('Existing appraisals preserved during manager change', [
            'manager_id' => $user->id,
            'preserved_appraisals' => $inProgressAppraisals->count(),
            'appraisal_ids' => $inProgressAppraisals->pluck('id')->toArray()
        ]);
        
        return $inProgressAppraisals->count();
    }
    
    /**
     * Notify employee of manager change
     */
    protected static function notifyEmployeeOfManagerChange(User $employee, ?User $newManager): void
    {
        $newManagerName = $newManager ? $newManager->name : 'No Manager';
        $message = "Your reporting manager has been changed to {$newManagerName}. " .
                  "This change will affect the approval workflow for your future performance appraisals.";
        
        try {
            Notification::create([
                'user_id' => $employee->id,
                'title' => 'Manager Assignment Changed',
                'message' => $message,
                'type' => 'manager_change',
                'is_read' => false,
                'created_at' => now()
            ]);
            
            Log::info('Manager change notification sent', [
                'employee_id' => $employee->id,
                'new_manager_id' => $newManager?->id
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send manager change notification', [
                'employee_id' => $employee->id,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Get manager change impact analysis
     */
    public static function analyzeManagerChangeImpact(User $manager): array
    {
        $directReports = $manager->getManageableEmployees();
        $inProgressAppraisals = Appraisal::whereHas('user', function($query) use ($manager) {
            $query->where('manager_id', $manager->id);
        })
        ->whereNotIn('status', ['completed', 'cancelled'])
        ->get();
        
        return [
            'direct_reports_count' => $directReports->count(),
            'direct_reports' => $directReports->map(function($employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'department' => $employee->department,
                    'role' => $employee->role
                ];
            })->toArray(),
            'in_progress_appraisals' => $inProgressAppraisals->count(),
            'replacement_manager' => static::findReplacementManager($manager)?->name ?? 'No suitable replacement found',
            'impact_level' => static::calculateImpactLevel($directReports->count(), $inProgressAppraisals->count())
        ];
    }
    
    /**
     * Calculate impact level of manager change
     */
    protected static function calculateImpactLevel(int $directReports, int $inProgressAppraisals): string
    {
        $totalImpact = $directReports + ($inProgressAppraisals * 2); // Weight appraisals more heavily
        
        if ($totalImpact === 0) {
            return 'none';
        } elseif ($totalImpact <= 3) {
            return 'low';
        } elseif ($totalImpact <= 10) {
            return 'medium';
        } else {
            return 'high';
        }
    }
}