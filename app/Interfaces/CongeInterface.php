<?php

namespace App\Interfaces;

interface CongeInterface
{
 
    public function addNewConge(array $data);
    public function getAllConges();
    public function getMyConges();
    public function getCongesForPlanning();
    public function getCongesForUser(int $userId);
    public function uploadSignedCongeDocument($file, $userId, $congeId);
    public function deleteConge(int $congeId);
    public function validateConge($congeId,$status);
    public function AnnulerConge($congeId);

}