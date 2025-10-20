<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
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
    
    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:employee,manager,hr,ceo',
            'department' => 'required|string|max:255',
            'manager_id' => 'nullable|exists:users,id',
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
        $this->validate();
        
        $user = User::findOrFail($this->editingUserId);
        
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
        
        $user->update($updateData);
        
        $this->resetForm();
        $this->loadUsers();
        
        session()->flash('message', 'User updated successfully!');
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
        
        // Check if user is a manager with direct reports
        $directReports = User::where('manager_id', $userId)->count();
        if ($directReports > 0) {
            session()->flash('error', "Cannot delete manager with {$directReports} direct reports. Reassign reports first.");
            return;
        }
        
        $userName = $user->name;
        $user->delete();
        
        $this->loadUsers();
        session()->flash('message', "User '{$userName}' deleted successfully.");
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

    public function getManagers()
    {
        return User::whereIn('role', ['manager', 'ceo'])->orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.h-r-user-manager');
    }
}