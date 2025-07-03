<?php

namespace App\Models;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
     protected $fillable = [
        'offer_id', // foreign key to the offers table
        'coordinates', // a JSON field storing x and y pairs
        'surface_batie',
        'surface_plancher',
        'estimation_Project',
        'cos',
        'cus',
    ];

    protected $casts = [
        'coordinates' => 'array', // Cast coordinates to array
    ];

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }


    public static function boot()
{
    parent::boot();

    static::creating(function ($project) {
       $project->uuid = Str::uuid();

    });
}
}
