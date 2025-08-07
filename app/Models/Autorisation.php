<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Autorisation extends Model
{
       use HasFactory;

    protected $fillable = [
        'project_id',
        'Date_Depot_Autorisation',
        'Date_Avis_Favorable',
        'Date_Recuperation_Autorisation',
        'Num_Autorisation',
        'Doc_Autorisation',
        'Doc_ODP',
        'Docs_Depose',
        'Docs_supplementaire',
       
    ];
    protected $casts = [
        'Docs_Depose' => 'array',
        'Docs_supplementaire'=> 'array',
    ];
    public function Commision()
    {
        return $this->hasMany(Commision::class);
    }
     public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
