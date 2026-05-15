<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sous_Article extends Model
{
   protected $fillable = [
        'article_id',
        'SousArticleTitle',
        'SousArticleDescription',
    ];

    public function article()
    {
        return $this->belongsTo(
            Articles::class,
            'article_id'
        );
    }
}