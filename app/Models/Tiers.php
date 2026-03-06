<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiers extends Model
{
    protected $table = 'tiers';
    protected $fillable = [
        'plan_comptable_id',
        'tierable_id',
        'tierable_type',
        'name',
    ];

 public function planComptable()
{
    return $this->belongsTo(PlanComptable::class, 'plan_comptable_id');
}

// Keep this for the polymorphic relationship
public function tierable()
{
    return $this->morphTo();
}

public function JournalEntries()
    {
        return $this->hasMany(JournalEntries::class, 'tier_id');
    }
}
