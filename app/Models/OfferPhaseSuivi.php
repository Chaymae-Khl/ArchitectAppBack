<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferPhaseSuivi extends Model
{
    use HasFactory;

    protected $fillable = ['offer_id', 'label', 'sortie', 'taux', 'cout', 'total','CoutAfterRabais'];
}