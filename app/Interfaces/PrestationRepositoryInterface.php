<?php

namespace App\Interfaces;

use App\Models\Prestation;
use Illuminate\Support\Collection;

interface PrestationRepositoryInterface
{
    public function all(): Collection;
    public function create(array $data): Prestation;
    public function delete(int $id): bool;
}
