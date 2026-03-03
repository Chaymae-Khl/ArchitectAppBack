<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'bank_name',
        'account_Number',
        'plan_comptable_id'

    ];
   public function tierable()
{
    return $this->morphOne(Tiers::class, 'tierable');  
}
}
