<?php

namespace App\Interfaces;

interface CongeInterface
{
 
    public function addNewConge(array $data);
     public function getAllConges();
     public function getMyConges();
     public function uploadSignedCongeDocument($file, $userId, $congeId);

}