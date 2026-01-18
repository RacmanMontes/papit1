<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Jab;
use App\Models\JobApplication;

class Reports extends Component
{
    public function render()
    {
        return view('livewire.admin.reports', [
            'totalUsers' => User::count(),
            'totalAdmins' => User::where('role', 'admin')->count(),
            'totalJobs' => Jab::count(),
            'approvedJobs' => Jab::where('status', 'approved')->count(),
            'rejectedJobs' => Jab::where('status', 'rejected')->count(),
            'pendingJobs' => Jab::where('status', 'pending')->count(),
            'totalApplications' => JobApplication::count(),
            'approvedApplications' => JobApplication::where('status', 'approved')->count(),
            'rejectedApplications' => JobApplication::where('status', 'rejected')->count(),
            'pendingApplications' => JobApplication::where('status', 'pending')->count(),
        ])->layout('layouts.app'); // make sure this layout exists
    }
}
