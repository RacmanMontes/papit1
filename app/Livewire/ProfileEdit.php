<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileEdit extends Component
{
    public $user;
    public $name;
    public $email;
    public $phone;
    public $location;
    public $bio;
    public $skills;
    public $experience;

    protected $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'location' => 'nullable|string|max:255',
        'bio' => 'nullable|string|max:1000',
        'skills' => 'nullable|string',
        'experience' => 'nullable|string',
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->phone = $this->user->phone ?? '';
        $this->location = $this->user->location ?? '';
        $this->bio = $this->user->bio ?? '';
        $this->skills = is_array($this->user->skills) ? implode(', ', $this->user->skills) : ($this->user->skills ?? '');
        $this->experience = $this->user->experience ?? '';
    }

    public function save()
    {
        $this->validate();

        // Convert skills from string to array
        $skillsArray = $this->skills ? array_map('trim', explode(',', $this->skills)) : [];

        $this->user->update([
            'name' => $this->name,
            'phone' => $this->phone,
            'location' => $this->location,
            'bio' => $this->bio,
            'skills' => $skillsArray,
            'experience' => $this->experience,
        ]);

        session()->flash('message', 'Profile updated successfully!');
    }

    public function render()
    {
        return view('livewire.profile-edit');
    }
}