<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\JobApplication;

class ApplicationReview extends Component
{
    public function approve(JobApplication $application)
    {
        $application->update(['status' => 'approved']);
    }

    public function reject(JobApplication $application)
    {
        $application->update(['status' => 'rejected']);
    }

    public function render()
    {
        return view('livewire.admin.application-review', [
            'applications' => JobApplication::with(['job', 'user'])->latest()->get(),
        ])->layout('layouts.app');
    }
}
