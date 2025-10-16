<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Niveau extends Model
{
     use HasFactory;

    protected $fillable = [
        'name',
        'order',
        'description',
    ];

    public function postes()
    {
        return $this->hasMany(Poste::class);
    }
}
