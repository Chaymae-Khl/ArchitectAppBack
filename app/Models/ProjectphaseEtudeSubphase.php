<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectphaseEtudeSubphase extends Model
{
      public const TYPES = ['APS', 'APD', 'DCE', 'PE'];

    protected $fillable = [
        'projectphase_etude_id',
        'name',
        'date_debut',
        'date_fin',
        // 'agents',
        // 'documents',
        'checkList'
    ];

    protected $casts = [
        'checkList' => 'array',
        // 'agents' => 'array',
        // 'documents' => 'array',
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function phaseEtude()
    {
        return $this->belongsTo(ProjectphaseEtude::class, 'projectphase_etude_id');
    }
      public function seances()
    {
        return $this->hasMany(phaseEtudesubphaseSeance::class, 'subphaseid');
    }
}
