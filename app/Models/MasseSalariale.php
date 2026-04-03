<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasseSalariale extends Model
{
      protected $fillable = [
        'Rubrique',
        'Salaire',
        'Avantage',
        'ChargeSociale',
        'Total',



    ];
}
