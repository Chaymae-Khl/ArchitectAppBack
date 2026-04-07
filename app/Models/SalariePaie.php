<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalariePaie extends Model
{
     protected $fillable = [
            'employe_id',
            'month',
            'year',
            'salaire_base',
            'avantages',
            'primes',
            'heures_sup',
            'absences',
            'salaire_brut',
            'charges_sociales',
            'ir',
            'salaire_net',    
    ];
}
