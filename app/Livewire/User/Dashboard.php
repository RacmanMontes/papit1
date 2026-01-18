<?php

namespace App\Livewire\User;

use Livewire\Component;

class Dashboard extends Component
{
    public function mount()
{
    abort_unless(auth()->user()->isUser(), 403);
}
    public function render()
    {
        return view('livewire.user.dashboard')->layout('layouts.app');
    }
}
