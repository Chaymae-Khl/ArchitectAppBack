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
        'status_checkout',
        'heuresTravail',
        'late_minutes',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'scheduled_checkout' => 'string',
        'extra_minutes' => 'integer',
        'late_minutes' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
