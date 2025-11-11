<?php

namespace App\Services;

use App\Models\docType;
use App\Interfaces\Doc_typesServiceInterface;
use Illuminate\Support\Collection;

class Doc_typesServices implements Doc_typesServiceInterface
{
    public function getAll(): Collection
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