<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use App\Models\Jab;
use App\Models\JobApplication;

class SystemMaintenance extends Component
{
    public $message = '';

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        $this->message = 'System cache cleared successfully!';
    }

    public function resetJobs()
    {
        Jab::truncate();
        JobApplication::truncate();
        $this->message = 'All jobs and applications have been reset.';
    }

    public function render()
    {
        return view('livewire.admin.system-maintenance', [
            'totalUsers' => User::count(),
            'totalJobs' => Jab::count(),
            'totalApplications' => JobApplication::count(),
        ])->layout('layouts.app');
    }
}
