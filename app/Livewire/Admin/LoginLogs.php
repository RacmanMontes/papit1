<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\LoginLog;

class LoginLogs extends Component
{
    public function render()
    {
        return view('livewire.admin.login-logs', [
            'logs' => LoginLog::with('user')->latest()->paginate(20)
        ])->layout('layouts.app');
    }
}
