<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FloodRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'area_name',
        'latitude',
        'longitude',
        'need_type',
        'description',
        'urgency',
        'status',
        'verified_by',
        'volunteer_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function volunteer()
    {
        return $this->belongsTo(User::class, 'volunteer_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get the volunteer responses for this request.
     */
    public function responses()
    {
        return $this->hasMany(VolunteerResponse::class, 'request_id');
    }
}
