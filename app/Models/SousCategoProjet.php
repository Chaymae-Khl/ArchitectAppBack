<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SousCategoProjet extends Model
{
    protected $table = '_sous__catego__projet';

    protected $fillable = [
        'Sous_catego_title',
        'Description',
        'Cost_Sous_Catego',
    ];
public function categorieProjet()
{
    return $this->belongsTo(CategoProjet::class);
}
}
