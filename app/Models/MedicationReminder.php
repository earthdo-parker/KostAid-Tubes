<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicationReminder extends Model
{
    protected $fillable = [
        'user_id',
        'medicine_name',
        'schedule_time',
        'expired_date',
        'prescription_image',
        'is_taken',
    ];
}

