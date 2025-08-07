<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Commision extends Model
{
       use HasFactory;

    protected $fillable = [
        'autorisation_id',
        'Date_Comision',
        'Agents_Admin',
        'PV',
    ];
      public function Autorisation()
    {
        return $this->belongsTo(Autorisation::class, 'autorisation_id');
    }
}
