<div>
    <!-- Profile Toggle Button (Fixed Position) -->
    <button wire:click="toggleSidebar" 
            class="fixed top-20 right-4 z-50 bg-orange-500 hover:bg-orange-600 text-white p-3 rounded-full shadow-lg transition-all duration-300 transform hover:scale-110">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            @if($isOpen)
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            @else
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            @endif
        </svg>
    </button>

    <!-- Profile Sidebar -->
    <div class="profile-sidebar fixed top-0 right-0 h-full w-80 bg-white shadow-2xl transform transition-transform duration-300 ease-in-out z-40 {{ $isOpen ? 'translate-x-0' : 'translate-x-full' }}">
        <!-- Sidebar Header -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">My Profile</h3>
                <button wire:click="toggleEdit" 
                        class="bg-white/20 hover:bg-white/30 p-2 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($isEditing)
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        @endif
                    </svg>
                </button>
            </div>

            <!-- Profile Picture Section -->
            <div class="flex flex-col items-center">
                @if($isEditing)
                    <!-- Edit Mode Profile Picture -->
                    <div class="relative mb-4">
                        @if($profilePicture)
                            <img src="{{ $profilePicture->temporaryUrl() }}" 
                                 alt="Profile Preview" 
                                 class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg">
                        @elseif($currentProfilePicture)
                            <img src="{{ Storage::url($currentProfilePicture) }}" 
                                 alt="Profile Picture" 
                                 class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg">
                        @else
                            <div class="w-20 h-20 rounded-full bg-white/20 border-4 border-white shadow-lg flex items-center justify-center">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        @endif
                        
                        <!-- Upload Button -->
                        <label for="profilePictureInput" class="absolute -bottom-2 -right-2 bg-white text-orange-500 p-2 rounded-full shadow-lg cursor-pointer hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" wire:loading.remove wire:target="profilePicture">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" wire:loading wire:target="profilePicture">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </label>
                        <input type="file" id="profilePictureInput" wire:model="profilePicture" accept="image/*" class="hidden">
                        
                        <!-- Upload Progress -->
                        <div wire:loading wire:target="profilePicture" class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 text-xs text-white bg-black/50 px-2 py-1 rounded whitespace-nowrap">
                            Uploading...
                        </div>
                        
                        @error('profilePicture')
                            <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 text-xs text-red-500 bg-white px-2 py-1 rounded shadow whitespace-nowrap">
                                {{ $message }}
                            </div>
                        @enderror
                        
                        @if($currentProfilePicture)
                            <button wire:click="removeProfilePicture" 
                                    class="absolute -top-2 -right-2 bg-red-500 text-white p-1 rounded-full shadow-lg hover:bg-red-600 transition-colors">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                @else
                    <!-- View Mode Profile Picture -->
                    @if($currentProfilePicture)
                        <img src="{{ Storage::url($currentProfilePicture) }}" 
                             alt="Profile Picture" 
                             class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg mb-4"
                             wire:key="profile-pic-{{ $currentProfilePicture }}">
                    @else
                        <div class="w-20 h-20 rounded-full bg-white/20 border-4 border-white shadow-lg flex items-center justify-center mb-4">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    @endif
                @endif

                <!-- User Name -->
                @if($isEditing)
                    <input type="text" wire:model="name" 
                           class="text-center text-lg font-semibold bg-white/20 border border-white/30 rounded-lg px-3 py-1 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50"
                           placeholder="Your Name">
                @else
                    <h4 class="text-lg font-semibold text-center">{{ $name }}</h4>
                @endif
                
                <p class="text-orange-100 text-sm">{{ ucfirst(auth()->user()->role) }}</p>
                <p class="text-orange-100 text-xs">{{ auth()->user()->department }}</p>
            </div>
        </div>

        <!-- Sidebar Content -->
        <div class="p-6 overflow-y-auto h-full pb-32">
            @if(session()->has('profile-message'))
                <div class="mb-4 p-3 bg-green-100 border border-green-300 rounded-lg">
                    <p class="text-green-800 text-sm">{{ session('profile-message') }}</p>
                </div>
            @endif

            @if($isEditing)
                <!-- Edit Form -->
                <form wire:submit.prevent="updateProfile" class="space-y-4">
                    <!-- Bio -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                        <textarea wire:model="bio" 
                                  rows="3" 
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent resize-none"
                                  placeholder="Tell us about yourself..."></textarea>
                        @error('bio') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input type="text" wire:model="phone" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                               placeholder="+1 (555) 123-4567">
                        @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                        <input type="date" wire:model="dateOfBirth" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                        @error('dateOfBirth') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Location -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <input type="text" wire:model="location" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                               placeholder="City, Country">
                        @error('location') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-4">
                        <button type="submit" 
                                wire:loading.attr="disabled"
                                wire:target="updateProfile"
                                class="flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2 px-4 rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" wire:loading wire:target="updateProfile">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="updateProfile">Save Changes</span>
                            <span wire:loading wire:target="updateProfile">Saving...</span>
                        </button>
                        <button type="button" wire:click="toggleEdit"
                                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg font-medium transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            @else
                <!-- View Mode -->
                <div class="space-y-4">
                    <!-- Quick Stats -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h5 class="font-medium text-gray-900 mb-3">Quick Stats</h5>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Member Since</span>
                                <span class="font-medium">{{ auth()->user()->created_at->format('M Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Login</span>
                                <span class="font-medium">{{ auth()->user()->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Info -->
                    @if($bio || $phone || $dateOfBirth || $location)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h5 class="font-medium text-gray-900 mb-3">Personal Info</h5>
                            <div class="space-y-3 text-sm">
                                @if($bio)
                                    <div>
                                        <span class="text-gray-600 block mb-1">Bio</span>
                                        <p class="text-gray-900">{{ $bio }}</p>
                                    </div>
                                @endif
                                
                                @if($phone)
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        <span class="text-gray-900">{{ $phone }}</span>
                                    </div>
                                @endif
                                
                                @if($dateOfBirth)
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-gray-900">{{ \Carbon\Carbon::parse($dateOfBirth)->format('M d, Y') }}</span>
                                    </div>
                                @endif
                                
                                @if($location)
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="text-gray-900">{{ $location }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h5 class="font-medium text-gray-900 mb-3">Quick Actions</h5>
                        <div class="space-y-2">
                            <a href="{{ route('dashboard') }}" 
                               class="flex items-center gap-3 p-2 text-gray-700 hover:bg-white rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span class="text-sm">Dashboard</span>
                            </a>
                            
                            @if(auth()->user()->role === 'employee')
                                <a href="{{ route('appraisals.create') }}" 
                                   class="flex items-center gap-3 p-2 text-gray-700 hover:bg-white rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                    </svg>
                                    <span class="text-sm">My Appraisals</span>
                                </a>
                            @endif
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="w-full flex items-center gap-3 p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span class="text-sm">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Blurred Backdrop Overlay -->
    @if($isOpen)
        <div class="profile-overlay fixed inset-0 bg-black/20 backdrop-blur-sm z-30 transition-all duration-300" wire:click="toggleSidebar"></div>
    @endif
</div>