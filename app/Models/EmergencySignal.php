<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencySignal extends Model
{
    protected $fillable = ['user_id', 'volunteer_id', 'status', 'location_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}