<?php

namespace App\Interfaces;
use Illuminate\Http\UploadedFile;
 use App\Models\FactureFournisseur;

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
       public function updateFournisseurFacture(
        int $id, 
        array $data, 
        ?UploadedFile $factureFile = null, 
        ?UploadedFile $justifFile = null
    ): ?FactureFournisseur;
       public function  saveFactureSignedPdfFile(UploadedFile $file, int $factureId);
       public function getFactureImpayees();

       //Plan Comptable
       public function  createAccountPlanComptable(array $data);
       public function  getAllAccountPlanComptable();
       public function  getAllAccountPlanComptableForSelect();

       public function  deleteAccountPlanComptable(int $id);
       public function updateAccountPlanComptable(int $id, array $data);
       
       //Journals
       public function GetAllJournals();
       public function GetAllJournalsWithoutRelatedData();

       public function getGrandLivre($dateStart = null, $dateEnd = null);
      public function getAccountsBalance($dateStart = null, $dateEnd = null);
      public function getGrandLivreByTiers($dateStart = null, $dateEnd = null, $tierIds = [], $tierType = null);


      //get files devis factures
        public function getAllDevisFiles();
        public function getAllFacturesClientFiles();
        public function getAllFacturesFournisseursFiles();

     public function getInvoiceStatistics(): array;
     public function getFournisseurInvoiceStatistics(): array;
     public function getAllFacturesByMonth();
     public function getAllFacturesFournisseursByMonth();
     public function getAllventesFacturePayee();
   public function getAllFacturesFournisseursPayee();

   //public project
    public function  createFacturepublicProject(array $data);
    public function saveFacturePdfForPublicProject(UploadedFile $file, int $factureId);

} 

