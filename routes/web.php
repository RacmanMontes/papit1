<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\User\Dashboard as UserDashboard;
use App\Livewire\User\JobPost;
use App\Livewire\User\FindJobs;
use App\Livewire\User\Messages;

// Public Routes
Route::view('/', 'welcome');
Route::view('/map', 'maps');
Route::get('/login', function () {
    return view('livewire.auth.login');
});
Route::get('/register', function () {
    return view('livewire.auth.register');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// ================= VERIFICATION ROUTES =================
Route::middleware(['auth'])->prefix('verification')->name('verification.')->group(function () {
    // Use Livewire components for verification pages
    Route::get('/required', \App\Livewire\VerificationRequired::class)->name('required');
    Route::get('/request', \App\Livewire\User\VerificationRequest::class)->name('request');
    Route::get('/status', \App\Livewire\VerificationStatus::class)->name('status');
});

// ================= USER DASHBOARD (REQUIRES VERIFICATION) =================
Route::middleware(['auth', 'verified.user'])->prefix('user')->name('user.')->group(function () {
    // Routes that require verification
    Route::get('/dashboard', UserDashboard::class)->name('dashboard');
    Route::get('/profile', \App\Livewire\User\ProfileManagement::class)->name('profile');
    Route::get('/availability', \App\Livewire\User\AvailabilityScheduler::class)->name('availability');
    
    // Job posting routes - require verification
    Route::get('/job-post', JobPost::class)->name('job-post');
    Route::get('/my-job-posts', \App\Livewire\User\MyJobPosts::class)->name('my-job-posts');
    
    // Job application routes - require verification
    Route::get('/find-jobs', FindJobs::class)->name('find-jobs');
    Route::get('/my-applications', \App\Livewire\User\MyApplications::class)->name('my-applications');
    
    // Other verified user routes
    Route::get('/hiring-management', \App\Livewire\User\HiringManagement::class)->name('hiring-management');
    Route::get('/job-status-tracking', \App\Livewire\User\JobStatusTracking::class)->name('job-status-tracking');
    Route::get('/notifications', \App\Livewire\User\Notifications::class)->name('notifications');
    Route::get('/messages', Messages::class)->name('messages');
});

// ================= ADMIN DASHBOARD =================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('/users', \App\Livewire\Admin\UserManagement::class)->name('users');
    Route::get('/jobs', \App\Livewire\Admin\JobModeration::class)->name('jobs');
    Route::get('/applications', \App\Livewire\Admin\ApplicationReview::class)->name('applications');
    Route::get('/reports', \App\Livewire\Admin\Reports::class)->name('reports');
    Route::get('/maintenance', \App\Livewire\Admin\SystemMaintenance::class)->name('maintenance');
    Route::get('/login-logs', \App\Livewire\Admin\LoginLogs::class)->name('login-logs');
    
    // Admin verification management
    Route::get('/verification/requests', \App\Livewire\Admin\VerificationRequests::class)->name('verification.requests');
});

// ================= NON-VERIFIED USER ACCESS =================
// These routes should be accessible even without verification
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    // Profile management should be accessible without verification
    Route::get('/profile-info', \App\Livewire\User\ProfileManagement::class)->name('profile.info');
    
    // View jobs without applying (read-only)
    Route::get('/browse-jobs', function() {
        return view('jobs.browse');
    })->name('browse-jobs');
});


require __DIR__.'/auth.php';