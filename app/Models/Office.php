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
        'BankAccounts',
        'StatusPersoPhysiq',
        'ras_PersoPhysiq',
        'Rtva_PersoPhysiq',
         'IF',
         'ICE',
        'StatusPersoMorale',
        'ras_PersoMorale',
        'Rtva_PersoMorale',
        'chiffreAffaire',
        'x',
        'y',
        'workstartTime',
        'workendTime',
    ];
    protected $casts = [
    'BankAccounts' => 'array',
];
}
