<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class MaitreOuvrage extends Model
{
    use HasFactory;

    protected $table = 'maitredouvrages';

    protected $fillable = [
        'MaitreOuvrageName',
        'statutjuridique_id'
    ];

    public function statutJuridique()
    {
        return $this->belongsTo(StatutJuri::class, 'statutjuridique_id');
    }
}
