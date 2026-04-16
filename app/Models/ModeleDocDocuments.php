<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeleDocDocuments extends Model
{
      protected $fillable = [
       'category_id','Name','file_path'
        
    ];
    public function category()
{
    return $this->belongsTo(ModeleDocCategorie::class, 'category_id');
}
}
