<?php

namespace App\Livewire;

use Livewire\Component;

class VerificationRequired extends Component
{
    public function render()
    {
        return view('livewire.verification-required')->layout('layouts.app');
    }
}