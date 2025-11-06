<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Appraisal;
use App\Models\EmployeeGoal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HRUserManager extends Component
{
    public $users = [];
    public $showCreateForm = false;
    public $showEditForm = false;
    public $editingUserId = null;
    
    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $role = 'employee';
    public $department = '';
    public $manager_id = '';
    
    // Filters
    public $filterRole = '';
    public $filterDepartment = '';
    public $searchTerm = '';
    
    // Manager dropdown enhancement
    public $managerSearchTerm = '';
    public $showManagerDropdown = false;
    public $loadingManagers = false;
    public $managerSearchResults = [];
    public $managerCache = [];
    public $lastSearchTime = null;
    public $searchDebounceMs = 300;
    
    // Performance Modal
    public $showPerformanceModal = false;
    public $selectedEmployee = null;
    public $employeeAppraisals = null;
    public $employeeGoals = null;
    public $employeeStats = [];
    
    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:employee,manager,hr,ceo',
            'department' => 'required|string|max:255',
            'manager_id' => ['nullable', 'exists:users,id', function ($attribute, $value, $fail) {
                if ($value) {
                    $this->validateManagerAssignment($value, $fail);
                }
            }],
        ];
        
        if ($this->editingUserId) {
            $rules['email'] = 'required|email|unique:users,email,' . $this->editingUserId;
        }
        
        return $rules;
    }

    public function mount()
    {
        if (!Auth::user()->isHR()) {
            abort(403, 'Access denied. HR role required.');
        }
        
        $this->loadUsers();
    }

    public function loadUsers()
    {
        $query = User::query();
        
        // Apply filters
        if ($this->filterRole) {
            $query->where('role', $this->filterRole);
        }
        
        if ($this->filterDepartment) {
            $query->where('department', $this->filterDepartment);
        }
        
        if ($this->searchTerm) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->searchTerm . '%')
                  ->orWhere('email', 'like', '%' . $this->searchTerm . '%');
            });
        }
        
        $this->users = $query->with('manager')->orderBy('created_at', 'desc')->get();
    }

    public function generatePassword()
    {
        // Generate a secure random password
        $this->password = Str::random(12);
    }

    public function createUser()
    {
        try {
            $this->validate();
            
            // Generate password if not provided
            if (empty($this->password)) {
                $this->generatePassword();
            }
            
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => $this->role,
                'department' => $this->department,
                'manager_id' => $this->manager_id ?: null,
            ]);
            
            // Store the plain password temporarily for display
            $plainPassword = $this->password;
            
            $this->resetForm();
            $this->loadUsers();
            
            session()->flash('message', "User created successfully! Email: {$user->email} | Password: {$plainPassword}");
            session()->flash('user_credentials', [
                'email' => $user->email,
                'password' => $plainPassword,
                'name' => $user->name
            ]);
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create user: ' . $e->getMessage());
        }
    }

    public function editUser($userId)
    {
        $user = User::findOrFail($userId);
        
        $this->editingUserId = $userId;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->department = $user->department;
        $this->manager_id = $user->manager_id;
        $this->password = ''; // Don't populate password
        
        $this->showEditForm = true;
        $this->showCreateForm = false;
    }

    public function updateUser()
    {
        try {
            $this->validate();
            
            $user = User::findOrFail($this->editingUserId);
            $oldRole = $user->role;
            
            $updateData = [
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'department' => $this->department,
                'manager_id' => $this->manager_id ?: null,
            ];
            
            // Only update password if provided
            if (!empty($this->password)) {
                $updateData['password'] = Hash::make($this->password);
            }
            
            // Check if role is changing and handle manager implications
            if ($oldRole !== $this->role) {
                $impact = \App\Services\ManagerChangeService::analyzeManagerChangeImpact($user);
                
                if ($impact['impact_level'] !== 'none') {
                    session()->flash('warning', 
                        "Role change will affect {$impact['direct_reports_count']} direct reports and {$impact['in_progress_appraisals']} in-progress appraisals. " .
                        "Employees will be automatically reassigned to: {$impact['replacement_manager']}"
                    );
                }
            }
            
            $user->update($updateData);
            
            $this->resetForm();
            $this->loadUsers();
            
            session()->flash('message', 'User updated successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update user: ' . $e->getMessage());
        }
    }

    public function deleteUser($userId)
    {
        $user = User::findOrFail($userId);
        
        // Prevent deleting self
        if ($user->id === Auth::id()) {
            session()->flash('error', 'You cannot delete your own account.');
            return;
        }
        
        // Check if user has appraisals
        $appraisalCount = $user->appraisals()->count();
        if ($appraisalCount > 0) {
            session()->flash('error', "Cannot delete user with {$appraisalCount} existing appraisals. Archive user instead.");
            return;
        }
        
        // Enhanced handling for managers with direct reports
        $directReports = User::where('manager_id', $userId)->count();
        if ($directReports > 0) {
            // Analyze impact and provide detailed information
            $impact = \App\Services\ManagerChangeService::analyzeManagerChangeImpact($user);
            
            session()->flash('warning', 
                "This manager has {$directReports} direct reports. " .
                "Deleting will automatically reassign them to: {$impact['replacement_manager']}. " .
                "Impact level: {$impact['impact_level']}."
            );
            
            // Allow deletion but with automatic reassignment
            // The model's deleting event will handle the reassignment
        }
        
        $userName = $user->name;
        
        try {
            $user->delete();
            $this->loadUsers();
            
            if ($directReports > 0) {
                session()->flash('message', 
                    "User '{$userName}' deleted successfully. {$directReports} employees have been automatically reassigned."
                );
            } else {
                session()->flash('message', "User '{$userName}' deleted successfully.");
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }
    
    /**
     * Deactivate a manager (alternative to deletion)
     */
    public function deactivateManager($userId)
    {
        try {
            $user = User::findOrFail($userId);
            
            if (!$user->canBeManager()) {
                session()->flash('error', 'User is not a manager and cannot be deactivated as such.');
                return;
            }
            
            // Analyze impact before deactivation
            $impact = \App\Services\ManagerChangeService::analyzeManagerChangeImpact($user);
            
            // Handle the deactivation
            $results = \App\Services\ManagerChangeService::handleManagerDeactivation($user, 'deactivation');
            
            if ($results['success']) {
                // Change role to employee to remove manager privileges
                $user->role = 'employee';
                $user->save();
                
                $this->loadUsers();
                
                session()->flash('message', 
                    "Manager deactivated successfully. {$results['notifications_sent']} employees notified of reassignment."
                );
            } else {
                session()->flash('error', 'Failed to deactivate manager: ' . implode(', ', $results['errors']));
            }
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to deactivate manager: ' . $e->getMessage());
        }
    }
    
    /**
     * Get manager change impact preview
     */
    public function getManagerChangeImpact($userId)
    {
        $user = User::findOrFail($userId);
        return \App\Services\ManagerChangeService::analyzeManagerChangeImpact($user);
    }

    public function resetPassword($userId)
    {
        $user = User::findOrFail($userId);
        $newPassword = Str::random(12);
        
        $user->update([
            'password' => Hash::make($newPassword)
        ]);
        
        session()->flash('message', "Password reset for {$user->name}. New password: {$newPassword}");
        session()->flash('user_credentials', [
            'email' => $user->email,
            'password' => $newPassword,
            'name' => $user->name
        ]);
    }

    public function resetForm()
    {
        $this->reset(['name', 'email', 'password', 'role', 'department', 'manager_id', 'editingUserId']);
        $this->showCreateForm = false;
        $this->showEditForm = false;
        $this->role = 'employee'; // Reset to default
    }

    public function updatedFilterRole()
    {
        $this->loadUsers();
    }

    public function updatedFilterDepartment()
    {
        $this->loadUsers();
    }

    public function updatedSearchTerm()
    {
        $this->loadUsers();
    }

    public function updatedManagerSearchTerm()
    {
        // Only search if term is empty or has 2+ characters for performance
        if (empty($this->managerSearchTerm) || strlen(trim($this->managerSearchTerm)) >= 2) {
            $this->searchManagers();
        } else {
            $this->managerSearchResults = [];
        }
    }

    public function searchManagers()
    {
        $this->loadingManagers = true;
        $this->lastSearchTime = now();
        
        try {
            $searchTerm = trim($this->managerSearchTerm);
            
            // Get managers with enhanced filtering
            $managers = $this->getManagers(
                $searchTerm,
                null, // Could add department filter later
                50 // Limit to 50 results for performance
            );
            
            $this->managerSearchResults = $managers->toArray();
            
            // Sort by relevance if there's a search term
            if ($searchTerm) {
                $this->managerSearchResults = collect($this->managerSearchResults)
                    ->sortBy(function($manager) use ($searchTerm) {
                        $searchLower = strtolower($searchTerm);
                        $nameLower = strtolower($manager['name']);
                        
                        // Exact name match gets highest priority
                        if ($nameLower === $searchLower) return 0;
                        
                        // Name starts with search term gets second priority
                        if (str_starts_with($nameLower, $searchLower)) return 1;
                        
                        // Name contains search term gets third priority
                        if (str_contains($nameLower, $searchLower)) return 2;
                        
                        // Email matches get lower priority
                        if (str_contains(strtolower($manager['email']), $searchLower)) return 3;
                        
                        // Department matches get lowest priority
                        return 4;
                    })
                    ->values()
                    ->toArray();
            }
            
        } catch (\Exception $e) {
            $this->managerSearchResults = [];
            session()->flash('error', 'Error loading managers: ' . $e->getMessage());
        } finally {
            $this->loadingManagers = false;
        }
    }

    public function selectManager($managerId)
    {
        // Validate the selection before assigning
        $errors = $this->getManagerAssignmentErrors($managerId);
        
        if (!empty($errors)) {
            session()->flash('error', 'Cannot assign manager: ' . implode(', ', $errors));
            return;
        }
        
        $this->manager_id = $managerId;
        $this->showManagerDropdown = false;
        $this->managerSearchTerm = '';
        $this->managerSearchResults = [];
        
        // Provide positive feedback
        if ($managerId) {
            $manager = User::find($managerId);
            session()->flash('message', 'Manager selected: ' . $manager->name . ' (' . ucfirst($manager->role) . ')');
        }
    }
    
    /**
     * Real-time validation check for manager assignment (called from frontend)
     */
    public function validateManagerSelection($managerId)
    {
        $errors = $this->getManagerAssignmentErrors($managerId);
        
        if (!empty($errors)) {
            $this->addError('manager_id', implode(' ', $errors));
        } else {
            $this->resetErrorBag('manager_id');
        }
        
        return empty($errors);
    }

    public function openManagerDropdown()
    {
        $this->showManagerDropdown = true;
        $this->searchManagers(); // Load initial results
    }
    
    public function clearManagerCache()
    {
        $this->managerCache = [];
    }

    public function closeManagerDropdown()
    {
        $this->showManagerDropdown = false;
        $this->managerSearchTerm = '';
        $this->managerSearchResults = [];
    }

    public function getSelectedManagerName()
    {
        if (!$this->manager_id) {
            return 'No Manager';
        }
        
        $manager = User::find($this->manager_id);
        return $manager ? $manager->name . ' (' . ucfirst($manager->role) . ')' : 'Manager not found';
    }

    public function getDepartments()
    {
        // Return the official company departments
        return collect([
            'Tech Department',
            'Finance Department', 
            'Marketing Department',
            'Human Resources',
            'Executive'
        ])->sort();
    }

    public function getManagers($searchTerm = null, $departmentFilter = null, $limit = 50)
    {
        // Create cache key
        $cacheKey = md5(serialize([
            'search' => $searchTerm,
            'department' => $departmentFilter,
            'limit' => $limit,
            'editing_user' => $this->editingUserId
        ]));
        
        // Check cache first (valid for 5 minutes)
        if (isset($this->managerCache[$cacheKey]) && 
            $this->managerCache[$cacheKey]['expires'] > now()) {
            return collect($this->managerCache[$cacheKey]['data']);
        }
        
        $query = User::select(['id', 'name', 'email', 'role', 'department', 'created_at'])
            ->whereIn('role', ['manager', 'ceo'])
            ->orderBy('name');
        
        // Exclude the user being edited to prevent self-assignment
        if ($this->editingUserId) {
            $query->where('id', '!=', $this->editingUserId);
        }
        
        // Exclude test/demo users (assuming they have specific patterns in email or name)
        $query->where(function($q) {
            $q->where('email', 'not like', '%test%')
              ->where('email', 'not like', '%demo%')
              ->where('name', 'not like', '%test%')
              ->where('name', 'not like', '%demo%');
        });
        
        // Apply search filter with better performance
        if ($searchTerm) {
            $searchTerm = trim($searchTerm);
            if (strlen($searchTerm) >= 2) { // Only search if 2+ characters
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('email', 'like', '%' . $searchTerm . '%')
                      ->orWhere('department', 'like', '%' . $searchTerm . '%');
                });
            }
        }
        
        // Apply department filter
        if ($departmentFilter) {
            $query->where('department', $departmentFilter);
        }
        
        // Limit results for performance (max 50 for large organizations)
        $query->limit(min($limit, 50));
        
        $results = $query->get()->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'department' => $user->department,
                'email' => $user->email,
                'is_active' => true, // Could be enhanced to check last login, etc.
                'availability_status' => $this->getManagerAvailabilityStatus($user),
                'display_name' => $user->name . ' (' . ucfirst($user->role) . ')' . 
                    ($user->department ? ' - ' . $user->department : ''),
                'search_text' => $user->name . ' ' . $user->email . ' ' . $user->department,
                'direct_reports_count' => $this->getDirectReportsCount($user->id)
            ];
        });
        
        // Cache results for 5 minutes
        $this->managerCache[$cacheKey] = [
            'data' => $results->toArray(),
            'expires' => now()->addMinutes(5)
        ];
        
        return $results;
    }
    
    protected function getManagerAvailabilityStatus($user)
    {
        // Simple availability check - could be enhanced with more complex logic
        $directReports = User::where('manager_id', $user->id)->count();
        
        if ($directReports >= 20) {
            return 'busy'; // Manager has many direct reports
        } elseif ($directReports >= 10) {
            return 'moderate';
        } else {
            return 'available';
        }
    }
    
    protected function getDirectReportsCount($managerId)
    {
        return User::where('manager_id', $managerId)->count();
    }

    public function viewEmployeePerformance($userId)
    {
        // Redirect to the new Employee Analytics page
        return redirect()->route('analytics.employee', ['employeeId' => $userId]);
    }

    public function closePerformanceModal()
    {
        $this->showPerformanceModal = false;
        $this->selectedEmployee = null;
        $this->employeeAppraisals = null;
        $this->employeeGoals = null;
        $this->employeeStats = [];
    }

    private function calculateEmployeeStats($userId)
    {
        $appraisals = Appraisal::where('user_id', $userId)->get();
        $goals = EmployeeGoal::where('user_id', $userId)->get();
        
        $this->employeeStats = [
            'total_appraisals' => $appraisals->count(),
            'completed_appraisals' => $appraisals->where('status', 'completed')->count(),
            'avg_score' => $appraisals->where('total_score', '>', 0)->avg('total_score') ?? 0,
            'total_goals' => $goals->count(),
            'completed_goals' => $goals->where('status', 'completed')->count(),
        ];
    }

    /**
     * Comprehensive manager assignment validation
     * Implements requirement 3.5: Validate that circular reporting relationships cannot be created
     */
    protected function validateManagerAssignment($managerId, $fail)
    {
        $manager = User::find($managerId);
        
        // Basic existence check
        if (!$manager) {
            $fail('The selected manager does not exist or has been deleted.');
            return;
        }
        
        // Validate manager has appropriate role (requirement 3.5)
        if (!$manager->canBeManager()) {
            $fail('The selected user must have a manager or CEO role to be assigned as a manager. Current role: ' . ucfirst($manager->role));
            return;
        }
        
        // Check if manager is active/available
        if (!$this->isManagerActive($manager)) {
            $fail('The selected manager is currently inactive or unavailable for assignment.');
            return;
        }
        
        // Prevent self-assignment
        if ($this->editingUserId && $managerId == $this->editingUserId) {
            $fail('A user cannot be assigned as their own manager.');
            return;
        }
        
        // Comprehensive circular reference detection (requirement 3.5)
        if ($this->editingUserId && $this->detectCircularReference($this->editingUserId, $managerId)) {
            $fail('This assignment would create a circular reporting relationship. The selected manager is already in this user\'s reporting chain.');
            return;
        }
        
        // Check manager capacity (optional business rule)
        if ($this->exceedsManagerCapacity($manager)) {
            $fail('The selected manager has reached the maximum number of direct reports (' . $this->getMaxDirectReports() . '). Please select a different manager.');
            return;
        }
        
        // Department alignment validation (if enabled)
        if ($this->requiresDepartmentAlignment() && !$this->validateDepartmentAlignment($manager)) {
            $fail('Manager assignment requires department alignment. The selected manager must be in the same department or have cross-department management privileges.');
            return;
        }
        
        // Role hierarchy validation
        if (!$this->validateRoleHierarchy($manager)) {
            $fail('Invalid role hierarchy. The selected manager\'s role is not appropriate for managing this user\'s role.');
            return;
        }
    }
    
    /**
     * Enhanced circular reference detection with comprehensive chain checking
     */
    protected function detectCircularReference($userId, $managerId, $visited = [], $depth = 0)
    {
        // Prevent infinite loops and excessive depth
        if ($depth > 10 || in_array($managerId, $visited)) {
            return true;
        }
        
        $visited[] = $managerId;
        
        // Direct circular reference check
        if ($managerId == $userId) {
            return true;
        }
        
        // Get all employees that report to the proposed manager
        $managerReports = User::where('manager_id', $managerId)->pluck('id')->toArray();
        
        // Check if the user being assigned is already managing the proposed manager (direct or indirect)
        if (in_array($userId, $managerReports)) {
            return true;
        }
        
        // Recursively check each report's chain
        foreach ($managerReports as $reportId) {
            if ($this->detectCircularReference($userId, $reportId, $visited, $depth + 1)) {
                return true;
            }
        }
        
        // Check up the management chain
        $manager = User::find($managerId);
        if ($manager && $manager->manager_id) {
            if ($manager->manager_id == $userId) {
                return true;
            }
            
            return $this->detectCircularReference($userId, $manager->manager_id, $visited, $depth + 1);
        }
        
        return false;
    }
    
    /**
     * Check if manager is active and available for assignment
     */
    protected function isManagerActive($manager)
    {
        // Basic activity checks
        if (!$manager) {
            return false;
        }
        
        // Could be enhanced with additional checks like:
        // - Last login date
        // - Account status
        // - Employment status
        // For now, just check if they exist and have valid role
        return $manager->canBeManager();
    }
    
    /**
     * Check if manager has exceeded capacity for direct reports
     */
    protected function exceedsManagerCapacity($manager)
    {
        $currentReports = User::where('manager_id', $manager->id)->count();
        $maxReports = $this->getMaxDirectReports();
        
        // If editing existing user, don't count them in the capacity check
        if ($this->editingUserId) {
            $existingUser = User::find($this->editingUserId);
            if ($existingUser && $existingUser->manager_id == $manager->id) {
                $currentReports--; // Don't count the user being edited
            }
        }
        
        return $currentReports >= $maxReports;
    }
    
    /**
     * Get maximum direct reports allowed per manager
     */
    protected function getMaxDirectReports()
    {
        // Could be made configurable via settings
        return config('app.max_direct_reports', 20);
    }
    
    /**
     * Check if department alignment is required
     */
    protected function requiresDepartmentAlignment()
    {
        // Could be made configurable via settings
        return config('app.require_department_alignment', false);
    }
    
    /**
     * Validate department alignment between user and manager
     */
    protected function validateDepartmentAlignment($manager)
    {
        // CEOs can manage across departments
        if ($manager->isCEO()) {
            return true;
        }
        
        // Check if manager's department matches user's department
        return $manager->department === $this->department;
    }
    
    /**
     * Validate role hierarchy rules
     */
    protected function validateRoleHierarchy($manager)
    {
        // Define valid manager-employee role combinations
        $validHierarchy = [
            'employee' => ['manager', 'ceo'],
            'manager' => ['ceo'], // Managers can only report to CEO
            'hr' => ['ceo'], // HR typically reports to CEO
            'ceo' => [], // CEO doesn't report to anyone
        ];
        
        $userRole = $this->role;
        $managerRole = $manager->role;
        
        return isset($validHierarchy[$userRole]) && 
               in_array($managerRole, $validHierarchy[$userRole]);
    }
    
    /**
     * Get detailed validation errors for manager assignment
     */
    public function getManagerAssignmentErrors($managerId)
    {
        $errors = [];
        
        if (!$managerId) {
            return $errors; // No manager is valid
        }
        
        $manager = User::find($managerId);
        
        if (!$manager) {
            $errors[] = 'Manager not found';
            return $errors;
        }
        
        if (!$manager->canBeManager()) {
            $errors[] = 'Invalid manager role: ' . ucfirst($manager->role);
        }
        
        if ($this->editingUserId && $managerId == $this->editingUserId) {
            $errors[] = 'Self-assignment not allowed';
        }
        
        if ($this->editingUserId && $this->detectCircularReference($this->editingUserId, $managerId)) {
            $errors[] = 'Would create circular reporting relationship';
        }
        
        if ($this->exceedsManagerCapacity($manager)) {
            $errors[] = 'Manager has reached maximum capacity (' . $this->getMaxDirectReports() . ' direct reports)';
        }
        
        if ($this->requiresDepartmentAlignment() && !$this->validateDepartmentAlignment($manager)) {
            $errors[] = 'Department alignment required';
        }
        
        if (!$this->validateRoleHierarchy($manager)) {
            $errors[] = 'Invalid role hierarchy';
        }
        
        return $errors;
    }


    public function render()
    {
        return view('livewire.h-r-user-manager');
    }
    
    // Add click outside handler for manager dropdown
    public function clickOutside()
    {
        $this->closeManagerDropdown();
    }
}