<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Jab;

class JobModeration extends Component
{
    public function approve(Jab $job)
    {
        $job->update([
            'status' => 'approved',
        ]);
    }

    public function reject(Jab $job)
    {
        $job->update([
            'status' => 'rejected',
        ]);
    }

    public function delete(Jab $job)
    {
        $job->delete();
    }

    public function render()
    {
        return view('livewire.admin.job-moderation', [
            'jobs' => Jab::with('user')->latest()->get(),
        ])->layout('layouts.app');
    }
}
