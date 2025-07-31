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
        'Date_Fin_phase'
    ];
    
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

  public function moMeetings(): HasMany
    {
        return $this->hasMany(MO_Meeting::class, 'project_phase_etude_id');
    }
}