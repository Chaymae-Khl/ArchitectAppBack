<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class MaitreOuvrageSection extends Model
{
      use HasFactory;

    protected $fillable = [
        'offer_id',
        'statut_juridique',
        'maitre_ouvrage',
        'denomination',
        'nom',
        'prenom',
        'cin',
        'nationalite',
        'tel',
        'Watsp',
        'addresse',
        'email',
        'rc',
        'ice',
        'plan_comptable_id'
    ];

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
 public function tierable()
{
    return $this->morphOne(Tiers::class, 'tierable'); // Use Tiers (capital T)
}
 
}
