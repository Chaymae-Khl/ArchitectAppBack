<?php

namespace App\Interfaces;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

use Illuminate\Http\Request;
use Illuminate\Contracts\Validation\Validator;

interface PrestationSpecialeInterface
{
     public function getAllPrestationSpeciale(): Collection;
    public function createPrestationSpeciale(array $data,UploadedFile $FileAttachement = null);
      public function uploadDevis(int $prestationId, UploadedFile $devisFile);
    public function deletePrestationSpeciale(int $id): bool;

}