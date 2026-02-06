<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Conge extends Model
{
       use HasFactory;

    protected $fillable = [
        'user_id',
        'type_conge',
        'date_debut',
        'date_fin',
        'nombre_jours',
        'status',
        'Description',
        'JustifMaladie',
        'CongeDocument',


    ];
public function user()
    {
        return $this->belongsTo(User::class);
    }
}
