<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Jab;
use App\Models\JobApplication;

class JobFeed extends Component
{
    public function apply($jobId)
    {
        if (!auth()->check()) {
            session()->flash('error', 'Please login to apply for jobs.');
            return redirect()->route('login');
        }

        $job = Jab::findOrFail($jobId);

        if ($job->user_id === auth()->id()) {
            session()->flash('error', 'You cannot apply to your own job.');
            return;
        }

        // Check if job has available slots - THIS USES 'approved' IN JAB MODEL
        if (!$job->hasAvailableSlots()) {
            session()->flash('error', 'No available slots. This job is already full.');
            return;
        }

        $alreadyApplied = JobApplication::where('job_id', $jobId)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            session()->flash('error', 'You already applied to this job.');
            return;
        }

        JobApplication::create([
            'job_id' => $jobId,
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        session()->flash('success', 'Application submitted successfully!');
    }

    public function render()
    {
        return view('livewire.job-feed', [
            'jobs' => Jab::with('user')
                ->withCount([
                    'jobApplications',
                    'jobApplications as approved_applications_count' => function($query) {
                        $query->where('status', 'approved'); // ← CHANGE 'accepted' to 'approved'
                    }
                ])
                ->where('status', 'approved')
                ->latest()
                ->get(),
        ]);
    }
}