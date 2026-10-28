<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MO_Meeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_phase_etude_id',
        'Date_Reunion',
        'Lieu_Reunion',
        'Object',
        'presents',
        'Doc'
    ];

   public function projectPhaseEtude(): BelongsTo
    {
        return $this->belongsTo(ProjectphaseEtude::class, 'project_phase_etude_id');
    }
}