<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;

class UserManagement extends Component
{
    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return;
        }

        $user->update([
            'is_admin' => ! $user->is_admin,
        ]);
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return;
        }

        $user->delete();
    }

    public function render()
    {
        return view('livewire.admin.user-management', [
            'users' => User::orderBy('created_at', 'desc')->get(),
        ])->layout('layouts.app'); // 👈 ADD THIS
    }
}
