<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeDoc extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'autre_type',
        'raison',
        'status',
        'Document'
    ];
}
