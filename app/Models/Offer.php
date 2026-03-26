<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{  use HasFactory;

    protected $fillable = [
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
        'construction_cost_per_m2',
        'estimation_prov',
        'estimation_TVA',
        'estimation_prov_TTC',
        'TVA',
        'taux_prestation',
        'cout_prestation',
        'totaleDevisTTC',
        'FraisDiverDisplayInDevis',
        'statutOffer',
        // Phase Étude
        'base_calcule_etude',
        'honoraires_etude',
        'taux_honoraires_etude',
        'totale_prov_etude',
        'total_honoraire_etude',
        
        // Phase Suivi
        'base_calcule_suivi',
        'honoraires_suivis',
        'taux_honoraires_suivis',
        'totale_prov_suivis',
        'total_honoraire_suivis',

        //frais diver
        'total_frais_divers',
         'rabais',
         'taux_rabais',
         'total_rabais',
        'delai_devis',
        'delai_prestation',
        'filename',
        'filepath',
        'offrelegalisee',
        'dateImportationOffreLegalise',
        'IsOffreLegaliseImported',
        'totale_devis'
    ];


    //for the id that should contain the date and padded ID
// In App\Models\Offer.php, update the getOfferIdAttribute() method:
public function getOfferIdAttribute()
{
    // Check if created_at exists and is not null
    if ($this->created_at && !is_null($this->created_at)) {
        $year = $this->created_at->format('y');
    } else {
        // Use current year or a default value if created_at is null
        $year = date('y');
    }
    
    $paddedId = str_pad($this->id, 3, '0', STR_PAD_LEFT);
    
    return "DV-{$year}-{$paddedId}";
}
    
    // Make sure the attribute is appended to JSON
    protected $appends = ['offer_id'];
    
    //Phase etude =designations
    public function designations()
    {
        return $this->hasMany(OfferDesignation::class);
    }

    public function phaseSuivis()
    {
        return $this->hasMany(OfferPhaseSuivi::class);
    }

    public function divers()
    {
        return $this->hasMany(OfferDiver::class);
    }
      public function conditions()
    {
        return $this->hasMany(OfferConditions::class);
    }
 
   public function maitreOuvrageSections()
{
    return $this->belongsToMany(MaitreOuvrageSection::class, 'offer_maitre_ouvrage_section');
}

    public function foncierSections()
    {
        return $this->hasMany(FoncierSection::class);
    }
 public function factures()
    {
        return $this->hasMany(Facture::class);
    }
    

    public function project()
    {
    return $this->hasOne(Project::class);
    }
    public function getProjectInfoAttribute()
{
    $project = $this->project()
        ->select('id', 'project_title_prov', 'uuid')
        ->first();

    if (!$project) {
        return null;
    }

    return [
        'project_id' => $project->project_id_format ?? $project->id,
        'project_title' => $project->offer->project_title_prov ?? null,
    ];
}

//  public function prestation()
// {
//     return $this->belongsTo(Prestation::class);
// }
}
