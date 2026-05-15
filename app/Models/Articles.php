<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articles extends Model
{
  protected $fillable = [
        'sous_categorie_id',
        'ArticleTitle',
        'ArticleDescription',
    ];

    public function sousCategorie()
    {
        return $this->belongsTo(
            SousCategorie::class,
            'sous_categorie_id'
        );
    }

    public function sousArticles()
    {
        return $this->hasMany(
            Sous_Article::class,
            'article_id'
        );
    }
}
