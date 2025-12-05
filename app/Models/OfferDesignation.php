<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferDesignation extends Model
{
    use HasFactory;

    protected $fillable = ['offer_id', 'label', 'taux', 'cout','CoutAfterRabais'];
}