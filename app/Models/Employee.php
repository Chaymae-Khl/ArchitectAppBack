<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
     protected $fillable = [
        'Nom_Prenom',
       'CIN',
       'Date_Naissance',
         'Adresse',
         'Email',
            'Telephone',
            'Situation_Familiale',
            'Date_Embauche',
            'Fonction',
            'N_cnss',
            'Type_contract',
            'Salaire',
            'Photo',
    ];
}
