<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectphaseEtude extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'Agent_Projet',
        'Dessin_Tech',
        'Agent_Verification',
        'Date_Debut_phase',
        'Date_Fin_phase',
        'Agents_externes',
        'Montant_Marche',
        'Numero_Marche',
        'evaluation',
        'commentaire'
    ];
     protected $casts = [
        'Agents_externes' => 'array',
        'Date_Debut_phase' => 'date',
        'Date_Fin_phase' => 'date',
    ];

    public function subphases()
    {
        return $this->hasMany(ProjectphaseEtudeSubphase::class);
    }
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

  public function moMeetings(): HasMany
    {
        return $this->hasMany(MO_Meeting::class, 'project_phase_etude_id');
    }
}