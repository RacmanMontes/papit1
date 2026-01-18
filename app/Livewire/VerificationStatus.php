<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class VerificationStatus extends Component
{
    public function mount()
    {
        // Optional: You can add any initialization logic here
    }
    
    public function render()
    {
        $user = Auth::user();
        
        return view('livewire.verification-status', [
            'user' => $user,
        ])->layout('layouts.app');
    }
}