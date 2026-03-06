<?php

namespace App\Interfaces;

 
use Illuminate\Support\Collection;

interface JournalEntriesInterface
{
    public function createEtriesForFactFournisseur(array $data);
  
}
