<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class attendances extends Model
{
    
    protected $fillable = [
    'id',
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
   public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
