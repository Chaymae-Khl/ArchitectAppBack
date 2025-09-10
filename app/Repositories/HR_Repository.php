<?php

namespace App\Repositories;

use App\Models\docType;
use Illuminate\Support\Collection;
use App\Interfaces\Doc_typesServiceInterface;
class HR_Repository
{
    public function all(): Collection
    {
        return docType::all();
    }


    public function create(array $data): docType
    {
        return docType::create($data);
    }


    public function delete(int $id): bool
    {
        $doctype = docType::find($id);
        return $doctype ? $doctype->delete() : false;
    }
}
