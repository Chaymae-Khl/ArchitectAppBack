<?php

namespace App\Interfaces;

interface SalarieePaieInterface
{
    // masse salariale
    public function createMasseSalariale(array $data);
    public function getAll();
    public function deleteMasseSalarialeById($Id);
    public function GetMasseByMonth($request);
    public function getMasseSalarialeForSelect();
    public function updateMasseSalarialeById($id, array $data);

    // Salarie paie
    public function createSalariePaie(array $data);
    public function getAllSalariePaiements($year, $month);




    //Ir salire
    public function createIrSalaire(array $data);
    public function getAllIrSalaires();
 
}