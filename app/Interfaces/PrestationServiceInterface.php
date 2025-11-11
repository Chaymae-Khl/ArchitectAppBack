<?php

namespace App\Interfaces;

use App\Models\Prestation;
use Illuminate\Support\Collection;

interface PrestationServiceInterface
{
    public function getAll(): Collection;
    public function createPrestation(array $data): Prestation;
    public function createWithCategories(array $data): array;
    public function updateWithCategories(int $id, array $data): array;
    public function deletePrestation(int $id): bool;
    public function findById(int $id): ?Prestation;
}