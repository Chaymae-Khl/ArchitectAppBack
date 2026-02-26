<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanComptable extends Model
{
    protected $fillable = [
        'numero',
        'intitule',
        'intervalle',
    ];
}
