<?php
namespace App\Services;

use App\Interfaces\ComptabiliteInterface;
use App\Models\Project;
 use App\Models\Facture;
 use App\Models\Offer;
 use App\Models\FactureFournisseur;
 use App\Models\PlanComptable;
 use App\Models\journals;
 use App\Models\JournalEntries;
 use App\Models\Tiers;
 use App\Models\OfferPublic;

use Illuminate\Http\UploadedFile;
 use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ComtabliteService implements ComptabiliteInterface
{
   public function getProjectDetails($projectId)
    {
        $project = Project::with([
            'offer.maitreOuvrageSections',
            'offer.designations',
            'offer.phaseSuivis',
            'offer.divers',
            'offerPublic.maitreOuvrageSections',
            'OfferPubExtraInfos'  
        ])->findOrFail($projectId);

        return $this->formatProjectDetails($project);
    }

    private function formatProjectDetails($project)
    {
        $offer = $project->offer ?? $project->offerPublic;
        
        return [
            'maitre_ouvrages' => $this->getMaitreOuvrages($offer),
            'numero_offre' => $offer->offer_id ?? null,
            'offre_id' => $offer->id ?? null,
            'TVA' => $offer->TVA ?? null,
            'totale_devis_ttc' => $offer->totaleDevisTTC ?? null,
            'taux_rabais' => $offer->taux_rabais ?? null,
            'rabais'=> $offer->rabais ?? null,
            'total_rabais' => $offer->total_rabais ?? null,
            'numero_projet' => $project->project_id_format ?? null,
            'designations' => $this->getDesignations($offer),
            'phase_suivis' => $this->getPhaseSuivis($offer),
            'Divers' => $this->getDivers($offer)
        ];
    }

    private function getMaitreOuvrages($offer)
    {
        if (!$offer->maitreOuvrageSections || $offer->maitreOuvrageSections->isEmpty()) {
            return null;
        }

        return $offer->maitreOuvrageSections->map(function ($maitreOuvrage) {
            return [
              
                'maitre_ouvrage' => $maitreOuvrage->maitre_ouvrage,
                'cin' => $maitreOuvrage->cin,
                'rc' => $maitreOuvrage->rc,
                'ice' => $maitreOuvrage->ice,
                'denomination' => $maitreOuvrage->denomination,
                'nom' => $maitreOuvrage->nom,
                'prenom' => $maitreOuvrage->prenom,
            
            ];
        });
    }

    private function getDesignations($offer)
    {
        if (!$offer->designations || $offer->designations->isEmpty()) {
            return [];
        }

        return $offer->designations->map(function ($designation) {
            return [
                'label' => $designation->label,
                'taux' => $designation->taux,
                'cout' => $designation->cout,
                'CoutAfterRabais' => $designation->CoutAfterRabais,
            ];
        });
    }
 private function getDivers($offer)
    {
        if (!$offer->divers || $offer->divers->isEmpty()) {
            return [];
        }

        return $offer->divers->map(function ($divers) {
            return [
                'label' => $divers->label,
                'valuediv' => $divers->valuediv,
                'CoutAfterRabais' => $divers->CoutAfterRabais,
                 
            ];
        });
    }

       
   
    private function getPhaseSuivis($offer)
    {
        if (!$offer->phaseSuivis || $offer->phaseSuivis->isEmpty()) {
            return [];
        }

        return $offer->phaseSuivis->map(function ($phaseSuivi) {
            return [
                'label' => $phaseSuivi->label,
                'sortie' => $phaseSuivi->sortie,
                'taux' => $phaseSuivi->taux,
                'cout' => $phaseSuivi->cout,
                'total' => $phaseSuivi->total,
                'CoutAfterRabais' => $phaseSuivi->CoutAfterRabais,

            ];
        });
    }

    private function getPhaseEtude($offer)
    {
        // Since designations represent the "phase étude", we return them here
        if (!$offer->designations || $offer->designations->isEmpty()) {
            return [];
        }

        return $offer->designations->map(function ($designation) {
            return [
                'label' => $designation->label,
                'taux' => $designation->taux,
                'cout' => $designation->cout,
                'CoutAfterRabais' => $designation->CoutAfterRabais,

            ];
        });
    }
    


    //Factures methods

public function createFacture(array $data): Facture
{
    return DB::transaction(function () use ($data) {

        $offerId = $data['Offer_id'] ?? null;
        $typeFacture = $data['type_facture'] ?? 'Facture Sans Devis';
         if ($typeFacture === 'Facture Avec Devis') {

            
            $numeroFacture = Facture::generateInvoiceNumber(
                'Facture Avec Devis',
                $offerId,
                null
            );

        } elseif ($typeFacture === 'Facture Sans Devis') {

            $numeroFacture = Facture::generateInvoiceNumber(
                'Facture Sans Devis',
                null,
                null
            );

        } else {

            throw new \InvalidArgumentException(
                "Type de facture invalide pour createFacture : {$typeFacture}"
            );
        }

        // If MO_id is not provided, try to use the first maitreOuvrageSection of the offer
      if (empty($data['MO_id'])) {
    $offerdata = Offer::with('maitreOuvrageSections')->find($offerId);

    $data['MO_id'] = $offerdata->maitreOuvrageSections->first()->id ?? null;
}
        $facture = Facture::create([
            'numero_facture' => $numeroFacture,
            'Offer_id' => $data['Offer_id'] ?? null,
            'MO_id' => $data['MO_id'] ?? null,
            'date_echeance' => $data['date_echeance'] ?? null,
            'type_facture' => $data['type_facture'],
            'montant_ht' => $data['montant_ht'],
            'taux_tva' => $data['taux_tva'],
            'montant_tva' => $data['montant_tva'],
            'montant_ttc' => $data['montant_ttc'],
            'reste_a_facturer' => $data['reste_a_facturer'],
            'date_facturation' => now(),
            'statut' => $data['statut'],
            'ExonorationTVA' => $data['ExonorationTVA'] ?? null,
            'NumeroExonoration' => $data['NumeroExonoration'] ?? null,
            'ModalitePaiement' => $data['ModalitePaiement'] ?? null,
            'nmbr_jours' => $data['nmbr_jours'] ?? null,
            'phases_selectionnees' => $data['phases_selectionnees'] ?? null,
            'articles_selectionnees' => $data['articles_selectionnees'] ?? null,
        ]);


        return $facture;
    });
}


public function createFacturepublicProject(array $data): Facture
{
    return DB::transaction(function () use ($data) {

        /*
        |--------------------------------------------------------------------------
        | PUBLIC OFFER ID
        |--------------------------------------------------------------------------
        */

        $publicOfferId =
            $data['OfferPublic_id'] ?? null;


        if (!$publicOfferId) {

            throw new \InvalidArgumentException(
                'OfferPublic_id est obligatoire.'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | GENERATE UNIQUE FACTURE NUMBER
        |--------------------------------------------------------------------------
        */

        $numeroFacture =
            Facture::generateInvoiceNumber(

                'Facture Offre Public',

                null,

                (int) $publicOfferId

            );


        /*
        |--------------------------------------------------------------------------
        | GET OFFER + MAITRE D'OUVRAGE
        |--------------------------------------------------------------------------
        */

        $offerdata = OfferPublic::with(
            'maitreOuvrageSections'
        )->findOrFail($publicOfferId);


        $data['MO_id'] =
            $offerdata
                ->maitreOuvrageSections
                ->first()
                ?->id;


        /*
        |--------------------------------------------------------------------------
        | CREATE FACTURE
        |--------------------------------------------------------------------------
        */

        $facture = Facture::create([

            'numero_facture' =>

                $numeroFacture,


            'OfferPublic_id' =>

                $publicOfferId,


            'date_echeance' =>

                $data['date_echeance'] ?? null,


            'montant_ht' =>

                $data['montant_ht'] ?? 0,


            'type_facture' =>

                $data['type_facture'] ?? 'Facture Offre Public',


            'taux_tva' =>

                $data['taux_tva'] ?? 20,


            'montant_tva' =>

                $data['montant_tva'] ?? 0,


            'montant_ttc' =>

                $data['montant_ttc'] ?? 0,


            'MO_id' =>

                $data['MO_id'] ?? null,


            'statut' =>

                'en attente',

        ]);


        return $facture;

    });
}

public function saveFacturePdfForPublicProject(UploadedFile $file, int $factureId)
{
    \Log::info('Saving PDF for public project facture:', ['file_name' => $file->getClientOriginalName(), 'facture_id' => $factureId]);

    $facture = Facture::findOrFail($factureId);
    $fileData = $this->storeFacturePdfFileForPublicProject($facture, $file);

    // Update the facture record with the new PDF path
    $facture->FactureFile = $fileData['FactureFile'];
    $facture->save();

    return $facture->fresh();
}

private function storeFacturePdfFileForPublicProject(Facture $facture, UploadedFile $file): array
{
    $directory = 'documents/Factures/' . $facture->id . '/FacturePdf';

    // Ensure directory exists
    if (!file_exists(public_path($directory))) {
        mkdir(public_path($directory), 0777, true);
    }

    // Define a single fixed filename
    $filename = 'Facture-Public-' . $facture->numero_facture . '.' . $file->getClientOriginalExtension();
    $filepath = $directory . '/' . $filename;

    // Delete old file if exists
    if (!empty($facture->FactureFile)) {
        $oldPath = public_path($facture->FactureFile);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Move (overwrite)
    $file->move(public_path($directory), $filename);

    return [
        'FactureFile' => $filepath,
    ];
}





   public function saveFacturePdfFile(UploadedFile $file, int $factureId){
    \Log::info('Fiiiiiiiiiileeeeeeeeee data:', ['file_name' => $file->getClientOriginalName()]);

    $facture = Facture::findOrFail($factureId);
    $fileData = $this->storeFacturePdfFile($facture, $file);

    // Update the facture record with the new PDF path
    $facture->FactureFile = $fileData['FactureFile'];
    $facture->save();

    return $facture->fresh();
}
   private function storeFacturePdfFile(Facture $facture, UploadedFile $file): array
{
    $directory = 'documents/Factures/' . $facture->id . '/FacturePdf';

    // Ensure directory exists
    if (!file_exists(public_path($directory))) {
        mkdir(public_path($directory), 0777, true);
    }

    // Define a single fixed filename
    $filename = 'Facture-' . $facture->numero_facture . '.' . $file->getClientOriginalExtension();
    $filepath = $directory . '/' . $filename;

    // 🔥 Delete old file if exists
    // Check the same field you're updating
    if (!empty($facture->FactureFile)) {
        $oldPath = public_path($facture->FactureFile);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Move (overwrite)
    $file->move(public_path($directory), $filename);

    return [
        'FactureFile' => $filepath,
    ];
}
    /**
     * Get invoice by ID with offer relationship
     */
    public function getFactureWithOffer(int $id): ?Facture
    {
        return Facture::with('offer','offerPublic')->find($id);
    }

    /**
     * Get all invoices for a project
     */
    public function getFacturesByOffer(int $offerId)
    {
        return Facture::where('Offer_id', $offerId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
    public function getFactures()
    {
        return Facture::with([
        'maitreOuvrage:id,nom,prenom,denomination,tel,Watsp,email','offer.maitreOuvrageSections:id,offer_id,nom,prenom,denomination','offerPublic.maitreOuvrageSections:id,nom,prenom,denomination,tel,Watsp,email'       
    ])->orderBy('created_at', 'desc')->get();
    }
    
    public function getFacturesById(int $id): ?Facture
    {
        return Facture::find($id);
    }

    public function getFactureNotPaid()
{
    $today = Carbon::today();

    return Facture::with([
        'offer:id,project_title_prov',
        'offer.maitreOuvrageSections:id,offer_id,nom,prenom,denomination,tel,Watsp,email',
        'maitreOuvrage:id,nom,prenom,denomination,tel,Watsp,email',
    ])
    ->whereNotNull('date_facturation')
    ->whereNotNull('nmbr_jours')
    ->where('statut', '!=', 'Payée')
    ->get([
        'id',
        'numero_facture',
        'type_facture',
        'Offer_id',
        'MO_id',
        'montant_ht',
        'montant_tva',
        'montant_ttc',
        'reste_a_facturer',
        'date_facturation',
        'statut',
        'nmbr_jours',
    ])
    ->filter(function ($facture) use ($today) {
        $dueDate = Carbon::parse($facture->date_facturation)
            ->addDays($facture->nmbr_jours);

        return $today->greaterThan($dueDate);
    })
    ->map(function ($facture) use ($today) {

        $dueDate = Carbon::parse($facture->date_facturation)
            ->addDays($facture->nmbr_jours);

        $daysLate = $dueDate->diffInDays($today);

        // Determine maître d’ouvrage source
        $mo = $facture->maitreOuvrage
            ?? optional($facture->offer)->maitreOuvrageSections->first();

        return [
            'id' => $facture->id,
            'numero_facture' => $facture->numero_facture,
            'statut' => 'Impayée',
            'date_facturation' => $facture->date_facturation,
            'date_echeance' => $dueDate->toDateString(),
            'jours_de_retard' => $daysLate,

            'montant_ht' => $facture->montant_ht,
            'montant_tva' => $facture->montant_tva,
            'montant_ttc' => $facture->montant_ttc,
            'reste_a_facturer' => $facture->reste_a_facturer,
            'type_facture' => $facture->type_facture,

            // Project
            'project_title_prov' => optional($facture->offer)->project_title_prov,

            // Maître d’ouvrage (normalized)
            'maitre_ouvrage' => $mo ? [
                'nom' => $mo->nom,
                'prenom' => $mo->prenom,
                'denomination' => $mo->denomination,
                'tel' => $mo->tel,
                'watsp' => $mo->Watsp,
                'email' => $mo->email,
            ] : null,
        ];
    })
    ->values();
}

public function updateFactureDetails(int $factureId, array $data): ?Facture
{
    try {
        \Log::info('=== UPDATE FACTURE DETAILS START ===');
        $facture = Facture::findOrFail($factureId);
        
        \Log::info('Facture found:', ['id' => $facture->id, 'current_statut' => $facture->statut]);
        \Log::info('Received data:', $data);
        
        // Handle file upload if present
        if (isset($data['UploadedFile']) && $data['UploadedFile'] instanceof UploadedFile) {
            \Log::info('Processing file upload...');
            $fileData = $this->storeFactureFile($facture, $data['UploadedFile']);
            
            // Update file-related fields
            $facture->UploadedFile = $fileData['filename'];
            
            // If it's a PDF, update chemin_pdf
            if ($data['UploadedFile']->getClientOriginalExtension() === 'pdf') {
                $facture->chemin_pdf = $fileData['filepath'];
            }
            
            \Log::info('File stored:', $fileData);
        }
        
        // Update other fields if provided
        $updates = [];
        
        if (!empty($data['statut'])) {
            $updates['statut'] = $data['statut'];
            \Log::info('Setting statut to: ' . $data['statut']);
        }
        
        if (!empty($data['Mode_Paiement'])) {
            $updates['Mode_Paiement'] = $data['Mode_Paiement'];
        }
        
        if (isset($data['Remarque'])) {
            $updates['Remarque'] = $data['Remarque'];
        }
        if (isset($data['VenteAccount'])) {
            $updates['VenteAccount'] = $data['VenteAccount'];
        }
        if (isset($data['TVAAccount'])) {
            $updates['TVAAccount'] = $data['TVAAccount'];
        }
        if (isset($data['BanqueName'])) {
            $updates['BanqueName'] = $data['BanqueName'];
        }
        if (isset($data['CaisseAccount'])) {
            $updates['CaisseAccount'] = $data['CaisseAccount'];
        }
        if (isset($data['date_echeance'])) {
            $updates['date_echeance'] = $data['date_echeance'];
        }
        \Log::info('Updates to apply:', $updates);
        
        // Apply updates
        if (!empty($updates)) {
            $facture->update($updates);
        }
        
        \Log::info('Facture after update:', $facture->fresh()->toArray());
        \Log::info('=== UPDATE FACTURE DETAILS END ===');
        
        return $facture->fresh();
        
    } catch (\Exception $e) {
        \Log::error('Error updating facture details: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        return null;
    }
}
 
  private function storeFactureFile(Facture $facture, UploadedFile $file): array
{
    $directory = 'documents/Factures/' . $facture->id;

    // Ensure directory exists
    if (!file_exists(public_path($directory))) {
        mkdir(public_path($directory), 0777, true);
    }

    // Define a single fixed filename
    $filename = 'Regelement-00' . $facture->id . '.' . $file->getClientOriginalExtension();
    $filepath = $directory . '/' . $filename;

    // 🔥 Delete old file if exists
    if (!empty($facture->UploadedFile)) {
        $oldPath = public_path($directory . '/' . $facture->UploadedFile);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Move (overwrite)
    $file->move(public_path($directory), $filename);

    return [
        'filename' => $filename,
        'filepath' => $filepath,
    ];
}

  //store Recus files 
  public function SaveRecus(int $factureId, array $data): ?Facture
{
    try {
         $facture = Facture::findOrFail($factureId);
         
        // Handle file upload if present
        if (isset($data['RecuRas']) && $data['RecuRas'] instanceof UploadedFile) {

            $fileData = $this->storeRecuRasFiles($facture, $data['RecuRas']);

            // Update file-related fields
            $facture->RecuRas = $fileData['filepath'];
    
        }
        if (isset($data['RecuRTva']) && $data['RecuRTva'] instanceof UploadedFile) {

            $fileData = $this->storeRecuRTvaFiles($facture, $data['RecuRTva']);

            // Update file-related fields
            $facture->RecuRTva = $fileData['filepath'];

        }
        $facture->save();
        return $facture->fresh();
        
    } catch (\Exception $e) {
        \Log::error('Error updating facture details: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        return null;
    }
}
   private function storeRecuRasFiles(Facture $facture, UploadedFile $file): array
{
    $directory = 'documents/Factures/' . $facture->id . '/Recus';

    // Ensure directory exists
    if (!file_exists(public_path($directory))) {
        mkdir(public_path($directory), 0777, true);
    }

    // Define a single fixed filename
    $filename = 'RecuRas-' . $facture->id . '.' . $file->getClientOriginalExtension();
    $filepath = $directory . '/' . $filename;

    // 🔥 Delete old file if exists
    if (!empty($facture->RecuRas)) {
        $oldPath = public_path($directory . '/' . $facture->RecuRas);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Move (overwrite)
    $file->move(public_path($directory), $filename);

    return [
        'filename' => $filename,
        'filepath' => $filepath,
    ];
}
    
 private function storeRecuRTvaFiles(Facture $facture, UploadedFile $file): array
{
    $directory = 'documents/Factures/' . $facture->id . '/Recus';

    // Ensure directory exists
    if (!file_exists(public_path($directory))) {
        mkdir(public_path($directory), 0777, true);
    }

    // Define a single fixed filename
    $filename = 'RecuRTVA-' . $facture->id . '.' . $file->getClientOriginalExtension();
    $filepath = $directory . '/' . $filename;

    // 🔥 Delete old file if exists
    if (!empty($facture->RecuRTva)) {
        $oldPath = public_path($directory . '/' . $facture->RecuRTva);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Move (overwrite)
    $file->move(public_path($directory), $filename);

    return [
        'filename' => $filename,
        'filepath' => $filepath,
    ];
}   
public function getNumberFacturesGroupedByStatus(){

$CountNotPaid=$this->getNumberFacturesNotPaid();
$CountPaid=$this->getNumberFacturesPaid();
$CountInProgress=$this->getNumberFacturesInProgress();


    return [
        'NotPaid' => $CountNotPaid,
        'Paid' => $CountPaid,
        'InProgress' => $CountInProgress,

    ];

}

private function getNumberFacturesNotPaid(){
 return Facture::
 select(
    DB::raw('YEAR(created_at) as year'),
    DB::raw('MONTH(created_at) as month'),
    DB::raw('COUNT(*) as total')
    )->where('statut', 'Impayée') 
    ->groupBy('year','month')
    ->orderBy('month')
    ->get(); 
}
private function getNumberFacturesPaid(){
return Facture:: select(
    DB::raw('YEAR(created_at) as year'),
    DB::raw('MONTH(created_at) as month'),
    DB::raw('COUNT(*) as total')
    )->where('statut', 'Payée') 
    ->groupBy('year','month')
    ->orderBy('month')
    ->get(); 
}

private function getNumberFacturesInProgress(){
return Facture::select(
    DB::raw('YEAR(created_at) as year'),
    DB::raw('MONTH(created_at) as month'),
    DB::raw('COUNT(*) as total')
    )->where('statut', 'en attente') 
    ->groupBy('year','month')
    ->orderBy('month')
    ->get(); 
}
// Fournisseur Facture
public function createFournisseurFacture(array $data, UploadedFile $factureFile = null, UploadedFile $justifFile = null)
{
    // Create the facture first
    $facture = FactureFournisseur::create($data);
    
    // Store facture file if provided
    if ($factureFile) {
        $factureFileInfo = $this->storeFournisseurFactureFiles($facture, $factureFile);
        $facture->update(['AttachementFacture' => $factureFileInfo['filepath']]);
    }
    
    // Store justification file if provided
    if ($justifFile) {
        $justifFileInfo = $this->storeJustifPaiementFiles($facture, $justifFile);
        $facture->update(['Justif_paiement' => $justifFileInfo['filepath']]);
    }
    
    return $facture->fresh(); // Return refreshed instance with file names
}
private function storeJustifPaiementFiles(FactureFournisseur $facture, UploadedFile $file): array
{
    $directory = 'documents/FacturesFournisseur/' . $facture->id . '/JustifPaiement';

    // Ensure directory exists
    if (!file_exists(public_path($directory))) {
        mkdir(public_path($directory), 0777, true);
    }

    // Define a single fixed filename
    $filename = 'JustifPaiement-' . $facture->id . '.' . $file->getClientOriginalExtension();
    $filepath = $directory . '/' . $filename;

    // 🔥 Delete old file if exists
    if (!empty($facture->Justif_paiement)) {
        $oldPath = public_path($directory . '/' . $facture->Justif_paiement);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Move (overwrite)
    $file->move(public_path($directory), $filename);

    return [
        'filename' => $filename,
        'filepath' => $filepath,
    ];
}

private function storeFournisseurFactureFiles(FactureFournisseur $facture, UploadedFile $file): array
{
    $directory = 'documents/FacturesFournisseur/' . $facture->id . '/Facture';

    // Ensure directory exists
    if (!file_exists(public_path($directory))) {
        mkdir(public_path($directory), 0777, true);
    }

    // Define a single fixed filename
    $filename = 'FactureFournisseur-' . $facture->id . '.' . $file->getClientOriginalExtension();
    $filepath = $directory . '/' . $filename;

    // 🔥 Delete old file if exists
    if (!empty($facture->AttachementFacture)) {
        $oldPath = public_path($facture->AttachementFacture);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Move (overwrite)
    $file->move(public_path($directory), $filename);

    return [
        'filename' => $filename,
        'filepath' => $filepath,
    ];
}
   public function getFacturesFournisseurs()
    { 
    return FactureFournisseur::with('Fournisseur.typeFournisseur')->orderBy('created_at', 'desc')
            ->get();
    }
      public function getFacturesFournisseursById(int $id)   
    {
        return FactureFournisseur::with('Fournisseur.typeFournisseur')->find($id);
    }
    public function updateFournisseurFacture(
    int $id, 
    array $data, 
    ?UploadedFile $factureFile = null, 
    ?UploadedFile $justifFile = null
): ?FactureFournisseur
{
    try {
        \Log::info('=== UPDATE FOURNISSEUR FACTURE START ===');
        $facture = FactureFournisseur::findOrFail($id);
        
        \Log::info('Facture found:', ['id' => $facture->id]);
        \Log::info('Received data:', $data);
        
        // Update basic data
        $facture->update($data);
        
        // Store updated facture file if provided
        if ($factureFile) {
            $factureFileInfo = $this->storeFournisseurFactureFiles($facture, $factureFile);
            $facture->update(['AttachementFacture' => $factureFileInfo['filepath']]);
        }
        
        // Store updated justification file if provided
        if ($justifFile) {
            $justifFileInfo = $this->storeJustifPaiementFiles($facture, $justifFile);
            $facture->update(['Justif_paiement' => $justifFileInfo['filepath']]);
        }
        
        \Log::info('Facture updated successfully:', ['id' => $facture->id]);
        \Log::info('=== UPDATE FOURNISSEUR FACTURE END ===');
        
        return $facture->fresh();
        
    } catch (\Exception $e) {
        \Log::error('Error updating fournisseur facture: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        return null;
    }
}
private function deleteFournisseurFactureFile(FactureFournisseur $facture, string $field): void
{
    if (!empty($facture->$field)) {
        $oldPath = public_path($facture->$field);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
        $facture->update([$field => null]);
    }
}

 public function saveFactureSignedPdfFile(UploadedFile $file, int $factureId){
    \Log::info('Fiiiiiiiiiileeeeeeeeee data:', ['file_name' => $file->getClientOriginalName()]);

    $facture = Facture::findOrFail($factureId);
    $fileData = $this->storeFactureSignedPdfFile($facture, $file);

    // Update the facture record with the new PDF path
    $facture->FactureSignedFile = $fileData['FactureSignedFile'];
    $facture->save();

    return $facture->fresh();
}
   private function storeFactureSignedPdfFile(Facture $facture, UploadedFile $file): array
{
    $directory = 'documents/Factures/' . $facture->id . '/FactureSignedPdf';

    // Ensure directory exists
    if (!file_exists(public_path($directory))) {
        mkdir(public_path($directory), 0777, true);
    }

    // Define a single fixed filename
    $filename = 'Facture_Signé-' . $facture->numero_facture . '.' . $file->getClientOriginalExtension();
    $filepath = $directory . '/' . $filename;

    // 🔥 Delete old file if exists
    // Check the same field you're updating
    if (!empty($facture->FactureSignedFile)) {
        $oldPath = public_path($facture->FactureSignedFile);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Move (overwrite)
    $file->move(public_path($directory), $filename);

    return [
        'FactureSignedFile' => $filepath,
    ];
}
 public function getFactureImpayees() {
        return FactureFournisseur::where('Status_paiement', 'Impayée')->with('Fournisseur')->get();
    }

//Plan Comptable
public function createAccountPlanComptable(array $data)
{
    return PlanComptable::create($data);

}

public function getAllAccountPlanComptable()
{
  $accounts = PlanComptable::with('tiers.tierable')->get();
    return $accounts;
}
public function getAllAccountPlanComptableForSelect()
{

    return PlanComptable::with(['tiers','tiers.tierable' ])->get();
}
public function deleteAccountPlanComptable(int $id)
{
    $plan = PlanComptable::findOrFail($id);
    $plan->delete();
}
  
public function updateAccountPlanComptable(int $id, array $data)
{
    $plan = PlanComptable::findOrFail($id);
    $plan->update($data);
    return $plan;
}


//Journals 
public function getAllJournals()
{
    return journals::with([
        // Load journal entries
        'journalEntries',
        'journalEntries.Account',
        // Load Tier but only id and plan_comptable_id
         'journalEntries.Tier.tierable' ,
        // Load planComptable but only numero
        'journalEntries.Tier.planComptable' => function($query) {
            $query->select('id', 'numero');
        },
    ])->get();
}

public function GetAllJournalsWithoutRelatedData()
{
    return journals::all();
}

   public function getGrandLivre($dateStart = null, $dateEnd = null)
    {
        $query = JournalEntries::with(['Account', 'Journal', 'Tier'])
            ->orderBy('Account_Num')
            ->orderBy('date');

        if ($dateStart && $dateEnd) {
            $query->whereBetween('date', [$dateStart, $dateEnd]);
        }

        $entries = $query->get()->groupBy('Account_Num');

        $grandLivre = [];

        foreach ($entries as $accountNum => $lines) {

            $account = PlanComptable::find($accountNum);

            // ✅ Opening balance before period
            $solde = 0;

            if ($dateStart) {
                $solde = JournalEntries::where('Account_Num', $accountNum)
                    ->where('date', '<', $dateStart)
                    ->sum(DB::raw('debit - credit'));
            }

            $rows = [];

            // 🟡 Add opening line (AN)
            if ($solde != 0) {
                $rows[] = [
                    'date' => $dateStart,
                    'journal' => 'AN',
                    'piece' => null,
                    'libelle' => 'A NOUVEAUX',
                    'debit' => $solde > 0 ? $solde : 0,
                    'credit' => $solde < 0 ? abs($solde) : 0,
                    'solde' => $solde
                ];
            }

            foreach ($lines as $entry) {

                $solde += ($entry->debit - $entry->credit);

                $rows[] = [
                    'date' => $entry->date,
                    'journal' => optional($entry->Journal)->name,
                    'piece' => $entry->num_facture,
                    'libelle' => $entry->libelle,
                    'debit' => $entry->debit,
                    'credit' => $entry->credit,
                    'solde' => $solde,
                    'tier' => optional($entry->Tier)->name,
                ];
            }

            $grandLivre[] = [
                'account_num' => optional($account)->numero,
                'account_name' => optional($account)->intitule,
                'solde_final' => $solde,
                'type_solde' => $solde >= 0 ? 'Débiteur' : 'Créditeur',
                'lignes' => $rows
            ];
        }

        return $grandLivre;
    }
    public function getAccountsBalance($dateStart = null, $dateEnd = null)
{
    $query = JournalEntries::query();

    if ($dateStart && $dateEnd) {
        $query->whereBetween('date', [$dateStart, $dateEnd]);
    }

    // Group by account
    $entries = $query->get()->groupBy('Account_Num');

    $balances = [];

    foreach ($entries as $accountNum => $lines) {

        $account = PlanComptable::find($accountNum);

        $totalDebit = $lines->sum('debit');
        $totalCredit = $lines->sum('credit');

        $solde = $totalDebit - $totalCredit;

        $balances[] = [
            'account_num' => optional($account)->numero,
            'account_name' => optional($account)->intitule,
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'solde_debit' => $solde > 0 ? $solde : 0,
            'solde_credit' => $solde < 0 ? abs($solde) : 0,
        ];
    }

    // Calculate total for all accounts
    $totalDebitAll = collect($balances)->sum('total_debit');
    $totalCreditAll = collect($balances)->sum('total_credit');
    $totalSoldeDebit = collect($balances)->sum('solde_debit');
    $totalSoldeCredit = collect($balances)->sum('solde_credit');

    return [
        'balances' => $balances,
        'totals' => [
            'total_debit' => $totalDebitAll,
            'total_credit' => $totalCreditAll,
            'total_solde_debit' => $totalSoldeDebit,
            'total_solde_credit' => $totalSoldeCredit,
        ],
    ];
}


public function getGrandLivreByTiers($dateStart = null, $dateEnd = null, $tierIds = [], $tierType = null)
{
    $query = JournalEntries::with(['Account', 'Journal', 'ClientTier'])
        ->orderBy('client_tier_id')
        ->orderBy('date');

    // Date filter
    if ($dateStart && $dateEnd) {
        $query->whereBetween('date', [$dateStart, $dateEnd]);
    }

    // Filter by multiple tier IDs
    if (!empty($tierIds)) {
        $query->whereIn('client_tier_id', $tierIds);
    }

    // Filter by tier type (Client / Fournisseur)
    if ($tierType) {
       $query->whereHas('ClientTier', function ($q) use ($tierType) {
            $q->where('tierable_type', $tierType);
        });
    }

    $entries = $query->get()->groupBy('client_tier_id');

    $grandLivreTiers = [];

    foreach ($entries as $id => $lines) {
$tier = $lines->first()->ClientTier;
        // Opening balance before period
        $solde = 0;
        if ($dateStart) {
            $soldeQuery = JournalEntries::where('client_tier_id', $id)
                ->where('date', '<', $dateStart);

            if ($tierType) {
               $soldeQuery->whereHas('ClientTier', fn($q) => $q->where('tierable_type', $tierType));
            }

            $solde = $soldeQuery->sum(DB::raw('debit - credit'));
        }

        $rows = [];

        if ($solde != 0) {
            $rows[] = [
                'date' => $dateStart,
                'journal' => 'AN',
                'piece' => null,
                'libelle' => 'A NOUVEAUX',
                'debit' => $solde > 0 ? $solde : 0,
                'credit' => $solde < 0 ? abs($solde) : 0,
                'solde' => $solde,
            ];
        }

        foreach ($lines as $entry) {
            $solde += ($entry->debit - $entry->credit);

            $rows[] = [
                'date' => $entry->date,
                'journal' => optional($entry->Journal)->name,
                'piece' => $entry->num_facture,
                'libelle' => $entry->libelle,
                'debit' => $entry->debit,
                'credit' => $entry->credit,
                'solde' => $solde,
                'account_num' => optional($entry->Account)->numero,
                'account_name' => optional($entry->Account)->intitule,
            ];
        }

        $grandLivreTiers[] = [
            'tier_id' => $id,
            'tier_name' => optional($tier)->name,
            'tier_type' => optional($tier)->tierable_type,
            'solde_final' => $solde,
            'type_solde' => $solde > 0 
    ? 'Débiteur' 
    : ($solde < 0 ? 'Créditeur' : 'Soldé'),
            'lignes' => $rows,
        ];
    }

    return $grandLivreTiers;
}

//getfiles methods
       public function getAllDevisFiles()
{
    $devisFiles = Offer::whereNotNull('filepath')->get();

    return $devisFiles->map(function ($file) {
        return [
            'id' => $file->id,
            'filepath' => $file->filepath,
            'filename' => $file->filename,
        ];
    });
}
        public function getAllFacturesClientFiles(){
    $factureFiles = Facture::whereNotNull('FactureFile')->get();
    
    return $factureFiles->map(function ($file) {
        return [
            'id' => $file->id,
            'numero_facture'=>$file->numero_facture,
            'FactureFile' => $file->FactureFile,
            'FactureSignedFile' => $file->FactureSignedFile,
        ];
        }
        );
}

        public function getAllFacturesFournisseursFiles(){
    $factureFournisseurFiles = FactureFournisseur::whereNotNull('AttachementFacture')->get();
    return $factureFournisseurFiles->map(function ($file) {
        return [
            'id' => $file->id,
            'Ref_Facture' => $file->Ref_Facture,
            'AttachementFacture' => $file->AttachementFacture,
            'Justif_paiement' => $file->Justif_paiement,
        ];
        }
        );
        }

public function getInvoiceStatistics(): array
    {
        $query = Facture::query();
       
        // Get counts by status in one query
        $statistics = $query->select('statut', DB::raw('count(*) as total'))
            ->groupBy('statut')
            ->get()
            ->keyBy('statut');
        
        return [
            'Payée' => $statistics['Payée']->total ?? 0,
            'Impayée' => $statistics['Impayée']->total ?? 0,
            'en attente' => $statistics['en attente']->total ?? 0,
            'total' => ($statistics['Payée']->total ?? 0) + 
                      ($statistics['Impayée']->total ?? 0) + 
                      ($statistics['en attente']->total ?? 0)
        ];
    }
    public function getFournisseurInvoiceStatistics(): array
    {
        $query = FactureFournisseur::query();
       
        // Get counts by status in one query
        $statistics = $query->select('Status_paiement', DB::raw('count(*) as total'))
            ->groupBy('Status_paiement')
            ->get()
            ->keyBy('Status_paiement');
        
        return [
            'Payée' => $statistics['Payée']->total ?? 0,
            'Impayée' => $statistics['Impayée']->total ?? 0,
            'en attente' => $statistics['en attente']->total ?? 0,
            'total' => ($statistics['Payée']->total ?? 0) + 
                      ($statistics['Impayée']->total ?? 0) + 
                      ($statistics['en attente']->total ?? 0)
        ];
    }
   public function getAllFacturesByMonth()
{
    return Facture::select('numero_facture', 'FactureFile', 'date_facturation','id')
        ->orderBy('date_facturation', 'desc')
        ->get()
        ->groupBy(function ($facture) {
            return $facture->date_facturation->format('Y-m');
        });
}
  public function getAllFacturesFournisseursByMonth()
{
    return FactureFournisseur::select('Ref_Facture', 'AttachementFacture', 'Date_Facturation','id')
        ->orderBy('Date_Facturation', 'desc')
        ->get()
        ->groupBy(function ($facture) {
            return $facture->Date_Facturation->format('Y-m');
        });
}

public function getAllventesFacturePayee()
{
    return Facture::with('offer.maitreOuvrageSections','maitreOuvrage')->where('statut', 'Payée')
        ->select('numero_facture', 'date_facturation','id','montant_ttc','montant_ht','MO_id','Offer_id')
        ->get();
         
}


public function getAllFacturesFournisseursPayee()
{
    return FactureFournisseur::with('Fournisseur.typeFournisseur')->where('Status_paiement', 'Payée')
        ->select('Ref_Facture', 'Date_Facturation','id','Montants','Montant_HT','Fournisseur_id')
        ->get();
}
}