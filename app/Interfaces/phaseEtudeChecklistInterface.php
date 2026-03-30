<?php

namespace App\Interfaces;

 use Illuminate\Support\Collection;

interface phaseEtudeChecklistInterface
{
    public function getAll();
    public function create(array $data);
    public function delete(int $id);
}
