<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FichiersComplementaire_Chantier extends Model
{
    protected $fillable = [
        'id',
        'visite_chantier_id',
        'TitreFichier',
        'urlFichier',
       
    ];

    public function visiteChantier()
    {
        return $this->belongsTo(VisiteChantier::class, 'visite_chantier_id');
    }

}
