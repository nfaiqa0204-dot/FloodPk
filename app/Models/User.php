<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'password',
        'role',
        'reset_token',
        'reset_expiry',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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

    /**
     * Get the flood requests created by the user.
     */
    public function floodRequests()
    {
        return $this->hasMany(FloodRequest::class);
    }

    /**
     * Get the requests assigned to the user as a volunteer.
     */
    public function assignedRequests()
    {
        return $this->hasMany(FloodRequest::class, 'volunteer_id');
    }

    /**
     * Get the requests verified by the user.
     */
    public function verifiedRequests()
    {
        return $this->hasMany(FloodRequest::class, 'verified_by');
    }

    /**
     * Get the responses made by the user as a volunteer.
     */
    public function volunteerResponses()
    {
        return $this->hasMany(VolunteerResponse::class, 'volunteer_id');
    }
}
