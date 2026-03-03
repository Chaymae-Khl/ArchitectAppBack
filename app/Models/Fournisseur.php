<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
      protected $table = '_fournisseur'; 

     protected $fillable = [
             
            'Nomcomplet',
            'Adresse',
            'Email',
            'Tel',
            'Num_Enrgist_TVA',
            'Infos_Supp',
            'ICE',
            'IF',
            'type_fournisseur_id',
            'plan_comptable_id'
    ];
  public function typeFournisseur()
    {
        return $this->belongsTo(TypeFournisseur::class, 'type_fournisseur_id');
    }
public function tierable()
{
    return $this->morphOne(Tiers::class, 'tierable');  
}

}
