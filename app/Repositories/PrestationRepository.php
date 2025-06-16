<?php

namespace App\Repositories;

use App\Models\Prestation;
use Illuminate\Support\Collection;
use App\Interfaces\PrestationRepositoryInterface;
class PrestationRepository implements PrestationRepositoryInterface
{
    public function all(): Collection
    {
        return Prestation::with(['categories', 'categories.sousCategories'])->get();
    }


    public function create(array $data): Prestation
    {
        return Prestation::create($data);
    }


    public function delete(int $id): bool
    {
        $prestation = Prestation::find($id);
        return $prestation ? $prestation->delete() : false;
    }
}
