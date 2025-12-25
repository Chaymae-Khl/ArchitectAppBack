<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeFournisseur extends Model
{
    protected $fillable = [
        'TypeName'
    ];

    // Relationship: A TypeFournisseur has many Fournisseurs
    public function fournisseurs()
    {
        return $this->hasMany(Fournisseur::class, 'type_fournisseur_id');
    }
}
