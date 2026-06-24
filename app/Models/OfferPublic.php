<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferPublic extends Model
{
    protected $fillable = [
        'mode_passation',    
        'prestation_type',
        'ProjectCategory',
        'ProjectSubCategory',
        'x',
        'y',
        'distance',
        'surface',
        'project_title_prov',
        'description_projet',
        'surface_prov',
        'budget',
        'budget_TVA',
        'budget_TTC',
        //Prestation d'architecte
        'estimation_Architecte_HT',
        'estimation_Architecte_TVA',
        'estimation_Architecte_TTC',
        //Concours
        'resultat_concours',
        'classement',
        'montant_Prime',
        'honoraires_proposes',
        'RIB', 
        'documents',
        'statutOffer',
    ];
 protected $casts = [ 
        'documents' => 'array', 
    ];
      public function maitreOuvrageSections()
{
    return $this->belongsToMany(MaitreOuvrageSection::class, 'public_offer_maitre_ouvrage_section');
}

    public function foncierSections()
    {
        return $this->hasMany(FoncierSection::class);
    }
}
