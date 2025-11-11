<?php

namespace App\Interfaces;

use App\Models\docType;
use Illuminate\Support\Collection;

interface Doc_typesServiceInterface
{
    public function getAll(): Collection;
    public function create(array $data): docType;
    public function delete(int $id): bool;
}