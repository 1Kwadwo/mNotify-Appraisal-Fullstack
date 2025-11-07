<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileSidebar extends Component
{
    use WithFileUploads;

    public $isOpen = false;
    public $isEditing = false;
    public $profilePicture;
    public $name;
    public $bio;
    public $phone;
    public $dateOfBirth;
    public $location;
    public $currentProfilePicture;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->bio = $user->bio;
        $this->phone = $user->phone;
        $this->dateOfBirth = $user->date_of_birth;
        $this->location = $user->location;
        $this->currentProfilePicture = $user->profile_picture;
    }

    public function toggleSidebar()
    {
        $this->isOpen = !$this->isOpen;
        
        // Refresh user data when opening sidebar
        if ($this->isOpen) {
            $this->mount();
        }
    }

    public function toggleEdit()
    {
        $this->isEditing = !$this->isEditing;
        
        if (!$this->isEditing) {
            // Reset form when canceling edit
            $this->mount();
        }
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'dateOfBirth' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'profilePicture' => 'nullable|image|max:2048', // 2MB max
        ]);

        $user = Auth::user();
        
        // Handle profile picture upload
        if ($this->profilePicture) {
            // Delete old profile picture if exists
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            
            // Store new profile picture
            $path = $this->profilePicture->store('profile-pictures', 'public');
            $this->currentProfilePicture = $path;
        }

        // Update user data
        $user->update([
            'name' => $this->name,
            'bio' => $this->bio,
            'phone' => $this->phone,
            'date_of_birth' => $this->dateOfBirth,
            'location' => $this->location,
            'profile_picture' => $this->currentProfilePicture ?? $user->profile_picture,
        ]);

        // Refresh the user instance to get updated data
        $user->refresh();
        
        $this->isEditing = false;
        $this->profilePicture = null;
        
        session()->flash('profile-message', 'Profile updated successfully!');
        
        // Dispatch browser event to refresh the navigation avatar
        $this->dispatch('profile-updated');
        
        // Reload the page to refresh the navigation bar avatar
        $this->js('window.location.reload()');
    }

    public function removeProfilePicture()
    {
        $user = Auth::user();
        
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
            $user->update(['profile_picture' => null]);
            $this->currentProfilePicture = null;
        }
        
        session()->flash('profile-message', 'Profile picture removed successfully!');
    }

    public function render()
    {
        return view('livewire.profile-sidebar');
    }
}
