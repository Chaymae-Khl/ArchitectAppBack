<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CabinetDoc extends Model
{
    protected $fillable = [
        'title',
        'file_path',
        'date_debut',
        'date_fin',

    ];
}
