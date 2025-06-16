<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestation extends Model
{
      // Primary key (optional if it's 'id')
    protected $primaryKey = 'id';

    // Whether the primary key is auto-incrementing
    public $incrementing = true;

    // Type of the primary key
    protected $keyType = 'int';

    // Whether to use timestamps (created_at, updated_at)
    public $timestamps = true;

    // Mass assignable attributes
    protected $fillable = [
        'prestationname' 
   
    ];
 public function categories()
    {
        return $this->hasMany(CategoProjet::class);
    }
    // Attributes hidden from arrays and JSON
    protected $hidden = [
       
    ];

    // Attribute casting
    protected $casts = [
       
    ];

    // Example relationship
    public function author()
    {
        
    }
    public function categorieProjet()
{
    return $this->belongsTo(CategoProjet::class, 'catego_projet_id');
}

// public function offers()
// {
//     return $this->hasMany(Offer::class);
// }

}
