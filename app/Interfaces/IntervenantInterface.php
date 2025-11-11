<?php

namespace App\Interfaces;

use App\Models\Intervenant;
use Illuminate\Support\Collection;

interface IntervenantInterface
{
    public function getAll();
    public function create(array $data);
    public function delete(int $id);
}
