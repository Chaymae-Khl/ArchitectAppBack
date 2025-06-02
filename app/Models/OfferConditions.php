<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OfferConditions extends Model
{
    use HasFactory;

    protected $fillable = ['offer_id', 'label', 'Description'];
}
