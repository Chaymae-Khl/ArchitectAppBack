<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
     protected $fillable = [
        'OfficeName',
        'description',
        'ArchitecteName',
        'Adress',
        'logo',
        'ContractArchitecte',
        'numAutorisation',
        'DATEautorisation',
        'Conseil_Regional',
        'Patente_Num',
        'TVA_Num',
        'CnssNum',
        'email',
        'phone',

      
    ];
}
