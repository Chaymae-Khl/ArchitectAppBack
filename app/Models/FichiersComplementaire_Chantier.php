<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FichiersComplementaire_Chantier extends Model
{
    protected $table = 'fichiers_complementaire_chantiers';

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
