<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResponsableChantier extends Model
{
    //

    protected $fillable = [
        'id',
        'chantier_id',
        'TypePersone',//Personne physique , Personne morale
        'Representant',
        'Denomination',
        'RC',
        'CIN',
        'Contact',
        'LettreAffectation',
        'DebutAssurance',
        'FinAssurance',
        'NumPolice',
        'Assurance'
    ];

    public function chantier()
    {
        return $this->belongsTo(Chantier::class, 'chantier_id');
    }
}
