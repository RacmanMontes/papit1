<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ManageProfile extends Component
{
    public $skills;
    public $experience;
    public $location;

    public function mount()
    {
        $user = Auth::user();

        $this->skills = $user->skills;
        $this->experience = $user->experience;
        $this->location = $user->location;
    }

    protected $rules = [
        'skills' => 'nullable|string|max:1000',
        'experience' => 'nullable|string|max:1000',
        'location' => 'nullable|string|max:255',
    ];

    public function updateProfile()
    {
        $this->validate();

        Auth::user()->update([
            'skills' => $this->skills,
            'experience' => $this->experience,
            'location' => $this->location,
        ]);

        session()->flash('success', 'Profile updated successfully.');
    }

    public function render()
    {
        return view('livewire.profile.manage-profile');
    }
}
