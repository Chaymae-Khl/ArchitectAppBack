<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotosChantier extends Model
{
    
    protected $fillable = [
        'id',
        'visite_chantier_id',
        'urlPhoto',
        'datePhoto'
    ];

    public function visiteChantier()
    {
        return $this->belongsTo(VisiteChantier::class, 'visite_chantier_id');
    }
}
