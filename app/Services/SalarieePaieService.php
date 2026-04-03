<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\SalarieePaieInterface;
use App\Models\MasseSalariale;

class SalarieePaieService implements SalarieePaieInterface
{
    public function createMasseSalariale(array $data)
    {
        return MasseSalariale::create($data);
    }
    public function getAll()
    {
        return MasseSalariale::All();
    }
    public function deleteMasseSalarialeById($id)
    {
        $masse = MasseSalariale::findOrFail($id);
        $masse->delete();
        return true;    }
}
