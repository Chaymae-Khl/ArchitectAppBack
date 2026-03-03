<?php

namespace App\Interfaces;

interface StatutJuridiqueServiceInterface
{
    public function createWithMaitresOuvrages(array $data);
    public function getAll();
    public function deleteWithMaitresOuvrages($id);
    public function deleteMaitreOuvrageById($maitreOuvrageId);
    public function updateWithMaitresOuvrages($id, array $data);

    public function getAllMaitresOuvrages();
    public function createMaitreOuvrage(array $data);
    public function deleteMaitreOuvrageSection($id);
    public function updateMaitreOuvrage($id, array $data);
}