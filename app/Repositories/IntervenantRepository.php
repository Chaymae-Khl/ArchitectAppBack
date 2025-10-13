<?php

namespace App\Repositories;

use App\Models\Intervenant;
use Illuminate\Support\Collection;
use App\Interfaces\IntervenantInterface;
class IntervenantRepository implements IntervenantInterface
{
    public function all(): Collection
    {
        return Intervenant::all();
    }


    public function create(array $data): Intervenant
    {
        return Intervenant::create($data);
    }


    public function delete(int $id): bool
    {
        $intervenant = Intervenant::find($id);
        return $intervenant ? $intervenant->delete() : false;
    }
    public function update($id, array $data)
{
    $intervenant = Intervenant::findOrFail($id);
    $intervenant->update($data);
    
    return $intervenant;
}
}
