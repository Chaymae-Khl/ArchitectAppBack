<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferPubExtraInfos extends Model
{
      protected $fillable = [
        'Honoraires',  
        'Montant_Honoraire_HT',
        'TVA_Honoraire',
        'Montant_Honoraire_TTC',
        'Montant_Adjudication_marche_TTC',
        'montant_Honoraires_Apres_AdjudicationTTC',
        'Travaux_DP'  
     
    ];

     protected $casts = [ 
        'Travaux_DP' => 'array', 
    ];

    public function project()
{
    return $this->hasOne(Project::class, 'OfferPubExtraInfos_id');
}
}
