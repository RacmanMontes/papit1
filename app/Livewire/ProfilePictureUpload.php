<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilePictureUpload extends Component
{
    use WithFileUploads;
    
    // Initialize ALL public properties
    public $photo = null;
    public $profilePictureUrl = null;
    public $uploadError = '';
    public $isUploading = false;
    public $tempPreview = null;

    protected $rules = [
        'photo' => 'required|image|max:5120', // 5MB max
    ];

    public function mount()
    {
        \Log::info('ProfilePictureUpload mounted');
        $this->uploadError = '';
        
        // Load user's profile picture
        $user = Auth::user();
        if ($user) {
            $this->profilePictureUrl = $this->getProfilePictureUrl($user);
            \Log::info('User profile picture URL: ' . $this->profilePictureUrl);
        }
    }

    private function getProfilePictureUrl($user)
    {
        if (!$user->profile_picture) {
            return $user->getDefaultAvatar();
        }

        // For public storage
        if (Storage::disk('public')->exists($user->profile_picture)) {
            return Storage::disk('public')->url($user->profile_picture);
        }
        
        return $user->getDefaultAvatar();
    }

    public function updatedPhoto()
    {
        \Log::info('Photo updated, validating...');
        $this->resetErrorBag();
        $this->uploadError = '';
        
        try {
            $this->validateOnly('photo');
            
            // Create preview
            if ($this->photo) {
                $this->tempPreview = $this->photo->temporaryUrl();
                \Log::info('Created temporary preview');
            }
        } catch (\Exception $e) {
            \Log::error('Validation error: ' . $e->getMessage());
            $this->uploadError = 'Invalid image: ' . $e->getMessage();
        }
    }

   public function save()
{
    \Log::info('Save method called');
    $this->resetErrorBag();
    $this->uploadError = '';
    
    try {
        $this->validate();
    } catch (\Exception $e) {
        \Log::error('Validation error: ' . $e->getMessage());
        $this->uploadError = 'Please select a valid image file.';
        return;
    }
    
    try {
        $this->isUploading = true;
        $user = Auth::user();
        
        \Log::info('Starting upload for user: ' . $user->id);
        
        // Delete old profile picture if exists
        if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
            \Log::info('Deleting old profile picture: ' . $user->profile_picture);
            Storage::disk('public')->delete($user->profile_picture);
        }
        
        // Generate unique filename
        $extension = $this->photo->extension();
        $filename = 'user_' . $user->id . '_' . time() . '.' . $extension; // CHANGED: removed 'profile-pictures/'
        \Log::info('Generated filename: ' . $filename);
        
        // Store the image
        $path = $this->photo->storeAs('profile-pictures', $filename, 'public'); // CHANGED: store in 'profile-pictures' directory
        \Log::info('Image stored at: ' . $path);
        
        // Update user record
        \Log::info('Updating user record with path: ' . $path);
        $user->profile_picture = $path;
        $user->save();
        
        // Get URL for public storage
        $this->profilePictureUrl = Storage::disk('public')->url($path);
        \Log::info('New profile picture URL: ' . $this->profilePictureUrl);
        
        // Reset temporary data
        $this->photo = null;
        $this->tempPreview = null;
        
        // Dispatch events
        $this->dispatch('profilePictureSaved');
        
        // Show success message
        session()->flash('profile-picture-success', 'Profile picture updated successfully!');
        \Log::info('Profile picture saved successfully');

    } catch (\Exception $e) {
        \Log::error('Profile picture upload error: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        $this->uploadError = 'Failed to upload image. Error: ' . $e->getMessage();
    } finally {
        $this->isUploading = false;
    }
}

    public function removeProfilePicture()
    {
        \Log::info('removeProfilePicture method called');
        $this->uploadError = '';
        $user = Auth::user();
        
        if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
            \Log::info('Removing profile picture: ' . $user->profile_picture);
            Storage::disk('public')->delete($user->profile_picture);
        }
        
        $user->profile_picture = null;
        $user->save();
        
        // Use default avatar
        $this->profilePictureUrl = $user->getDefaultAvatar();
        $this->photo = null;
        $this->tempPreview = null;
        
        $this->dispatch('profilePictureRemoved');
        
        session()->flash('profile-picture-success', 'Profile picture removed successfully!');
        \Log::info('Profile picture removed successfully');
    }

    public function cancelUpload()
    {
        \Log::info('cancelUpload method called');
        $this->uploadError = '';
        $this->reset(['photo', 'tempPreview']);
    }
    
    public function render()
    {
        \Log::info('ProfilePictureUpload render called');
        return view('livewire.profile-picture-upload');
    }
}