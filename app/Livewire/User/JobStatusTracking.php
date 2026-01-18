<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Jab; // This shows jobs posted by user
use Illuminate\Support\Facades\Auth;

class JobStatusTracking extends Component
{
    public $statusFilter = 'all';
    
    public function filterStatus($status)
    {
        $this->statusFilter = $status;
    }
    
    public function render()
    {
        // This shows jobs POSTED BY the user (not applied to)
        $query = Jab::where('user_id', Auth::id());
        
        // Apply status filter
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }
        
        $jobs = $query->latest()->get();
        
        return view('livewire.user.job-status-tracking', [
            'jobs' => $jobs // Pass as 'jobs', not 'applications'
        ])->layout('layouts.app');
    }
}