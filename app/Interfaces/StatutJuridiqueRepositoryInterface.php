<?php

namespace App\Interfaces;

interface StatutJuridiqueRepositoryInterface
{
    public function createWithMaitresOuvrages(array $data);
    public function getAll();


}
