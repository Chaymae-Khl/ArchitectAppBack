<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollaborationComment extends Model
{
    protected $fillable = [
        'Comment',
        'user_id',
        'collaboration_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function collaboration()
    {
        return $this->belongsTo(Collaboration::class);
    }
   
}
