<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArretChantier extends Model
{
    
    protected $fillable = [
        'id',
        'timing_chantier_id',
        'DateArret',
        'DateReprise',
        'Motif',
        'Nbr_jours_arret',
        'PV',
    ];
    public function timingChantier()
    {
        return $this->belongsTo(TimingChantier::class, 'timing_chantier_id');
    }
    public function getPVUrlAttribute()
    {
        return $this->PV ? url($this->PV) : null;
    }
}
