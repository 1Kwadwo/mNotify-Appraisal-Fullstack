<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasApiTokens;
    
    /**
     * Boot the model and register event listeners
     * Implements requirements 3.1, 3.2, 3.3: Handle manager role and status changes
     */
    protected static function boot()
    {
        parent::boot();
        
        // Handle role changes that affect manager eligibility
        static::updating(function ($user) {
            if ($user->isDirty('role')) {
                $oldRole = $user->getOriginal('role');
                $newRole = $user->role;
                
                // Use the ManagerChangeService for comprehensive handling
                \App\Services\ManagerChangeService::handleManagerRoleChange($user, $oldRole, $newRole);
            }
        });
        
        // Handle user deletion and manager reassignment
        static::deleting(function ($user) {
            if ($user->canBeManager()) {
                \App\Services\ManagerChangeService::handleManagerDeactivation($user, 'deletion');
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department',
        'manager_id',
        'profile_picture',
        'bio',
        'phone',
        'date_of_birth',
        'location',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    /**
     * Get the user's profile picture URL
     */
    public function profilePictureUrl(): ?string
    {
        return $this->profile_picture ? Storage::url($this->profile_picture) : null;
    }

    /**
     * Get the user's profile picture or default avatar
     */
    public function avatarUrl(): string
    {
        return $this->profile_picture 
            ? Storage::url($this->profile_picture) 
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=ea580c&background=fed7aa';
    }

    // Role checking methods
    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isHR(): bool
    {
        return $this->role === 'hr';
    }

    public function isCEO(): bool
    {
        return $this->role === 'ceo';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relationships
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function directReports()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function appraisals()
    {
        return $this->hasMany(Appraisal::class);
    }

    public function managedAppraisals()
    {
        return $this->hasMany(Appraisal::class, 'manager_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class)->where('is_read', false);
    }

    public function employeeGoals()
    {
        return $this->hasMany(EmployeeGoal::class);
    }

    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class);
    }

    /**
     * Check if user can be assigned as a manager
     */
    public function canBeManager(): bool
    {
        return in_array($this->role, ['manager', 'ceo']);
    }

    /**
     * Get all employees that report to this user
     */
    public function getManageableEmployees()
    {
        return User::where('manager_id', $this->id)->get();
    }

    /**
     * Check if user is eligible to be assigned a manager
     */
    public function canHaveManager(): bool
    {
        // CEO typically doesn't have a manager, but allow flexibility
        return !$this->isCEO() || $this->role !== 'ceo';
    }

    /**
     * Get the workflow status this user's appraisals should have when submitted
     */
    public function getAppraisalWorkflowStatus(): string
    {
        // Special handling for HR users
        if ($this->isHR()) {
            return 'ceo_final_review';
        }

        $manager = $this->manager;
        
        if (!$manager) {
            return 'ceo_review'; // No manager = direct to CEO
        }
        
        return match($manager->role) {
            'manager' => 'submitted', // Standard workflow: Employee → Manager → CEO → HR
            'ceo' => 'ceo_review',    // CEO workflow: Employee → CEO → HR
            default => 'submitted'    // Fallback to standard
        };
    }

    /**
     * Get the workflow message for this user's appraisal submission
     */
    public function getAppraisalWorkflowMessage(): string
    {
        // Special handling for HR users
        if ($this->isHR()) {
            return 'Appraisal submitted successfully! It has been sent directly to the CEO for final approval.';
        }

        $manager = $this->manager;
        
        if (!$manager) {
            return 'Appraisal submitted successfully! It has been sent directly to the CEO for review.';
        }
        
        return match($manager->role) {
            'manager' => "Appraisal submitted successfully! Your manager {$manager->name} will be notified for review.",
            'ceo' => "Appraisal submitted successfully! It has been sent directly to the CEO ({$manager->name}) for review.",
            default => 'Appraisal submitted successfully! Your manager will be notified for review.'
        };
    }

    /**
     * Check if assigning a specific manager would create a circular reference
     */
    public function wouldCreateCircularReference(int $managerId): bool
    {
        // Can't be your own manager
        if ($managerId === $this->id) {
            return true;
        }

        // Check if the proposed manager is already in this user's reporting chain
        return $this->isInReportingChain($managerId);
    }

    /**
     * Check if a user is in this user's reporting chain (recursive check)
     */
    private function isInReportingChain(int $userId): bool
    {
        $directReports = $this->getManageableEmployees();
        
        foreach ($directReports as $report) {
            if ($report->id === $userId) {
                return true;
            }
            
            // Recursively check the report's chain
            if ($report->isInReportingChain($userId)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Get all employees in the reporting hierarchy (including indirect reports)
     */
    public function getAllReports(): \Illuminate\Support\Collection
    {
        $allReports = collect();
        $directReports = $this->getManageableEmployees();
        
        foreach ($directReports as $report) {
            $allReports->push($report);
            $allReports = $allReports->merge($report->getAllReports());
        }
        
        return $allReports;
    }

    /**
     * Get optimized manager-employee relationship with eager loading
     */
    public function getManageableEmployeesWithDetails()
    {
        return User::with(['appraisals' => function($query) {
            $query->latest()->limit(1);
        }])
        ->where('manager_id', $this->id)
        ->orderBy('name')
        ->get();
    }

    /**
     * Safely assign a new manager with validation
     */
    public function assignManager(?int $managerId): bool
    {
        // Allow null manager (no manager)
        if ($managerId === null) {
            $this->logManagerChange($this->manager_id, null);
            $this->manager_id = null;
            return $this->save();
        }

        // Validate manager exists and has appropriate role
        $manager = User::find($managerId);
        if (!$manager || !$manager->canBeManager()) {
            return false;
        }

        // Check for circular reference
        if ($this->wouldCreateCircularReference($managerId)) {
            return false;
        }

        // Log the change for audit trail
        $this->logManagerChange($this->manager_id, $managerId);
        
        $this->manager_id = $managerId;
        return $this->save();
    }

    /**
     * Log manager assignment changes for audit trail
     */
    private function logManagerChange(?int $oldManagerId, ?int $newManagerId): void
    {
        $oldManagerName = $oldManagerId ? User::find($oldManagerId)?->name : 'None';
        $newManagerName = $newManagerId ? User::find($newManagerId)?->name : 'None';
        
        \Log::info('Manager assignment changed', [
            'user_id' => $this->id,
            'user_name' => $this->name,
            'old_manager_id' => $oldManagerId,
            'old_manager_name' => $oldManagerName,
            'new_manager_id' => $newManagerId,
            'new_manager_name' => $newManagerName,
            'changed_at' => now(),
            'changed_by' => auth()->id()
        ]);
    }

    /**
     * Get the complete reporting chain from this user up to the top
     */
    public function getReportingChain(): \Illuminate\Support\Collection
    {
        $chain = collect([$this]);
        $current = $this;
        
        while ($current->manager) {
            $current = $current->manager;
            $chain->push($current);
        }
        
        return $chain;
    }

    /**
     * Check if this user can manage a specific employee (direct or indirect)
     */
    public function canManage(User $employee): bool
    {
        return $this->getAllReports()->contains('id', $employee->id);
    }
    
    /**
     * Handle manager role changes and update affected employees
     * Implements requirement 3.1: Update workflow routing when manager roles change
     */
    protected function handleManagerRoleChanges()
    {
        // Check if role is being changed
        if (!$this->isDirty('role')) {
            return;
        }
        
        $oldRole = $this->getOriginal('role');
        $newRole = $this->role;
        
        // Log the role change
        \Log::info('User role change detected', [
            'user_id' => $this->id,
            'user_name' => $this->name,
            'old_role' => $oldRole,
            'new_role' => $newRole,
            'changed_at' => now(),
            'changed_by' => auth()->id()
        ]);
        
        // If user is losing manager privileges, handle their direct reports
        if (in_array($oldRole, ['manager', 'ceo']) && !in_array($newRole, ['manager', 'ceo'])) {
            $this->handleLossOfManagerPrivileges();
        }
        
        // If user is gaining manager privileges, no immediate action needed
        // but log for audit purposes
        if (!in_array($oldRole, ['manager', 'ceo']) && in_array($newRole, ['manager', 'ceo'])) {
            \Log::info('User gained manager privileges', [
                'user_id' => $this->id,
                'user_name' => $this->name,
                'new_role' => $newRole
            ]);
        }
        
        // Update workflow routing for future appraisals of employees reporting to this user
        $this->updateDirectReportsWorkflowRouting();
    }
    
    /**
     * Handle loss of manager privileges by reassigning direct reports
     * Implements requirement 3.2: Handle manager deactivation scenarios
     */
    protected function handleLossOfManagerPrivileges()
    {
        $directReports = $this->getManageableEmployees();
        
        if ($directReports->isEmpty()) {
            return;
        }
        
        \Log::warning('Manager losing privileges with direct reports', [
            'manager_id' => $this->id,
            'manager_name' => $this->name,
            'direct_reports_count' => $directReports->count(),
            'direct_reports' => $directReports->pluck('name', 'id')->toArray()
        ]);
        
        // Strategy: Reassign to this user's manager, or to CEO if no manager
        $newManagerId = $this->manager_id;
        
        // If this user doesn't have a manager, find the CEO
        if (!$newManagerId) {
            $ceo = User::where('role', 'ceo')->first();
            $newManagerId = $ceo?->id;
        }
        
        // Reassign all direct reports
        foreach ($directReports as $employee) {
            $oldManagerId = $employee->manager_id;
            $employee->manager_id = $newManagerId;
            $employee->save();
            
            \Log::info('Employee reassigned due to manager role change', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'old_manager_id' => $oldManagerId,
                'new_manager_id' => $newManagerId,
                'reason' => 'manager_role_change'
            ]);
            
            // Create notification for the employee about manager change
            $this->notifyEmployeeOfManagerChange($employee, $newManagerId);
        }
    }
    
    /**
     * Handle user deletion by reassigning their direct reports
     * Implements requirement 3.2: Handle manager deletion scenarios
     */
    protected function handleManagerDeletion()
    {
        $directReports = $this->getManageableEmployees();
        
        if ($directReports->isEmpty()) {
            return;
        }
        
        \Log::warning('Manager being deleted with direct reports', [
            'manager_id' => $this->id,
            'manager_name' => $this->name,
            'direct_reports_count' => $directReports->count()
        ]);
        
        // Find appropriate replacement manager
        $newManagerId = $this->findReplacementManager();
        
        // Reassign all direct reports
        foreach ($directReports as $employee) {
            $employee->manager_id = $newManagerId;
            $employee->save();
            
            \Log::info('Employee reassigned due to manager deletion', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'deleted_manager_id' => $this->id,
                'new_manager_id' => $newManagerId,
                'reason' => 'manager_deletion'
            ]);
            
            // Create notification for the employee
            $this->notifyEmployeeOfManagerChange($employee, $newManagerId);
        }
    }
    
    /**
     * Find an appropriate replacement manager
     */
    protected function findReplacementManager(): ?int
    {
        // Strategy 1: Use this user's manager
        if ($this->manager_id) {
            $manager = User::find($this->manager_id);
            if ($manager && $manager->canBeManager()) {
                return $this->manager_id;
            }
        }
        
        // Strategy 2: Find CEO
        $ceo = User::where('role', 'ceo')->first();
        if ($ceo) {
            return $ceo->id;
        }
        
        // Strategy 3: Find any available manager in the same department
        $departmentManager = User::where('role', 'manager')
            ->where('department', $this->department)
            ->where('id', '!=', $this->id)
            ->first();
            
        if ($departmentManager) {
            return $departmentManager->id;
        }
        
        // Strategy 4: Find any available manager
        $anyManager = User::where('role', 'manager')
            ->where('id', '!=', $this->id)
            ->first();
            
        return $anyManager?->id;
    }
    
    /**
     * Update workflow routing for employees reporting to this user
     * Implements requirement 3.1: Update workflow routing when manager roles change
     */
    protected function updateDirectReportsWorkflowRouting()
    {
        $directReports = $this->getManageableEmployees();
        
        foreach ($directReports as $employee) {
            // The workflow routing will be automatically updated on next appraisal submission
            // due to the dynamic workflow determination in AppraisalWorkflowService
            
            \Log::info('Workflow routing will be updated for employee', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'manager_id' => $this->id,
                'manager_role' => $this->role
            ]);
        }
    }
    
    /**
     * Notify employee of manager change
     */
    protected function notifyEmployeeOfManagerChange($employee, $newManagerId)
    {
        $newManager = $newManagerId ? User::find($newManagerId) : null;
        $newManagerName = $newManager ? $newManager->name : 'No Manager';
        
        // Create notification using the existing notification system
        if (class_exists('\App\Models\Notification')) {
            \App\Models\Notification::create([
                'user_id' => $employee->id,
                'title' => 'Manager Assignment Changed',
                'message' => "Your reporting manager has been changed to {$newManagerName}. This change will affect the approval workflow for your future performance appraisals.",
                'type' => 'manager_change',
                'is_read' => false,
                'created_at' => now()
            ]);
        }
    }
    
    /**
     * Ensure existing appraisals remain unaffected by manager changes
     * Implements requirement 3.3: Ensure existing appraisals remain unaffected by changes
     */
    public function preserveExistingAppraisalWorkflows()
    {
        // This is handled by design - existing appraisals store their workflow state
        // and are not affected by manager changes. Only future appraisals use the
        // new manager assignment for workflow determination.
        
        $inProgressAppraisals = $this->appraisals()
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->get();
            
        \Log::info('Existing appraisals preserved during manager change', [
            'user_id' => $this->id,
            'in_progress_appraisals' => $inProgressAppraisals->count(),
            'appraisal_ids' => $inProgressAppraisals->pluck('id')->toArray()
        ]);
        
        return $inProgressAppraisals;
    }
    
    /**
     * Get manager change history for audit purposes
     */
    public function getManagerChangeHistory(): array
    {
        // This would require a separate audit table in a full implementation
        // For now, we rely on log files for audit trail
        return [
            'current_manager_id' => $this->manager_id,
            'current_manager_name' => $this->manager?->name,
            'last_updated' => $this->updated_at,
            'note' => 'Full audit trail available in application logs'
        ];
    }
}
