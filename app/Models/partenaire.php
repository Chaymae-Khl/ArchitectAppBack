<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class partenaire extends Model
{ 
    protected $fillable = [
        'id',
        'partener_name',
        'logo_path',
        'siteWeb',
        'Affichage'
    ]; 
}
