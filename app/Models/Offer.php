<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{

  use HasFactory;
    protected $fillable = [
        'PrestationType',
        'StatutJuridique',
        'MaitreOuvrage',
        'Nom',
        'Prenom',
        'CIN',
        'Tel',
        'Addresse',
        'Email',
        'Denomination',
        'RC',
        'ICE',
        'StatutFancier',
        'G_Numero',
        'NI_Numero',
        'Num_cahier',
        'Num_Journal',
        'Indice',
        'Region',
        'Perfecture_Province',
        'Commune',
        'Adresse',
        'X',
        'Y',
        'Surface',
        'Project_Title_prov',
        'surface_prov',
        'Estimation_PROV',
        'Taux_Honoraires',
        'Honoraires_Surface',
        'baseCalcule',
       
        'Delai_devis',
        'Delai_Prestation',
        'filename',
        'filepath',
        'designations',
        'phase_suivis',
        'divers',
        'totaleDevis'
        
    ];
   protected $casts = [
    'designations' => 'array',
    'phase_suivis' => 'array',
    'divers' => 'array'
];
}
