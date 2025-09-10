<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervenant extends Model
{
   
    protected $table = '_intervenants'; 
   
    protected $fillable = [
        'id',
        'intervenantName',
        'intervenantType',
        'TypePersone',//Personne physique , Personne morale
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
    
public function projects()
    {
        return $this->belongsToMany(Project::class, 'intervenant_project');
    }
}
