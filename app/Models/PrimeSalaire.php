<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrimeSalaire extends Model
{
     protected $fillable = [
        'Type_prime',
        'Nature',
        'Formule_calcul',
        'quand', //Quand est-elle payée
        'obligation',
    ];
}
