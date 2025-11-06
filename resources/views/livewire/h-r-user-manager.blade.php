<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Employee Management</h2>
            <p class="text-gray-600">Create, manage, and delete employee accounts</p>
        </div>
        <button wire:click="$set('showCreateForm', true)" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            Create New Employee
        </button>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- User Credentials Display -->
    @if (session()->has('user_credentials'))
        @php $credentials = session('user_credentials'); @endphp
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <h3 class="font-semibold text-yellow-800 mb-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                </svg>
                New User Credentials
            </h3>
            <div class="bg-white rounded p-3 font-mono text-sm">
                <p><strong>Name:</strong> {{ $credentials['name'] }}</p>
                <p><strong>Email:</strong> {{ $credentials['email'] }}</p>
                <p><strong>Password:</strong> {{ $credentials['password'] }}</p>
            </div>
            <p class="text-yellow-700 text-sm mt-2 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                Save these credentials! The password won't be shown again.
            </p>
        </div>
    @endif

    <!-- Create/Edit User Form -->
    @if($showCreateForm || $showEditForm)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">
                {{ $showEditForm ? 'Edit Employee' : 'Create New Employee' }}
            </h3>
            
            <form wire:submit.prevent="{{ $showEditForm ? 'updateUser' : 'createUser' }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                        <input type="text" wire:model="name" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="John Doe">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                        <input type="email" wire:model="email" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="john.doe@company.com">
                        @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                        <select wire:model="role" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="employee">Employee</option>
                            <option value="manager">Manager</option>
                            <option value="hr">HR</option>
                            <option value="ceo">CEO</option>
                        </select>
                        @error('role') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Department -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Department *</label>
                        <select wire:model="department" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Department</option>
                            <option value="Tech Department">Tech Department</option>
                            <option value="Finance Department">Finance Department</option>
                            <option value="Marketing Department">Marketing Department</option>
                            <option value="Human Resources">Human Resources</option>
                            <option value="Executive">Executive</option>
                        </select>
                        @error('department') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Manager -->
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Manager (Optional)</label>
                    
                    <!-- Manager Selection Button -->
                    <button type="button" 
                            wire:click="openManagerDropdown"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-left focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white hover:bg-gray-50 flex items-center justify-between">
                        <span class="truncate">{{ $this->getSelectedManagerName() }}</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Enhanced Dropdown -->
                    @if($showManagerDropdown)
                        <div class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-80 overflow-hidden"
                             x-data 
                             x-on:click.outside="$wire.closeManagerDropdown()">
                            <!-- Search Input -->
                            <div class="p-3 border-b border-gray-200 bg-gray-50">
                                <div class="relative">
                                    <input type="text" 
                                           wire:model.live.debounce.300ms="managerSearchTerm"
                                           placeholder="Search managers by name, email, or department..."
                                           class="w-full pl-10 pr-10 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors duration-150"
                                           autocomplete="off">
                                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    @if($managerSearchTerm)
                                        <button type="button" 
                                                wire:click="$set('managerSearchTerm', '')"
                                                class="absolute right-3 top-2.5 w-4 h-4 text-gray-400 hover:text-gray-600">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                                @if($managerSearchTerm && strlen($managerSearchTerm) < 2)
                                    <p class="text-xs text-gray-500 mt-1">Type at least 2 characters to search</p>
                                @endif
                            </div>
                            
                            <!-- Loading State -->
                            @if($loadingManagers)
                                <div class="p-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <svg class="w-5 h-5 animate-spin text-blue-500" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="text-sm text-gray-600">Loading managers...</span>
                                    </div>
                                </div>
                            @else
                                <!-- Manager Options -->
                                <div class="max-h-60 overflow-y-auto">
                                    <!-- No Manager Option -->
                                    <button type="button" 
                                            wire:click="selectManager('')"
                                            class="w-full px-4 py-3 text-left hover:bg-gray-50 focus:bg-gray-50 focus:outline-none border-b border-gray-100 last:border-b-0">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">No Manager</div>
                                                <div class="text-sm text-gray-500">Employee reports directly to CEO</div>
                                            </div>
                                        </div>
                                    </button>
                                    
                                    <!-- Manager Results -->
                                    @if(count($managerSearchResults) > 0)
                                        @foreach($managerSearchResults as $manager)
                                            <button type="button" 
                                                    wire:click="selectManager({{ $manager['id'] }})"
                                                    class="w-full px-4 py-3 text-left hover:bg-gray-50 focus:bg-gray-50 focus:outline-none border-b border-gray-100 last:border-b-0 transition-colors duration-150 {{ $manager_id == $manager['id'] ? 'bg-blue-50 border-blue-200' : '' }}">
                                                <div class="flex items-center">
                                                    <!-- Avatar -->
                                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3 relative">
                                                        <span class="text-white text-sm font-medium">
                                                            {{ strtoupper(substr($manager['name'], 0, 1)) }}
                                                        </span>
                                                        <!-- Availability Status Indicator -->
                                                        @if(isset($manager['availability_status']))
                                                            <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full border-2 border-white
                                                                @if($manager['availability_status'] === 'available') bg-green-400
                                                                @elseif($manager['availability_status'] === 'moderate') bg-yellow-400
                                                                @else bg-red-400 @endif"
                                                                title="@if($manager['availability_status'] === 'available') Available ({{ $manager['direct_reports_count'] ?? 0 }} reports)
                                                                @elseif($manager['availability_status'] === 'moderate') Moderate load ({{ $manager['direct_reports_count'] ?? 0 }} reports)
                                                                @else High load ({{ $manager['direct_reports_count'] ?? 0 }} reports) @endif">
                                                            </span>
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Manager Info -->
                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex items-center space-x-2 mb-1">
                                                            <span class="font-medium text-gray-900 truncate">{{ $manager['name'] }}</span>
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium 
                                                                @if($manager['role'] === 'ceo') bg-purple-100 text-purple-800
                                                                @else bg-green-100 text-green-800 @endif">
                                                                {{ ucfirst($manager['role']) }}
                                                            </span>
                                                        </div>
                                                        <div class="text-sm text-gray-500 truncate">
                                                            {{ $manager['email'] }}
                                                            @if($manager['department'])
                                                                • {{ $manager['department'] }}
                                                            @endif
                                                        </div>
                                                        @if(isset($manager['direct_reports_count']) && $manager['direct_reports_count'] > 0)
                                                            <div class="text-xs text-gray-400 mt-1">
                                                                {{ $manager['direct_reports_count'] }} direct report{{ $manager['direct_reports_count'] !== 1 ? 's' : '' }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Availability Badge -->
                                                    @if(isset($manager['availability_status']))
                                                        <div class="mr-2">
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                                @if($manager['availability_status'] === 'available') bg-green-100 text-green-700
                                                                @elseif($manager['availability_status'] === 'moderate') bg-yellow-100 text-yellow-700
                                                                @else bg-red-100 text-red-700 @endif">
                                                                @if($manager['availability_status'] === 'available') Available
                                                                @elseif($manager['availability_status'] === 'moderate') Moderate
                                                                @else Busy @endif
                                                            </span>
                                                        </div>
                                                    @endif
                                                    
                                                    <!-- Selected Indicator -->
                                                    @if($manager_id == $manager['id'])
                                                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                            </button>
                                        @endforeach
                                        
                                        <!-- Results Count -->
                                        @if(count($managerSearchResults) >= 50)
                                            <div class="px-4 py-2 bg-yellow-50 border-t border-yellow-200">
                                                <p class="text-xs text-yellow-700 flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Showing first 50 results. Refine your search for more specific results.
                                                </p>
                                            </div>
                                        @endif
                                    @else
                                        <div class="p-4 text-center">
                                            <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                            <p class="text-sm text-gray-500">
                                                @if($managerSearchTerm)
                                                    No managers found matching "{{ $managerSearchTerm }}"
                                                @else
                                                    No managers available. Create users with 'manager' or 'ceo' roles first.
                                                @endif
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                            
                            <!-- Close Button -->
                            <div class="p-3 border-t border-gray-200 bg-gray-50">
                                <button type="button" 
                                        wire:click="closeManagerDropdown"
                                        class="w-full text-center text-sm text-gray-600 hover:text-gray-800">
                                    Close
                                </button>
                            </div>
                        </div>
                    @endif
                    
                    @error('manager_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Password {{ $showEditForm ? '(Leave blank to keep current)' : '*' }}
                    </label>
                    <div class="flex space-x-2">
                        <input type="text" wire:model="password" 
                               class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="{{ $showEditForm ? 'Enter new password or leave blank' : 'Auto-generated or custom' }}">
                        <button type="button" wire:click="generatePassword" 
                                class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 rounded-lg text-sm">
                            Generate
                        </button>
                    </div>
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex space-x-3 pt-4">
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        {{ $showEditForm ? 'Update Employee' : 'Create Employee' }}
                    </button>
                    <button type="button" wire:click="resetForm" 
                            class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" wire:model.live="searchTerm" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Name or email...">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Role</label>
                <select wire:model.live="filterRole" 
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Roles</option>
                    <option value="employee">Employee</option>
                    <option value="manager">Manager</option>
                    <option value="hr">HR</option>
                    <option value="ceo">CEO</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Department</label>
                <select wire:model.live="filterDepartment" 
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Departments</option>
                    @foreach($this->getDepartments() as $dept)
                        <option value="{{ $dept }}">{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button wire:click="loadUsers" 
                        class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg w-full">
                    Refresh
                </button>
            </div>
        </div>
    </div>

    <!-- Users List -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold">Employees ({{ $users->count() }})</h3>
        </div>
        
        @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Manager</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if($user->role === 'ceo') bg-purple-100 text-purple-800
                                        @elseif($user->role === 'hr') bg-blue-100 text-blue-800
                                        @elseif($user->role === 'manager') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $user->department }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $user->manager->name ?? 'No Manager' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $user->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <button wire:click="viewEmployeePerformance({{ $user->id }})" 
                                            wire:loading.attr="disabled"
                                            wire:target="viewEmployeePerformance({{ $user->id }})"
                                            class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-3 py-1 rounded-lg text-xs font-medium shadow-sm transition-all duration-200 disabled:opacity-50">
                                        <span wire:loading.remove wire:target="viewEmployeePerformance({{ $user->id }})" class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4"></path>
                                            </svg>
                                            View Performance
                                        </span>
                                        <span wire:loading wire:target="viewEmployeePerformance({{ $user->id }})" class="flex items-center gap-2">
                                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Loading...
                                        </span>
                                    </button>
                                    <button wire:click="editUser({{ $user->id }})" 
                                            class="text-blue-600 hover:text-blue-900">Edit</button>
                                    <button wire:click="resetPassword({{ $user->id }})" 
                                            class="text-yellow-600 hover:text-yellow-900">Reset Password</button>
                                    @if($user->id !== auth()->id())
                                        <button wire:click="deleteUser({{ $user->id }})" 
                                                onclick="return confirm('Are you sure you want to delete {{ $user->name }}? This action cannot be undone.')"
                                                class="text-red-600 hover:text-red-900">Delete</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <p class="text-gray-500">No employees found.</p>
            </div>
        @endif
    </div>

    <!-- Employee Performance Modal -->
    @if($showPerformanceModal && $selectedEmployee)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" wire:click="closePerformanceModal">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white" wire:click.stop>
                <!-- Modal Header -->
                <div class="flex justify-between items-center pb-4 border-b">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $selectedEmployee->name }}'s Performance Overview</h3>
                        <p class="text-gray-600">{{ $selectedEmployee->department }} • {{ ucfirst($selectedEmployee->role) }}</p>
                    </div>
                    <button wire:click="closePerformanceModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Performance Content -->
                <div class="mt-6 space-y-6">
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 rounded-lg p-4 text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $employeeStats['total_appraisals'] ?? 0 }}</div>
                            <div class="text-sm text-gray-600">Total Appraisals</div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $employeeStats['completed_appraisals'] ?? 0 }}</div>
                            <div class="text-sm text-gray-600">Completed</div>
                        </div>
                        <div class="bg-orange-50 rounded-lg p-4 text-center">
                            <div class="text-2xl font-bold text-orange-600">{{ number_format($employeeStats['avg_score'] ?? 0, 1) }}</div>
                            <div class="text-sm text-gray-600">Average Score</div>
                        </div>
                        <div class="bg-purple-50 rounded-lg p-4 text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ $employeeStats['total_goals'] ?? 0 }}</div>
                            <div class="text-sm text-gray-600">OKRs Set</div>
                        </div>
                    </div>

                    <!-- Recent Appraisals -->
                    @if($employeeAppraisals && $employeeAppraisals->count() > 0)
                        <div class="bg-white border rounded-lg">
                            <div class="px-6 py-4 border-b">
                                <h4 class="text-lg font-semibold text-gray-900">Recent Appraisals</h4>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Score</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager Rating</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($employeeAppraisals as $appraisal)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    {{ $appraisal->template->name ?? 'N/A' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                        @if($appraisal->status === 'completed') bg-green-100 text-green-800
                                                        @elseif($appraisal->status === 'submitted') bg-blue-100 text-blue-800
                                                        @elseif($appraisal->status === 'hr_review') bg-purple-100 text-purple-800
                                                        @elseif($appraisal->status === 'ceo_review') bg-indigo-100 text-indigo-800
                                                        @else bg-gray-100 text-gray-800 @endif">
                                                        {{ ucfirst(str_replace('_', ' ', $appraisal->status)) }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $appraisal->total_score ? number_format($appraisal->total_score, 1) : 'N/A' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $appraisal->manager_overall_rating ?? 'N/A' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $appraisal->submitted_at ? $appraisal->submitted_at->format('M d, Y') : 'Not submitted' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                    <a href="{{ route('appraisals.view', $appraisal->id) }}" 
                                                       class="text-orange-600 hover:text-orange-900">View Details</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-lg p-8 text-center">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4"></path>
                            </svg>
                            <p class="text-gray-600">No appraisals found for this employee.</p>
                        </div>
                    @endif

                    <!-- OKRs/Goals -->
                    @if($employeeGoals && $employeeGoals->count() > 0)
                        <div class="bg-white border rounded-lg">
                            <div class="px-6 py-4 border-b">
                                <h4 class="text-lg font-semibold text-gray-900">Current OKRs (Objectives & Key Results)</h4>
                            </div>
                            <div class="p-6">
                                <div class="space-y-6">
                                    @foreach($employeeGoals as $employeeGoal)
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <div class="flex justify-between items-start mb-3">
                                                <div>
                                                    <h5 class="font-medium text-gray-900">{{ $employeeGoal->goalTemplate->name ?? 'Goal Set' }}</h5>
                                                    <p class="text-sm text-gray-500">{{ $employeeGoal->created_at->format('M d, Y') }}</p>
                                                </div>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    @if($employeeGoal->status === 'completed') bg-green-100 text-green-800
                                                    @elseif($employeeGoal->status === 'submitted') bg-blue-100 text-blue-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $employeeGoal->status)) }}
                                                </span>
                                            </div>
                                            
                                            @if($employeeGoal->goalItems && $employeeGoal->goalItems->count() > 0)
                                                <div class="space-y-3">
                                                    @foreach($employeeGoal->goalItems as $goalItem)
                                                        <div class="border-l-4 border-orange-400 pl-4 py-2 bg-white rounded">
                                                            <div class="flex justify-between items-start">
                                                                <div class="flex-1">
                                                                    <h6 class="font-medium text-gray-900">{{ $goalItem->title }}</h6>
                                                                    <p class="text-sm text-gray-600 mt-1">{{ $goalItem->description }}</p>
                                                                    @if($goalItem->success_criteria)
                                                                        <p class="text-xs text-gray-500 mt-1"><strong>Success Criteria:</strong> {{ $goalItem->success_criteria }}</p>
                                                                    @endif
                                                                    @if($goalItem->achievement_percentage)
                                                                        <div class="mt-2">
                                                                            <div class="flex items-center">
                                                                                <span class="text-xs text-gray-500 mr-2">Progress:</span>
                                                                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                                                                    <div class="bg-orange-500 h-2 rounded-full" style="width: {{ $goalItem->achievement_percentage }}%"></div>
                                                                                </div>
                                                                                <span class="text-xs text-gray-600 ml-2">{{ $goalItem->achievement_percentage }}%</span>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                                @if($goalItem->weightage)
                                                                    <span class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded">
                                                                        {{ $goalItem->weightage }}%
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="text-sm text-gray-500 italic">No specific goals defined yet.</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-lg p-8 text-center">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                            </svg>
                            <p class="text-gray-600">No OKRs found for this employee.</p>
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end pt-6 border-t mt-6">
                    <button wire:click="closePerformanceModal" 
                            class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <div class="text-2xl font-bold text-blue-600">{{ $users->where('role', 'employee')->count() }}</div>
            <div class="text-sm text-gray-600">Employees</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ $users->where('role', 'manager')->count() }}</div>
            <div class="text-sm text-gray-600">Managers</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <div class="text-2xl font-bold text-purple-600">{{ $users->where('role', 'hr')->count() }}</div>
            <div class="text-sm text-gray-600">HR Staff</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <div class="text-2xl font-bold text-indigo-600">{{ $users->pluck('department')->unique()->count() }}</div>
            <div class="text-sm text-gray-600">Departments</div>
        </div>
    </div>
</div>