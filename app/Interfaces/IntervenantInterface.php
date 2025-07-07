<?php

namespace App\Interfaces;

use App\Models\Intervenant;
use Illuminate\Support\Collection;

interface IntervenantInterface
{
    public function all(): Collection;
    public function create(array $data): Intervenant;
    public function delete(int $id): bool;
}
