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
   public function getOfferIdAttribute()
{
    $date = now()->format('m-Y'); // MM-YYYY format
    $paddedId = str_pad($this->id, 4, '0', STR_PAD_LEFT); // 4-digit ID with leading zeros
    
    return "DV-{$date}-{$paddedId}";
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
        return $this->hasMany(MaitreOuvrageSection::class);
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
