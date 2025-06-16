<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoProjet extends Model
{
    protected $table = '_catego__projet'; 
    protected $fillable = [
        'Catego_title',
        'prestation_id',
    ];
  public function prestation()
    {
        return $this->belongsTo(Prestation::class);
    }

public function sousCategories()
{
    return $this->hasMany(SousCategoProjet::class);
}

}
