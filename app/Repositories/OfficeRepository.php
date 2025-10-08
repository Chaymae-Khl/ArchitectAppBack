<?php

namespace App\Repositories;

use App\Models\Office;
use Illuminate\Support\Collection;
use App\Interfaces\OfficeInterface;
class OfficeRepository implements OfficeInterface
{
    public function all(): Collection
    {
        return Office::all();
    }


    public function create(array $data): Office
    {
        return Office::create($data);
    }


    public function delete(int $id): bool
    {
        $office = Office::find($id);
        return $office ? $office->delete() : false;
    }
    public function getFirstOffice(): ?Office
    {
        return Office::first();
    }
    public function find($id)
{
    return Office::find($id);
}
}
