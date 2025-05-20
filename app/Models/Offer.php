<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
 use HasFactory;

    protected $fillable = [
          'prestation_type',
        'statut_juridique', // Changed to string
        'maitre_ouvrage', // Changed to string
        'denomination',
        'nom',
        'prenom',
        'cin',
        'tel',
        'addresse',
        'email',
        'rc',
        'ice',
        'statut_fancier',
        'g_numero',
        'ni_numero',
        'num_cahier',
        'num_journal',
        'indice',
        'region',
        'perfecture_province',
        'commune',
        'adresse',
        'x',
        'y',
        'distance',
        'surface',
        'project_title_prov',
        'surface_prov',
        'estimation_prov',
        'honoraires_surface',
        'taux_honoraires',
        'base_calcule',
        'delai_devis',
        'delai_prestation',
        'filename',
        'filepath',
        'totale_devis'
    ];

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

 
}
