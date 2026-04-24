<?php

namespace App\Interfaces;

interface DemandeDocInterface
{
 
public function addNewDemandeDoc($data);
public function getAllDemandeDocs();
public function getAllDemandeDocsForAuthUser();
}