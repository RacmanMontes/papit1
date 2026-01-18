<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Jab;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;

class FindJobs extends Component
{
    public $search = '';
    public $job_type = '';
    public $location = '';
    public $min_wage = '';
    public $max_wage = '';
    
    public $jobTypes = ['Harvesting', 'Planting', 'Irrigation', 'Weeding', 'Other'];
    public $appliedJobIds = [];

    protected $listeners = ['jobApplied' => 'loadAppliedJobs'];

    public function mount()
    {
        $this->loadAppliedJobs();
    }

    public function loadAppliedJobs()
    {
        $this->appliedJobIds = JobApplication::where('user_id', Auth::id())
            ->pluck('job_id')
            ->toArray();
    }

    public function applyForJob($jobId)
    {
        // Check if already applied
        if (in_array($jobId, $this->appliedJobIds)) {
            session()->flash('error', 'You have already applied for this job.');
            return;
        }

        // Create application
        JobApplication::create([
            'user_id' => Auth::id(),
            'job_id' => $jobId,
            'status' => 'pending'
        ]);

        // Update applied jobs list
        $this->loadAppliedJobs();
        
        // Dispatch event
        $this->dispatch('jobApplied');
        
        session()->flash('message', 'Successfully applied for the job!');
    }
    
    public function clearFilters()
    {
        $this->reset(['search', 'job_type', 'location', 'min_wage', 'max_wage']);
    }

    public function render()
    {
        // FIXED: Use 'approved' status (or multiple statuses)
        $query = Jab::query()->where('status', 'approved'); // Changed from 'open'

        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', "%{$this->search}%")
                  ->orWhere('description', 'like', "%{$this->search}%");
            });
        }

        if ($this->job_type) {
            $query->where('job_type', $this->job_type);
        }

        if ($this->location) {
            $query->where('location', 'like', "%{$this->location}%");
        }

        if ($this->min_wage) {
            $query->where('wage', '>=', $this->min_wage);
        }

        if ($this->max_wage) {
            $query->where('wage', '<=', $this->max_wage);
        }

        $jobs = $query->latest()->get();

        return view('livewire.user.find-jobs', compact('jobs'))->layout('layouts.app');
    }
}