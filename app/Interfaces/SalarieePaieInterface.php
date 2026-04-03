<?php

namespace App\Interfaces;

interface SalarieePaieInterface
{
    // masse salariale
    public function createMasseSalariale(array $data);
    public function getAll();
    public function deleteMasseSalarialeById($Id);

}