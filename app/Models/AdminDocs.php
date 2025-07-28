<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminDocs extends Model
{
     protected $fillable = [
        'project_id', // foreign key to the projects table
        'doc_type_id', 
        'doc'
    ];


     public function Project()
    {
        return $this->belongsTo(Project::class);
    }
   public function docType()
{
    return $this->belongsTo(DocType::class, 'doc_type_id');
}
     // Accessor for full public URL
    public function getDocUrlAttribute()
    {
        return asset('storage/' . $this->doc);
    }
}
