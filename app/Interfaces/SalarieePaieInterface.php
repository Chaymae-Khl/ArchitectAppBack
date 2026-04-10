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

   //Salaire Primes
    public function getAllSalairePrimes();
    public function createNewPrime(array $data);
    public function deletePrime($Id);
    public function updatePrime($id, array $data);
    public function getPrimejustNature();


    //Ir salire
    public function createIrSalaire(array $data);
    public function getAllIrSalaires();
 
}