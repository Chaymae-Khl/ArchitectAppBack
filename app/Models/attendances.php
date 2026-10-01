<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class attendances extends Model
{
       protected $fillable = [
        'user_id',
        'date',
        'status',
        'check_in_at',
        'check_out_at',
        'scheduled_checkout',
        'extra_minutes',
        'extra_hours',
        'status_checkout',
        'heuresTravail',
        'late_minutes',
        'late_hours',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'scheduled_checkout' => 'datetime',
        'extra_minutes' => 'integer',
        'extra_hours'=> 'integer',
        'late_minutes' => 'integer',
        'late_hours' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
