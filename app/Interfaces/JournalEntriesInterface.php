<?php

namespace App\Interfaces;

 
use Illuminate\Support\Collection;

interface JournalEntriesInterface
{
    public function createEntriesForFactFournisseur(array $entries);
      public function createEntriesForFactClient(array $entries);
    public function createEntriesForFactForform($entries);
    public function DeleteEntriesForFact($id);
    public function createEntriesForFactFournisseurCaisse(array $entries);
    public function createEntriesForSalarieePayement(array $entries);

 
}
