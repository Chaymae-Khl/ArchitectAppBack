<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class FoncierSection extends Model
{
       use HasFactory;

    protected $fillable = [
        'offer_id',
        'offer_public_id',
        'statut_fancier',
        'RegimeFancier',
        'Num_ordre',
        'g_numero',
        'indice',
        'num_cahier',
        'num_journal',
        'ni_numero',
        'region',
        'perfecture_province',
        'commune',
        'adresse',
        'x',
        'y',
        'distance',
        'surface',
    ];

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
    public function Publicoffer()
    {
        return $this->belongsTo(OfferPublic::class, 'offer_public_id');
    }
}
