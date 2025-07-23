<?php

namespace App\Models;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
     protected $fillable = [
        'offer_id', // foreign key to the offers table
        'coordinates', // a JSON field storing x and y pairs
        'surface_batie',
        'surface_plancher',
        'estimation_Project',
        'agent_Resp',
        'agentBatiment',
        'agentChentiers',
        'Hauteur_Constru',
        'surface_Utile',
        'prix_Surface_Utile',
        'Totale_Prix_Utile',
        'Taux_Intere_moratoire',
        'Taux_Indemnite',
        'Taux_Indemnite_Resiliation',
        'delai_estimatif_projet',
        'delai_phase_etude',
        'cos',
        'cus',
    ];

    protected $casts = [
        'coordinates' => 'array', // Cast coordinates to array
    ];
   public function getProjectIdAttribute()
{
    $date = now()->format('Y'); // YYYY format
    $paddedId = str_pad($this->id, STR_PAD_LEFT); // 4-digit ID with leading zeros
    
    return "{$paddedId}/{$date}";
}
  // Make sure the attribute is appended to JSON
    protected $appends = ['project_id'];
    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
 public function intervenants()
    {
        return $this->belongsToMany(Intervenant::class, 'intervenant_project');
    }

    public static function boot()
{
    parent::boot();

    static::creating(function ($project) {
       $project->uuid = Str::uuid();

    });
}



}
