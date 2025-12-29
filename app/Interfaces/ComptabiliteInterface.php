<?php

namespace App\Interfaces;
use Illuminate\Http\UploadedFile;

interface ComptabiliteInterface
{
       //Facture Clients
       public function  getProjectDetails($projectId);
       public function  getFactures();
       public function  createFacture(array $data);
       public function  getFactureWithOffer(int $id);
       public function  getFacturesByOffer(int $offerId);
       public function  getFacturesById(int $id);
       public function  getFactureNotPaid();
       public function  updateFactureDetails(int $id, array $data);
       public function  SaveRecus(int $id, array $data);
       public function  saveFacturePdfFile(UploadedFile $file, int $factureId);
       public function  getNumberFacturesGroupedByStatus();

       //Facture Fournisseurs
       public function  createFournisseurFacture(array $data, UploadedFile $factureFile = null, UploadedFile $justifFile = null);
       public function  getFacturesFournisseursById(int $id);


}
