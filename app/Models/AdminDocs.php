<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminDocs extends Model
{
     protected $fillable = [
        'project_id', // foreign key to the projects table
        'docType', 
        'doc'
    ];


     public function Project()
    {
        return $this->belongsTo(Project::class);
    }
     public function docType()
    {
    return $this->hasOne(docType::class);
    }
     // Accessor for full public URL
    public function getDocUrlAttribute()
    {
        return asset('storage/' . $this->doc);
    }
}
