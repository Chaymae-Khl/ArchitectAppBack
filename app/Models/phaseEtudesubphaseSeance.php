<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class phaseEtudesubphaseSeance extends Model
{
    protected $fillable = [
        'subphaseid',
        'agents',
        'objet',
        'date_debut',
        'date_fin',
        'duree',
        'documents',
        
   ];
    protected $casts = [
         'agents' => 'array',
        'documents' => 'array',
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];
   public function subphase()
    {
        return $this->belongsTo(ProjectphaseEtudeSubphase::class,'subphaseid');
    }
}
