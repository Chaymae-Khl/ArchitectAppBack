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

public function tiers()
{
     return $this->hasMany(Tiers::class, 'plan_comptable_id');
}
public function JournalEntries()
    {
        return $this->hasMany(JournalEntries::class, 'Account_Num');
    }
}
