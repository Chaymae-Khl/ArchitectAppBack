<?php

namespace App\Interfaces;
use App\Models\partenaire;
use Illuminate\Support\Collection;
 
interface PartenersInterface
{
    public function getAll(): Collection;
    public function create(array $data): partenaire;
    public function delete(int $id): bool;
    public function update(int $id, array $data): bool;
 
}
