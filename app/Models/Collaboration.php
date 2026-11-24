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
        'Collaboration_Docs',
        
    ];
    protected $hidden = [
    'access_code',
    'access_code_version',
];
     protected $casts = [
    'Collaboration_Docs' => 'array',
    'access_code'            => 'encrypted',
    'access_code_expires_at' => 'datetime',
    'access_code_version'    => 'integer',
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
