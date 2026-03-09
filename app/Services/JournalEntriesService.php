<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\JournalEntriesInterface;
use App\Models\TypeFournisseur;
 use App\Models\journals;
 use App\Models\JournalEntries;


class JournalEntriesService implements JournalEntriesInterface
{
     public function createEntriesForFactFournisseur(array $entries)
{
    $journal = journals::find(1);
    $savedEntries = [];

  foreach ($entries as $data) {

    if (!is_array($data)) {
        continue;
    }

    $data['date'] = date('Y-m-d');
    $data['jour'] = date('d');
    $data['journal_id'] = $journal ? $journal->id : null;

    $savedEntries[] = JournalEntries::create($data);
}

    return $savedEntries;
}
public function createEntriesForFactForform($entries){
   return JournalEntries::create($entries);
}
}
