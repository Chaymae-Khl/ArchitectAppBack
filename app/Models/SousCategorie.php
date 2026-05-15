<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SousCategorie extends Model
{
   protected $fillable = [
        'article_cahier_charge_id',
        'SousCategorieTitle',
        'SousCategorieDescription'
    ];

    public function category()
    {
        return $this->belongsTo(
            ArticleCahierCharge::class,
            'article_cahier_charge_id'
        );
    }

    public function articles()
    {
        return $this->hasMany(
            Articles::class,
            'sous_categorie_id'
        );
    }
}
