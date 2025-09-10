<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssuranceChantier extends Model
{
    
    protected $fillable = [
        'id',
        'chantier_id',
        'DebutAssurance',
        'FinAssurance',
        'NumPolice',
        'Assurance'
    ];

    public function chantier()
    {
        return $this->belongsTo(Chantier::class, 'chantier_id');
    }
}
