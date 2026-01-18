<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jab extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'job_type',
        'start_date',
        'duration_days',
        'labor_needed',
        'wage',
        'status',
        'location',
        'latitude',
        'longitude',
    ];

    protected $attributes = [
        'labor_needed' => 1,
        'status' => 'pending',
    ];

    /**
     * IMPORTANT: Add this to ensure dynamic attributes are used
     */
    protected $appends = ['is_full', 'available_slots', 'accepted_applications_count'];

    /**
     * IMPORTANT: Guard the static is_full field if it exists in database
     */
    protected $guarded = ['is_full'];

    /**
     * The user who owns the job.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Job-specific applications.
     */
    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }

    /**
     * General applications (optional, if you track them separately).
     */
    public function generalApplications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }

    /**
     * Check if job has available slots
     */
    public function hasAvailableSlots()
    {
        $approvedCount = $this->jobApplications()
            ->where('status', 'approved')
            ->count();
        
        return $approvedCount < $this->labor_needed;
    }

    /**
     * Get available slots count
     */
    public function getAvailableSlotsAttribute()
    {
        $approvedCount = $this->jobApplications()
            ->where('status', 'approved')
            ->count();
        
        return max(0, $this->labor_needed - $approvedCount);
    }

    /**
     * Check if job is full - DYNAMIC CALCULATION
     * This overrides any static database field
     */
    public function getIsFullAttribute()
    {
        $approvedCount = $this->jobApplications()
            ->where('status', 'approved')
            ->count();
        
        return $approvedCount >= $this->labor_needed;
    }

    /**
     * Get accepted applications count
     */
    public function getAcceptedApplicationsCountAttribute()
    {
        return $this->jobApplications()
            ->where('status', 'approved')
            ->count();
    }

    /**
     * Check if current user has applied to this job
     */
    public function hasUserApplied()
    {
        if (!auth()->check()) {
            return false;
        }
        
        return $this->jobApplications()
            ->where('user_id', auth()->id())
            ->exists();
    }

    /**
     * Helper to get counts of related applications.
     */
    public function loadApplicationCounts()
    {
        return $this->loadCount([
            'jobApplications',
            'generalApplications',
        ]);
    }

    /**
     * Helper to get counts by status for job applications.
     */
    public function jobApplicationsByStatus()
    {
        return $this->jobApplications()
                    ->selectRaw('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->pluck('count', 'status');
    }

    /**
     * Helper to get counts by status for general applications.
     */
    public function generalApplicationsByStatus()
    {
        return $this->generalApplications()
                    ->selectRaw('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->pluck('count', 'status');
    }
    // app/Models/Job.php
public function scopeForVerifiedUsers($query)
{
    return $query->where('requires_verification', true);
}


}