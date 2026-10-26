<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\JournalEntriesInterface;
use App\Models\TypeFournisseur;
 use App\Models\journals;
 use App\Models\JournalEntries;


class JournalEntriesService implements JournalEntriesInterface
{
  //journal Achat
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

  //journal Vente
  public function createEntriesForFactClient(array $entries)
{
    $journal = journals::find(2);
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





//journal Caisse
public function createEntriesForFactFournisseurCaisse(array $entries)
{
    $journal = journals::find(4);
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
//journal Banque
public function createEntriesForFactFournisseurBanque(array $entries)
{
    $journal = journals::find(3);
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
public function createEntriesForFactForform($entries)
{
    $entry = JournalEntries::create($entries);

    return [
        'success' => true,
        'data' => $entry
    ];
}
public function DeleteEntriesForFact($id){
     $entry = JournalEntries::findOrFail($id);
    $entry->delete();
}

 //journal Banque
 public function createEntriesForSalarieePayement(array $entries)
{
    $journal = journals::find(5);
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
}
