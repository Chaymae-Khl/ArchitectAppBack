<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IrSalaire extends Model
{
    protected $fillable = [
         
        'Tranche_Revenu_mensuel_Net',
        'debut_tranche',
        'fin_tranche',
        'Taux',
        'Somme_deduire'
       
    ];
}
