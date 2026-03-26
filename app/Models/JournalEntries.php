<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntries extends Model
{
   protected $fillable = [
        'jour',
        'date',
        'num_facture',
        'reference',
        'tier_id',
        'planCompt_id',
        'journal_id',
        'libelle',
        'date_echeance',
        'Account_Num',
        'debit',
        'credit',
        'client_tier_id'
    ];

  public function Tier()
{
    return $this->belongsTo(Tiers::class, 'tier_id');
} public function ClientTier()
{
    return $this->belongsTo(Tiers::class, 'client_tier_id');
}
    public function Account()
    {
        return $this->belongsTo(PlanComptable::class, 'Account_Num');
    }
       public function Journal()
    {
        return $this->belongsTo(journals::class);
    }
}
