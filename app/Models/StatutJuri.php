<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class StatutJuri extends Model
{
       use HasFactory;

    protected $table = 'statut_juris';

    protected $fillable = [
        'StatusJuriName',
    ];

    public function maitresOuvrages()
    {
        return $this->hasMany(MaitreOuvrage::class, 'statutjuridique_id');
    }
}
