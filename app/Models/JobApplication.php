<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'status', // Make sure this is here!
        'job_id',
        'user_id',
    ];
    
    public function job()
    {
        return $this->belongsTo(Jab::class, 'job_id');
    }
    // app/Models/JobApplication.php
public static function boot()
{
    parent::boot();
    
    static::creating(function ($application) {
        if (!$application->user->isVerified()) {
            throw new \Exception('You must be verified to apply for jobs.');
        }
    });
}
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}