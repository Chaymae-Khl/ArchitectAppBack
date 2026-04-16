<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeleDocCategorie extends Model
{
     protected $fillable = [
        'Name',
        
    ];
      public function files()
    {
        return $this->hasMany(ModeleDocDocuments::class, 'category_id');
    }

}
