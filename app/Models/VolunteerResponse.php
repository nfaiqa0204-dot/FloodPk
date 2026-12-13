<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'volunteer_id',
    ];

    public function request()
    {
        return $this->belongsTo(FloodRequest::class);
    }

    public function volunteer()
    {
        return $this->belongsTo(User::class, 'volunteer_id');
    }
}
