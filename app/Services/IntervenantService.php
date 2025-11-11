<?php

namespace App\Services;

use App\Models\Intervenant;
use Illuminate\Support\Collection;
use App\Interfaces\IntervenantInterface;

class IntervenantService implements IntervenantInterface
{
    
    public function getAll()
    {
        return Intervenant::all();
    }

  

    public function create(array $data)
    {
        return Intervenant::create($data);
    }
public function update($id, array $data)
{
  $intervenant = Intervenant::findOrFail($id);
    $intervenant->update($data);
    
    return $intervenant;
    }

  

    public function delete($id)
    {
        $intervenant = Intervenant::find($id);
        return $intervenant ? $intervenant->delete() : false;
    }
}
