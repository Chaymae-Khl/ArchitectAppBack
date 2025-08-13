<?php

namespace App\Interfaces;

interface StatutJuridiqueRepositoryInterface
{
    public function createWithMaitresOuvrages(array $data);
    public function getAll();
    public function deleteWithMaitresOuvrages($id);
    public function deleteMaitreOuvrageById($maitreOuvrageId);
    public function updateWithMaitresOuvrages($id, array $data);



}
