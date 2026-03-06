<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class journals extends Model
{
     protected $fillable = [
        'name'
   ];

   public function JournalEntries()
    {
        return $this->hasMany(JournalEntries::class, 'journal_id');
    }
}
