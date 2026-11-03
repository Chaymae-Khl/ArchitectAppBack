<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferPublic extends Model
{
    protected $fillable = [
        'OfferPubExtraInfos_id',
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
        'Num_appel_offre' ,
        'Objet_appel_offre' ,
        'Date_lancement' ,
        'Date_ouverture_plis' ,
        'Docs_appel_offre_zip',
        'documents',
        'statutOffer',
        'tableau_honoraires'

    ];
 protected $casts = [ 
        'documents' => 'array', 
        'tableau_honoraires' => 'array',
    ];
      public function maitreOuvrageSections()
{
    return $this->belongsToMany(MaitreOuvrageSection::class, 'public_offer_maitre_ouvrage_section');
}

    public function foncierSections()
    {
        return $this->hasMany(FoncierSection::class);
    }

    public function getOfferPublicIdAttribute()
{
    // Check if created_at exists and is not null
    if ($this->created_at && !is_null($this->created_at)) {
        $year = $this->created_at->format('y');
    } else {
        // Use current year or a default value if created_at is null
        $year = date('y');
    }
    
    $paddedId = str_pad($this->id, 3, '0', STR_PAD_LEFT);
    
    return "Offre-Pub-{$year}-{$paddedId}";
}
    // Make sure the attribute is appended to JSON
    protected $appends = ['offerPublic_id'];
     
    
   public function project()
{
    return $this->hasOne(Project::class, 'offerPub_id');
} 
 public function factures()
    {
        return $this->hasMany(Facture::class);
    }
    
   }
