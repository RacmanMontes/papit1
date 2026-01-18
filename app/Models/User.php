<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $casts = [
    'is_verified' => 'boolean',
    'verification_documents' => 'array',
    'verified_at' => 'datetime',
];
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'skills',
        'experience',
        'location',
        'is_verified',
        'verification_status',
        'verification_type',
        'verification_documents',
        'verified_at',
        'verification_rejection_reason',
        'government_id_type',
        'government_id_number',
        'government_id_front',
        'government_id_back',
        'selfie_with_id',
        'profile_picture',
        ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ===== ADD THESE RELATIONSHIPS =====

    /**
     * Get all job applications for this user.
     */
    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Get all general applications for this user.
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get all jobs posted by this user.
     */
    public function jabs()
    {
        return $this->hasMany(Jab::class);
    }

    // ===== HELPER METHODS =====

    /**
     * Check if user is an admin.
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a regular user.
     */
    public function isUser()
    {
        return $this->role === 'user';
    }
     public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_user', 'user_id', 'conversation_id');
    }
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true)
                    ->where('verification_status', 'verified');
    }

    public function scopePendingVerification($query)
    {
        return $query->where('verification_status', 'pending');
    }

    // Methods
    public function isVerified()
    {
        return $this->is_verified && $this->verification_status === 'verified';
    }

    public function isPendingVerification()
    {
        return $this->verification_status === 'pending';
    }

    public function isVerificationRejected()
    {
        return $this->verification_status === 'rejected';
    }

    public function markAsVerified()
    {
        $this->update([
            'is_verified' => true,
            'verification_status' => 'verified',
            'verified_at' => now(),
        ]);
    }

    public function markAsRejected($reason)
    {
        $this->update([
            'verification_status' => 'rejected',
            'verification_rejection_reason' => $reason,
        ]);
    }
  public function getProfilePictureUrlAttribute()
{
    if ($this->profile_picture) {
        // If it's already a URL, return it
        if (filter_var($this->profile_picture, FILTER_VALIDATE_URL)) {
            return $this->profile_picture ?: $this->getDefaultAvatar();
        }
        
        // Check if file exists in storage
        if (Storage::exists($this->profile_picture)) {
            // Generate URL based on disk configuration
            if (config('filesystems.disks.local.serve', false)) {
                // For private storage, generate temporary URL
                try {
                    return Storage::temporaryUrl(
                        $this->profile_picture,
                        now()->addMinutes(5)
                    );
                } catch (\Exception $e) {
                    // Fallback to default if temp URL fails
                    return $this->getDefaultAvatar();
                }
            } else {
                // For public storage
                return Storage::url($this->profile_picture);
            }
        }
    }
    
    // Return default avatar
    return $this->getDefaultAvatar();
}

public function getDefaultAvatar()
{
    // Using Gravatar with a more consistent approach
    $hash = md5(strtolower(trim($this->email)));
    return "https://www.gravatar.com/avatar/{$hash}?d=identicon&s=400";
    
    // Alternative: Use local default image
    // return asset('images/default-avatar.png');
}

// Keep this method as well
public function hasCustomProfilePicture()
{
    return !empty($this->profile_picture);
}
}