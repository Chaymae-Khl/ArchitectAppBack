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
            'montant_heures_sup',
            'total_montant_heures_sup',
            'absences',
            'montant_par_absence',
            'total_montant_absences',
            'salaire_brut',
            'AMO',
            'CNSS',
            'charges_sociales',
            'taux_ir',
            'ir',
            'salaire_net', 
            'TypePrime',
            'taux_prime',  
            'fiche_paie'
    ];

    public function employe()
    {
        return $this->belongsTo(Employee::class, 'employe_id');
    }
}
