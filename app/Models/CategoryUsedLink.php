<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryUsedLink extends Model
{
     protected $fillable = [
        'CategName'
    ];

      public function UsefulLinks()
    {
        return $this->hasMany(UsefulLink::class, 'category_id');
    }

}
