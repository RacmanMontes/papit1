<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MyApplications extends Component
{
    // Add polling
    protected $listeners = ['application-updated' => '$refresh'];
    
    public function render()
    {
        // Now we can use the relationship since it's defined in User model
        $user = Auth::user();
        
        // Load applications with job details
        $applications = $user->jobApplications()
            ->with('job')
            ->latest()
            ->get();
            
        Log::info('MyApplications rendered', [
            'user_id' => $user->id,
            'applications_count' => $applications->count(),
            'statuses' => $applications->pluck('status')->toArray()
        ]);

        return view('livewire.user.my-applications', compact('applications'))
               ->layout('layouts.app');
    }
}