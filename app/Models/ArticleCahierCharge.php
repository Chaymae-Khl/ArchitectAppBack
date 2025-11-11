<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleCahierCharge extends Model
{

    protected $fillable = [
        'ArticleCategorie',
       
       
    ];
 
    public function Articles()
    {
        return $this->hasMany(Articles::class, 'articleCahierCharge_id');
    }
     
}
