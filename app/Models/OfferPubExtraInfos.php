<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferPubExtraInfos extends Model
{
      protected $fillable = [
        //base calcul honoraire architecte
        'Honoraires',  
        'Montant_Honoraire_HT',
        'TVA_Honoraire',
        'Montant_Honoraire_TTC',
        //base calcul adjiducation marché

        'Montant_Adjudication_marche_HT',
        'Montant_Honoraire_Adjudication_marche',
        'TVA_Adjudication_marche',
        'Montant_Honoraire_Adjudication_marche_TTC',
        'DecompteProvisoire'
    ];

     protected $casts = [ 
                'DecompteProvisoire' => 'array',

     ];

    public function project()
{
    return $this->hasOne(Project::class, 'OfferPubExtraInfos_id');
}
}
