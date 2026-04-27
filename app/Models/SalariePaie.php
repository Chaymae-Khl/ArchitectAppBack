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
   public function getNumPaieAttribute()
{
      $year = $this->created_at->format('y');
      $month = str_pad($this->month, 2, '0', STR_PAD_LEFT);
    return 'Paie-' . $year . '-' . $month . '--' . $this->id;
}
    public function employe()
    {
        return $this->belongsTo(Employee::class, 'employe_id');
    }
}
