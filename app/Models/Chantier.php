<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chantier extends Model
{
    protected $fillable = [
    'Photo_Page_Garde',
    'evaluation',
    'commentaire'   

    ];
     public function project()
    {
    return $this->hasOne(Project::class);
    }

     public function ResponsableChantier()
    {
        return $this->hasMany(ResponsableChantier::class);
    }

     public function AssuranceChantier()
    {
        return $this->hasMany(AssuranceChantier::class);
    }
    public function VisiteChantier()
    {
        return $this->hasMany(VisiteChantier::class);
    }
    public function TimingChantier()
    {
        return $this->hasOne(TimingChantier::class);
    }

    
}
