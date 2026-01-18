<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $table = 'applications';

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'job_id',
        'status',
    ];

    // Relation to the applicant
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation to the job applied for
    public function job()
    {
        return $this->belongsTo(Jab::class); // Assuming your job model is Jab
    }
    // Add this method to Application model
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }
}
