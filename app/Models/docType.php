<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class docType extends Model
{
     protected $fillable = [
        'docName'
    
    ];

    public function adminDocs()
{
    return $this->hasMany(AdminDocs::class, 'doc_type_id');
}
}
