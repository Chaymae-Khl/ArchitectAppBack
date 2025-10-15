<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tasks extends Model
{
     protected $fillable = [
            'Task',
            'Description',
            'Doc_Attache',
            'Audio_Attache',
            'userTask',
            'start_date',
            'end_date',
    ];
     public function User()
    {
        return $this->belongsTo(User::class, 'userTask');
    }
}
