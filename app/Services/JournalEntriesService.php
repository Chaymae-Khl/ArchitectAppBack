<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\JournalEntriesInterface;
use App\Models\TypeFournisseur;
 use App\Models\journals;
 use App\Models\JournalEntries;


class JournalEntriesService implements JournalEntriesInterface
{
       public function createEtriesForFactFournisseur(array $data)
    {
     $data['date'] = date('Y-m-d');
     $data['jour'] = date('d');
     $jornal = journals::find(1);
     $data['journal_id'] = $jornal ? $jornal->id : null;
   $data['libelle'] = 'Achats: fact n°' . ($data['num_facture'] ?? '');
     $entriesData= JournalEntries::create($data);
     return  $entriesData;
    }
}
