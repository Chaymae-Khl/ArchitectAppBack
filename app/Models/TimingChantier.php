<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimingChantier extends Model
{
    
    protected $fillable = [
        'id',
        'chantier_id',
        'DateOuverture',
        'DateFinTravaux',
        'dateClotureProjet',
        'IsProjectClotured',
        'Date_Recuperation_provisoire',
        'PV_provisoire',
        'Date_Recuperation_definitive',
        'PV_definitive'

    ];
    public function chantier()
    {
        return $this->belongsTo(Chantier::class, 'chantier_id');
    }
    public function ArretChantier()
    {
        return $this->hasMany(ArretChantier::class);
    }

}
