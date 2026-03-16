<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Taxe extends Model
{
     protected $fillable = [
         'taux', 
    ];
public function tierable()
{
    return $this->morphOne(Tiers::class, 'tierable');  
}
}
