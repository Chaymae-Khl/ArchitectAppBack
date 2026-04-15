<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\CabinetDocInterface;
use App\Models\CabinetDoc;
 

class CabinetDocService implements CabinetDocInterface
{
        public function createcabinetDoc(array $data){
            return CabinetDoc::create($data);
            }
            public function getAllCabinetDocs()
            {
                return CabinetDoc::all();
            }
 
}
