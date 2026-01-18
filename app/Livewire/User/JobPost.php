<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Jab;

class JobPost extends Component
{
    public $title, $description, $job_type;
    public $start_date, $duration_days, $wage;
    public $location, $latitude, $longitude;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'job_type' => 'required|string|max:255',
        'start_date' => 'required|date',
        'duration_days' => 'required|integer|min:1',
        'wage' => 'required|numeric|min:0',
        'location' => 'required|string|max:255',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ];

    public function postJob()
    {
        $this->validate();

        // ✅ TEMP DEBUG (safe)
        
        dd([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'description' => $this->description,
            'job_type' => $this->job_type,
            'start_date' => $this->start_date,
            'duration_days' => $this->duration_days,
            'wage' => $this->wage,
            'location' => $this->location,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ]);
        

        Jab::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'description' => $this->description,
            'job_type' => $this->job_type,
            'start_date' => $this->start_date,
            'duration_days' => $this->duration_days,
            'wage' => $this->wage,
            'location' => $this->location,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'status' => 'pending',
        ]);

        session()->flash('message', 'Job posted successfully!');

        $this->reset([
            'title',
            'description',
            'job_type',
            'start_date',
            'duration_days',
            'wage',
            'location',
            'latitude',
            'longitude'
        ]);
    }
    

    public function render()
    {
        return view('livewire.user.job-post')
            ->layout('layouts.app');
    }
}
