<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntries extends Model
{
   protected $fillable = [
        'jour',
        'date',
        'num_facture',
        'tier_id',
        'journal_id',
        'libelle',
        'date_echeance',
        'debit',
        'credit'
    ];

       public function Tier()
    {
        return $this->belongsTo(Tiers::class);
    }
       public function Journal()
    {
        return $this->belongsTo(journals::class);
    }
}
