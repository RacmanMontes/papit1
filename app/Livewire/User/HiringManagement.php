<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\JobApplication; // CORRECT MODEL
use App\Models\Jab;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HiringManagement extends Component
{
    public function updateStatus($applicationId, $status)
    {
        Log::info('=== UPDATE STATUS ===', [
            'app_id' => $applicationId,
            'status' => $status,
            'user' => Auth::user()->email,
            'model' => 'JobApplication' // Using correct model
        ]);

        // Validate status
        if (!in_array($status, ['approved', 'rejected'])) {
            session()->flash('error', 'Invalid status.');
            return;
        }

        try {
            // Find the JobApplication (THIS IS THE CORRECT MODEL)
            $application = JobApplication::find($applicationId);
            
            Log::info('Application found:', [
                'found' => !!$application,
                'id' => $application?->id,
                'current_status' => $application?->status,
                'job_id' => $application?->job_id
            ]);

            if (!$application) {
                session()->flash('error', "Application #{$applicationId} not found!");
                return;
            }

            // Check if application has a job
            if (!$application->job) {
                session()->flash('error', 'Application has no associated job.');
                return;
            }

            // Check ownership - user must own the job
            if ($application->job->user_id != Auth::id()) {
                session()->flash('error', 'You are not authorized to update this application.');
                return;
            }

            // Update status
            $application->status = $status;
            $saved = $application->save();
            
            Log::info('Save result:', [
                'saved' => $saved,
                'new_status' => $application->status,
                'updated_at' => $application->updated_at
            ]);

            if ($saved) {
                session()->flash('message', "Application status updated to {$status}!");
            } else {
                session()->flash('error', 'Failed to update status.');
            }

        } catch (\Exception $e) {
            Log::error('Update failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Get jobs posted by current user
        $jobs = Jab::where('user_id', Auth::id())
                   ->with([
                       'jobApplications.user', // This returns JobApplication instances
                       'generalApplications.user'
                   ])
                   ->latest()
                   ->get();

        return view('livewire.user.hiring-management', compact('jobs'))
               ->layout('layouts.app');
    }
}