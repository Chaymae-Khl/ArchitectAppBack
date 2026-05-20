<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Collaboration extends Model
{
        use HasFactory;

    protected $fillable = [
        'project_id',
        'Collaboration_link',
        'Collaboration_Docs'
    ];
     protected $casts = [
        'Collaboration_Docs' => 'array',
    ];
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function comments()
    {
        return $this->hasMany(CollaborationComment::class);
    }   
}
