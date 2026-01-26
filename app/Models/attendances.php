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
    ];
   public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
