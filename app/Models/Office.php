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
        'StatutJuridq',
        'RasTva',
        'RasIr',
         'IF',
         'ICE',
    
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
