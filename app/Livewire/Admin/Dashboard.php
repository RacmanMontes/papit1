<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class Dashboard extends Component
{
    public function mount()
{
    abort_unless(auth()->user()->isAdmin(), 403);
}
    public function render()
    {
        return view('livewire.admin.dashboard')->layout('layouts.app');
    }
}
