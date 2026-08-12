<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\ComptabiliteInterface;
use App\Http\Requests\StoreFactureRequest;
use App\Models\Facture;
use App\Models\Fournisseur;
use App\Models\PlanComptable;
use App\Services\FactureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Interfaces\JournalEntriesInterface;
use App\Models\FactureFournisseur;
use App\Models\BankAccount;
use App\Models\MaitreOuvrageSection;
use App\Models\Taxe;
use App\Models\Tiers;
use App\Models\JournalEntries;
use Illuminate\Support\Facades\DB;
class ComptabiliteController extends Controller
{
 
    private $comptabiliteService;
    private $journalEntriesService;

    public function __construct(ComptabiliteInterface $comptabiliteService,JournalEntriesInterface $journalEntriesService)
    {
        $this->comptabiliteService = $comptabiliteService;
        $this->journalEntriesService = $journalEntriesService;

    }

    public function getProjectDetails($projectId)
    {
        $projectDetails = $this->comptabiliteService->getProjectDetails($projectId);

        return response()->json([
            'data' => $projectDetails
        ]);
    }
public function getFactureNotPaidData()
    {
        $factureData = $this->comptabiliteService->getFactureNotPaid();

        return response()->json([
            'data' => $factureData
        ]);
    }

public function getFactureCountStatus()
    {
        $factureCountData = $this->comptabiliteService->getNumberFacturesGroupedByStatus();

        return response()->json([
            'data' => $factureCountData
        ]);
    }



  public function getImpayees()
    {
        $factures = $this->comptabiliteService->getFactureImpayees();

        return response()->json($factures);
    }

    public function store(StoreFactureRequest $request): JsonResponse
{
    \Log::info('Request data:', $request->all());

    try {
        // Get validated data (WITHOUT files)
        $data = $request->validated();
 

        $facture = $this->comptabiliteService->createFacture($data);

        return response()->json([
            'success' => true,
            'message' => 'Facture créée avec succès',
            'data' => [
                'facture' => $facture,
                'numero_facture' => $facture->numero_facture
            ]
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la création de la facture',
            'error' => $e->getMessage()
        ], 500);
    }
}



    /**
     * Save PDF for invoice
     */
public function savePDF(Request $request, string $factureId): JsonResponse
{
    $request->validate([
        'FactureFile' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
    ]);

    try {
        // Get the uploaded file from the request
        $file = $request->file('FactureFile');
        
        // Pass the UploadedFile object directly, not an array
        $facture = $this->comptabiliteService->saveFacturePdfFile($file, $factureId);

        return response()->json([
            'success' => true,
            'message' => 'PDF enregistré avec succès',
            'data' => $facture
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'enregistrement du PDF',
            'error' => $e->getMessage()
        ], 500);
    }
}

  public function saveFactureSignedPDF(Request $request, string $factureId): JsonResponse
{
    // Debug logging
    \Log::info('Request data:', $request->all());
    \Log::info('Files in request:', $request->file() ? array_keys($request->file()) : ['no files']);
    
    if ($request->hasFile('FactureSignedFile')) {
        \Log::info('FactureSignedFile found:', [
            'name' => $request->file('FactureSignedFile')->getClientOriginalName(),
            'size' => $request->file('FactureSignedFile')->getSize(),
            'mime' => $request->file('FactureSignedFile')->getMimeType()
        ]);
    }

    $request->validate([
        'FactureSignedFile' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
    ]);

    try {
        // Get the uploaded file from the request
        $file = $request->file('FactureSignedFile');
        
        if (!$file) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun fichier trouvé dans la requête'
            ], 400);
        }
        
        // Pass the UploadedFile object directly, not an array
        $facture = $this->comptabiliteService->saveFactureSignedPdfFile($file, $factureId);

        return response()->json([
            'success' => true,
            'message' => 'PDF enregistré avec succès',
            'data' => $facture
        ]);

    } catch (\Exception $e) {
        \Log::error('Error saving signed facture PDF:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'enregistrement du PDF',
            'error' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Get invoices by project
     */
    public function getByOffer(int $offerId): JsonResponse
    {
        try {
            $factures = $this->comptabiliteService->getFacturesByOffer($offerId);

            return response()->json([
                'success' => true,
                'data' => $factures
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des factures',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function GetAllFactures(): JsonResponse
    {
        try {
            $factures = $this->comptabiliteService->getFactures();

            return response()->json([
                'success' => true,
                'data' => $factures
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des factures',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Download invoice PDF
     */
    public function downloadPDF(int $id)
    {
        try {
            $facture = Facture::findOrFail($id);

            if (!$facture->chemin_pdf || !Storage::disk('public')->exists($facture->chemin_pdf)) {
                return response()->json([
                    'success' => false,
                    'message' => 'PDF non trouvé'
                ], 404);
            }

            return Storage::disk('public')->download($facture->chemin_pdf);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du téléchargement du PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getFactureById(int $id): JsonResponse
    {
        try {
            $facture = $this->comptabiliteService->getFacturesById($id);

            if (!$facture) {
                return response()->json([
                    'success' => false,
                    'message' => 'Facture non trouvée'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $facture
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la facture',
                'error' => $e->getMessage()
            ], 500);
        }
    }
   public function updateDetails(Request $request, $id)
{
 
    // For FormData, we need to get data differently
    $statut = $request->input('statut');
    $modePaiement = $request->input('Mode_Paiement');
    $remarque = $request->input('Remarque');
    $VenteAccount = $request->input('VenteAccount');
    $TVAAccount = $request->input('TVAAccount');
    $BanqueName = $request->input('BanqueName');
    $CaisseAccount = $request->input('CaisseAccount');
    $date_echeance = $request->input('date_echeance');
    $NumCheque = $request->input('NumCheque');
   
    
    $request->validate([
        'statut' => 'nullable',
          'VenteAccount' => 'nullable',
        'TVAAccount' => 'nullable',
        'BanqueName' => 'nullable',
        'CaisseAccount' => 'nullable',
        'Mode_Paiement' => 'nullable',
        'UploadedFile' => 'nullable',
        'Remarque' => 'nullable',
        'date_echeance'=> 'nullable',
        'NumCheque'=> 'nullable',
    ]); 
    $Facture = Facture::with('maitreOuvrage')->find($id ?? null);
    $oldStatus = $Facture->statut;
$newStatus =$statut ?? null;
     if ($oldStatus !== 'Payée' && $newStatus === 'Payée') {
    $mo = MaitreOuvrageSection::with('tierable.planComptable')
        ->find($Facture->MO_id ?? null);
        $MoTierId = $mo 
        ? $mo->tierable?->id
        : null;
        $moTierNom= $mo
        ? $mo->nom
        : null;
        $moTierpreNom= $mo
        ? $mo->prenom
        : null;
        $moPlanComptableId = $mo->plan_comptable_id;
         

        $tvaTaxe20 = Taxe::where('taux', 20)->first();

$tvaTiers = Tiers::where([
    'tierable_id' => $tvaTaxe20->id,
    'tierable_type' => Taxe::class
])->first();

$tvaTierId = $tvaTiers ? $tvaTiers->id : null;
  $dataForJournalEntries = [
     //vente
    [
    'num_facture'   => $Facture->numero_facture ?? null,
    'tier_id'       => null,
    'client_tier_id'=> $MoTierId,
    'reference'  => ($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
    'Account_Num'   => $VenteAccount ?? null,
    'libelle'       => 'Ventes: facture n°' . ($Facture->numero_facture  ?? ''),
    'debit'         =>  null,
    'credit'        => $Facture->montant_ht ?? null,
],
    //TVA
    [
        'num_facture'   => $Facture->numero_facture ?? null,
        'tier_id'       => $tvaTierId,
        'client_tier_id'=> $MoTierId,
        'reference'  => ($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
        'Account_Num'   =>$TVAAccount ?? null,
        'libelle'       => 'Etat - TVA Facturée 20%',
        'debit'         =>  null,
        'credit'        =>  $Facture->montant_tva ?? null,
    ],
    //client
    [
        'num_facture'   => $Facture->numero_facture  ?? null,
        'tier_id'       => $MoTierId,
        'client_tier_id'=> $MoTierId,
        'reference'  => ($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
        'Account_Num'   => $moPlanComptableId,
        'libelle'       => 'Client ' . ($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
        'date_echeance' => $date_echeance,
        'debit'         =>  $Facture->montant_ttc ?? null,
        'credit'        =>  null,
    ]
];

$this->journalEntriesService->createEntriesForFactClient($dataForJournalEntries);
   if($modePaiement==='Espèce'){
 $dataForJournalEntriesCaisse = [
     //client
    [
        'num_facture'   => $Facture->numero_facture ?? null,
        'tier_id'       => $MoTierId,
        'client_tier_id'=> $MoTierId,
        'reference'  => ($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
        'Account_Num'   =>$moPlanComptableId,
        'libelle'       =>  'Client ' . ($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
        'debit'         => $Facture->montant_ttc ?? null,
        'credit'        =>  null,
    ]  ,
    //Caisse
   [
    'num_facture'   =>$Facture->numero_facture ?? null,
    'tier_id'       => null,
    'client_tier_id'=> $MoTierId,
    'reference'  => ($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
    'Account_Num'   => $CaisseAccount ?? null,
    'libelle'       => 'Paiement facture n°' . ($Facture->numero_facture  ?? ''),
    'debit'         => null,
    'credit'        => $Facture->montant_ttc ?? null,
]
    
];
$this->journalEntriesService->createEntriesForFactFournisseurCaisse($dataForJournalEntriesCaisse);
    }
    // Banque/Cheque
  elseif($modePaiement==='Chèque' || $modePaiement==='Virement'){
   $bank = BankAccount::with('tierable')->find($BanqueName ?? null);

$BankAccountPlanComptableId = $bank ? $bank->plan_comptable_id : null;

$bankTierId = $bank && $bank->tierable
    ? $bank->tierable->id
    : null;
$bankTierName = $bank && $bank->tierable
    ? $bank->tierable->name
    : null;

 $dataForJournalEntriesBanque = [
     //client
    [
        'num_facture'   =>  $Facture->numero_facture ?? null,
        'tier_id'       => $MoTierId,
    'client_tier_id'=> $MoTierId,
        'reference'  => ($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
        'Account_Num'   =>$moPlanComptableId,
        'libelle'       => 'Client: '.($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
        'debit'         => $Facture->montant_ttc ??null,
        'credit'        =>  null,
    ]  ,
    //Banque
   [
    'num_facture'   =>$Facture->numero_facture ?? null,
    'tier_id'       => $bankTierId,
    'client_tier_id'=> $MoTierId,
    'reference'  => ($moTierNom ?? '').' '. ($moTierpreNom ?? ''),
    'Account_Num'   => $BankAccountPlanComptableId ?? null,
    'libelle' => (
        ($modePaiement ?? '') === 'Virement' ? 'Virement facture n°' :
        ((($modePaiement ?? '') === 'Chèque' || ($modePaiement ?? '') === 'Cheque') ? 'Chèque facture n°' :
        'Paiement facture n°')
    ) . ($Facture->numero_facture ?? ''),
    'debit'         => null,
    'credit'        => $Facture->montant_ttc ??null,
] 
];
$this->journalEntriesService->createEntriesForFactFournisseurBanque($dataForJournalEntriesBanque);
    }
 }
    $facture = $this->comptabiliteService->updateFactureDetails(
        $id, 
        [
            'statut' => $statut,
            'Mode_Paiement' => $modePaiement,
            'Remarque' => $remarque,
            'VenteAccount' => $VenteAccount,
            'TVAAccount' => $TVAAccount,
            'BanqueName' => $BanqueName,
             'CaisseAccount' => $CaisseAccount,
            'UploadedFile' => $request->file('UploadedFile'),
            'date_echeance' => $date_echeance,
           'NumCheque'=> $NumCheque,
        ] 
    );
    
    if (!$facture) {
        \Log::error('Failed to update facture ID: ' . $id);
        return response()->json(['error' => 'Failed to update invoice'], 500);
    }
    
    \Log::info('Facture updated successfully:', ['id' => $facture->id, 'statut' => $facture->statut]);
    
    return response()->json([
        'message' => 'Invoice updated successfully',
        'facture' => $facture,
    ]);
}
public function SaveRecusData(Request $request, $id)
{
  
    $request->validate([
        'RecuRas' => 'sometimes|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        'RecuRTva' => 'sometimes|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
    ]);
    
    $facture = $this->comptabiliteService->SaveRecus(
        $id, 
        [
            'RecuRas' => $request->file('RecuRas'),
            'RecuRTva' => $request->file('RecuRTva')
        ]
    );
    
    if (!$facture) {
        \Log::error('Failed to update facture ID: ' . $id);
        return response()->json(['error' => 'Failed to update invoice'], 500);
    }
     
    return response()->json([
        'message' => 'Recus saved successfully',
        'facture' => $facture,
    ]);
}


//Fournisseur Factures

 public function storefactureFournisseur(Request $request)
{
    $validated = $request->validate([
        'Fournisseur_id' => 'nullable',
        'Ref_Facture' => 'nullable',
        'Date_Facturation' => 'nullable|date',
        'Montants' => 'nullable|numeric',
        'montant_Tva'=> 'nullable|numeric',
        'Status_paiement' => 'nullable|string',
        'Date_paiement' => 'nullable|date',
        'TVAAccount' => 'nullable',
        'AchatAccount'=> 'nullable',
        'facture_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'justif_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'Mode_Paiement' => 'nullable',
        'Montant_HT' => 'nullable',
        'BanqueName' => 'nullable',
        'CaisseAccount' => 'nullable',
          'TVA_taux'=> 'nullable',
        'NumCheque'=> 'nullable',
        
    ]);
 
   if($validated['Status_paiement']==='Payée'){
    $fournisseur = Fournisseur::with('tierable.planComptable')
        ->find($validated['Fournisseur_id'] ?? null);
       $taxe = Taxe::with('tierable')
    ->where('taux', $validated['TVA_taux'] ?? null)
    ->first();

$taxeTierId = $taxe && $taxe->tierable
    ? $taxe->tierable->id
    : null;
    $fournisseurTierName = $fournisseur
    ? $fournisseur->Nomcomplet
    : null;
    $fournisseurTierId = $fournisseur && $fournisseur->tierable
        ? $fournisseur->tierable->id
        : null; 
    
    $fournisseurPlanComptableId = $fournisseur && $fournisseur->tierable->planComptable
        ? $fournisseur->tierable->planComptable->id
        : null;



   $dataForJournalEntries = [
     //Achat
    [
    'num_facture'   => $validated['Ref_Facture'] ?? null,
    'tier_id'       => $fournisseurTierId,
        'client_tier_id'=> $fournisseurTierId,

    'reference'  => $fournisseurTierName,
    'Account_Num'   => $validated['AchatAccount'] ?? null,
    'libelle'       => 'Achats: facture n°' . ($validated['Ref_Facture'] ?? ''),
    'debit'         => $validated['Montant_HT'] ?? null,
    'credit'        => null,
],
    //TVA
    [
        'num_facture'   => $validated['Ref_Facture'] ?? null,
        'tier_id'       => $taxeTierId,
        'client_tier_id'=> $fournisseurTierId,
        'reference'  => $fournisseurTierName,
        'Account_Num'   =>$validated['TVAAccount'] ?? null,
        'libelle'       => 'Etat - TVA recuperable '.$validated['TVA_taux'].'%',
        'debit'         => $validated['montant_Tva'] ??null,
        'credit'        =>  null,
    ],
    //Fournisseur
    [
        'num_facture'   => $validated['Ref_Facture'] ?? null,
        'tier_id'       => $fournisseurTierId,
        'client_tier_id'=> $fournisseurTierId,

        'reference'  => $fournisseurTierName,
        'Account_Num'   => $fournisseurPlanComptableId,
        'libelle'       => 'Fornisseur ' . ($fournisseurTierName ?? ''),
        'date_echeance' => $validated['Date_paiement'] ?? null,
        'debit'         => null,
        'credit'        => $validated['Montants'] ?? null,
    ]
];

$this->journalEntriesService->createEntriesForFactFournisseur($dataForJournalEntries);

    if($validated['Mode_Paiement']==='Espèce'){
 $dataForJournalEntriesCaisse = [
     //Fournisseur
    [
        'num_facture'   => $validated['Ref_Facture'] ?? null,
        'tier_id'       => $fournisseurTierId,
        'client_tier_id'=> $fournisseurTierId,
        'reference'  => $fournisseurTierName,
        'Account_Num'   =>$fournisseurPlanComptableId,
        'libelle'       => 'Fournisseur: '.$validated['Ref_Facture'] ,
        'debit'         => $validated['Montants'] ??null,
        'credit'        =>  null,
    ]  ,
    //Caisse
   [
    'num_facture'   => $validated['Ref_Facture'] ?? null,
    'tier_id'       => $fournisseurTierId,
    'client_tier_id'=> $fournisseurTierId,
    'reference'  => $fournisseurTierName,
    'Account_Num'   => $validated['CaisseAccount'] ?? null,
    'libelle'       => 'Paiement facture n°' . ($validated['Ref_Facture'] ?? ''),
    'debit'         => null,
    'credit'        => $validated['Montants'] ??null,
]
    
];
$this->journalEntriesService->createEntriesForFactFournisseurCaisse($dataForJournalEntriesCaisse);
    }
    // Banque/Cheque
  elseif($validated['Mode_Paiement']==='Chèque' || $validated['Mode_Paiement']==='Virement'){
   $bank = BankAccount::with('tierable')->find($validated['BanqueName'] ?? null);

$BankAccountPlanComptableId = $bank ? $bank->plan_comptable_id : null;

$bankTierId = $bank && $bank->tierable
    ? $bank->tierable->id
    : null;

$bankTierName = $bank && $bank->tierable
    ? $bank->tierable->name
    : null;


 $dataForJournalEntriesBanque = [
     //Fournisseur
    [
        'num_facture'   => $validated['Ref_Facture'] ?? null,
        'tier_id'       => $fournisseurTierId,
        'client_tier_id'=> $fournisseurTierId,

        'reference'  => $fournisseurTierName,
        'Account_Num'   =>$fournisseurPlanComptableId,
        'libelle'       => 'Fournisseur: '.$validated['Ref_Facture'] ,
        'debit'         => $validated['Montants'] ??null,
        'credit'        =>  null,
    ]  ,
    //Banque
   [
    'num_facture'   => $validated['Ref_Facture'] ?? null,
    'tier_id'       => $bankTierId,
    'client_tier_id'=> $fournisseurTierId,
    'reference'  => $fournisseurTierName,
    'Account_Num'   => $BankAccountPlanComptableId ?? null,
    'libelle' => (
        ($validated['Mode_Paiement'] ?? '') === 'Virement' ? 'Virement facture n°' :
        ((($validated['Mode_Paiement'] ?? '') === 'Chèque' || ($validated['Mode_Paiement'] ?? '') === 'Cheque') ? 'Chèque facture n°' :
        'Paiement facture n°')
    ) . ($validated['Ref_Facture'] ?? ''),
    'debit'         => null,
    'credit'        => $validated['Montants'] ??null,
] 
];
$this->journalEntriesService->createEntriesForFactFournisseurBanque($dataForJournalEntriesBanque);

    }
}
    $facture = $this->comptabiliteService->createFournisseurFacture(
        $validated,
        $request->file('facture_file'),
        $request->file('justif_file')
    ); 
    return response()->json(['facture' => $facture], 201);
}
    
public function getFactureFournisseur()
    {
        $factureData = $this->comptabiliteService->getFacturesFournisseurs();

        return response()->json([
            'data' => $factureData
        ]);
    }    
    public function getFactureFournisseurById(int $id): JsonResponse
    {
        try {
            $facture = $this->comptabiliteService->getFacturesFournisseursById($id);

            if (!$facture) {
                return response()->json([
                    'success' => false,
                    'message' => 'Facture non trouvée'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $facture
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la facture',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    // In ComptabiliteController class, add this method:
public function updatefactureFournisseur(Request $request, int $id)
{
    
    // Use more flexible validation - remove 'required' for all fields
    $validated = $request->validate([
        'Fournisseur_id' => 'nullable',
        'Ref_Facture' => 'nullable|string|max:255',
        'Date_Facturation' => 'nullable|date',
        'Montants' => 'nullable|numeric|min:0',
        'montant_Tva' => 'nullable|numeric|min:0',
        'Status_paiement' => 'nullable|string|max:255',
        'Date_paiement' => 'nullable|date',
        'TVAAccount' => 'nullable',
        'AchatAccount'=> 'nullable',
        'facture_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'justif_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
           'Mode_Paiement' => 'nullable',
        'Montant_HT' => 'nullable',
        'BanqueName' => 'nullable',
        'CaisseAccount' => 'nullable',
          'TVA_taux'=> 'nullable',
        'NumCheque'=> 'nullable',
    ]);
  
$facture = FactureFournisseur::findOrFail($id);

$oldStatus = $facture->Status_paiement;
$newStatus = $validated['Status_paiement'] ?? null;

if ($oldStatus !== 'Payée' && $newStatus === 'Payée') {
    $MontantHt = ($validated['Montants'] ?? 0) - ($validated['montant_Tva'] ?? 0);
$validated['Montant_HT'] = $MontantHt;
//Journal Achat
    $fournisseur = Fournisseur::with('tierable.planComptable')
        ->find($validated['Fournisseur_id'] ?? null);

  $taxe = Taxe::with('tierable')
    ->where('taux', $validated['TVA_taux'] ?? null)
    ->first();

$taxeTierId = $taxe && $taxe->tierable
    ? $taxe->tierable->id
    : null;
    $fournisseurTierName = $fournisseur
    ? $fournisseur->Nomcomplet
    : null;
    $fournisseurTierId = $fournisseur && $fournisseur->tierable
        ? $fournisseur->tierable->id
        : null; 
    
    $fournisseurPlanComptableId = $fournisseur && $fournisseur->tierable->planComptable
        ? $fournisseur->tierable->planComptable->id
        : null;


  $dataForJournalEntries = [
    //Achat
    [
    'num_facture'   => $validated['Ref_Facture'] ?? null,
    'tier_id'       => $fournisseurTierId,
        'client_tier_id'=> $fournisseurTierId,

    'reference'  => $fournisseurTierName,
    'Account_Num'   => $validated['AchatAccount'] ?? null,
    'libelle'       => 'Achats: facture n°' . ($validated['Ref_Facture'] ?? ''),
    'debit'         => $validated['Montant_HT'] ?? null,
    'credit'        => null,
],
    //TVA
    [
        'num_facture'   => $validated['Ref_Facture'] ?? null,
        'tier_id'       => $taxeTierId,
        'client_tier_id'=> $fournisseurTierId,

        'reference'  => $fournisseurTierName,
        'Account_Num'   =>$validated['TVAAccount'] ?? null,
        'libelle'       => 'Etat - TVA recuperable '.$validated['TVA_taux'].'%',
        'debit'         => $validated['montant_Tva'] ??null,
        'credit'        =>  null,
    ],
    //Fournisseur
    [
        'num_facture'   => $validated['Ref_Facture'] ?? null,
        'tier_id'       => $fournisseurTierId,
        'client_tier_id'=> $fournisseurTierId,

        'reference'  => $fournisseurTierName,
        'Account_Num'   => $fournisseurPlanComptableId,
        'libelle'       => 'Fornisseur ' . ($fournisseurTierName ?? ''),
        'date_echeance' => $validated['Date_paiement'] ?? null,
        'debit'         => null,
        'credit'        => $validated['Montants'] ?? null,
    ]
];

    $this->journalEntriesService
        ->createEntriesForFactFournisseur($dataForJournalEntries);
          if($validated['Mode_Paiement']==='Espèce'){
 $dataForJournalEntriesCaisse = [
     //Fournisseur
    [
        'num_facture'   => $validated['Ref_Facture'] ?? null,
        'tier_id'       => $fournisseurTierId,
        'client_tier_id'=> $fournisseurTierId,

        'reference'  => $fournisseurTierName,
        'Account_Num'   =>$fournisseurPlanComptableId,
        'libelle'       => 'Fournisseur: '.$validated['Ref_Facture'] ,
        'debit'         => $validated['Montants'] ??null,
        'credit'        =>  null,
    ]  ,
    //Caisse
   [
    'num_facture'   => $validated['Ref_Facture'] ?? null,
    'tier_id'       => $fournisseurTierId,
        'client_tier_id'=> $fournisseurTierId,

    'reference'  => $fournisseurTierName,
    'Account_Num'   => $validated['CaisseAccount'] ?? null,
    'libelle'       => 'Paiement facture n°' . ($validated['Ref_Facture'] ?? ''),
    'debit'         => null,
    'credit'        => $validated['Montants'] ??null,
]
    
];
$this->journalEntriesService->createEntriesForFactFournisseurCaisse($dataForJournalEntriesCaisse);

    }

    // Banque/Cheque
  elseif($validated['Mode_Paiement']==='Chèque' || $validated['Mode_Paiement']==='Virement'){
   $bank = BankAccount::with('tierable')->find($validated['BanqueName'] ?? null);

$BankAccountPlanComptableId = $bank ? $bank->plan_comptable_id : null;

$bankTierId = $bank && $bank->tierable
    ? $bank->tierable->id
    : null;

$bankTierName = $bank && $bank->tierable
    ? $bank->tierable->name
    : null;


 $dataForJournalEntriesBanque = [
     //Fournisseur
    [
        'num_facture'   => $validated['Ref_Facture'] ?? null,
        'tier_id'       => $fournisseurTierId,
        'client_tier_id'=> $fournisseurTierId,

        'reference'  => $fournisseurTierName,
        'Account_Num'   =>$fournisseurPlanComptableId,
        'libelle'       => 'Fournisseur: '.$validated['Ref_Facture'] ,
        'debit'         => $validated['Montants'] ??null,
        'credit'        =>  null,
    ]  ,
    //Banque
   [
    'num_facture'   => $validated['Ref_Facture'] ?? null,
    'tier_id'       => $bankTierId,
    'client_tier_id'=> $fournisseurTierId,
    'reference'  => $fournisseurTierName,
    'Account_Num'   => $BankAccountPlanComptableId ?? null,
    'libelle' => (
        ($validated['Mode_Paiement'] ?? '') === 'Virement' ? 'Virement facture n°' :
        ((($validated['Mode_Paiement'] ?? '') === 'Chèque' || ($validated['Mode_Paiement'] ?? '') === 'Cheque') ? 'Chèque facture n°' :
        'Paiement facture n°')
    ) . ($validated['Ref_Facture'] ?? ''),
    'debit'         => null,
    'credit'        => $validated['Montants'] ??null,
] 
];
$this->journalEntriesService->createEntriesForFactFournisseurBanque($dataForJournalEntriesBanque);

    }
}
    // Check if we have any data to update
    if (empty($validated)) {
        \Log::warning('No validated data received for update');
        return response()->json([
            'success' => false,
            'message' => 'No data provided for update'
        ], 400);
    }
    
    $facture = $this->comptabiliteService->updateFournisseurFacture(
        $id,
        $validated,
        $request->file('facture_file'),
        $request->file('justif_file')
    );
    
    if (!$facture) {
        \Log::error('Failed to update facture ID: ' . $id);
        return response()->json([
            'success' => false,
            'message' => 'Failed to update facture'
        ], 500);
    }
    
    \Log::info('=== UPDATE FOURNISSEUR FACTURE REQUEST END ===');
    
    return response()->json([
        'success' => true,
        'message' => 'Facture updated successfully',
        'data' => $facture
    ], 200);
}

//Plan Comptable
public function createAccountPlanComptable(Request $request): JsonResponse
{
    $validated = $request->validate([
        'accounts' => 'required|array',
        'accounts.*.numero' => 'required|string|distinct|unique:plan_comptables,numero',
        'accounts.*.intitule' => 'required|string',
       
    ]);

    try {
        $accounts = [];

        foreach ($validated['accounts'] as $account) {
            $accounts[] = PlanComptable::create($account);
        }

        return response()->json([
            'success' => true,
            'message' => 'Comptes créés avec succès',
            'data' => $accounts
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la création',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function getAllAccountPlanComptable(): JsonResponse
{
    try {
        $plansComptables = $this->comptabiliteService->getAllAccountPlanComptable();

        return response()->json([
            'success' => true,
            'data' => $plansComptables
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la récupération des plans comptables',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function getAllAccountPlanComptableForSelect(): JsonResponse
{
    try {
        $plansComptables = $this->comptabiliteService->getAllAccountPlanComptableForSelect();

        return response()->json([
            'success' => true,
            'data' => $plansComptables
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la récupération des plans comptables',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function deleteAccountPlanComptable(int $id): JsonResponse
{
    try {
        $this->comptabiliteService->deleteAccountPlanComptable($id);

        return response()->json([
            'success' => true,
            'message' => 'Plan comptable supprimé avec succès'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la suppression du plan comptable',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function updateAccountPlanComptable(Request $request, int $id): JsonResponse
{
    try {
        $plan = $this->comptabiliteService->updateAccountPlanComptable($id, [
            'numero' => $request->numero,
            'intitule' => $request->intitule,
            
        ]);

        return response()->json([
            'success' => true,
            'data' => $plan,
            'message' => 'Compte mis à jour avec succès'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la mise à jour',
            'error' => $e->getMessage()
        ], 500);
    }
}


//Journals
public function getAllJournals(): JsonResponse
{
    try {
        $Journals = $this->comptabiliteService->GetAllJournals();

        return response()->json([
            'success' => true,
            'data' => $Journals
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la récupération des journaux',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function GetAllJournalsWithoutRelatedData(): JsonResponse
{
    try {
        $Journals = $this->comptabiliteService->GetAllJournalsWithoutRelatedData();

        return response()->json([
            'success' => true,
            'data' => $Journals
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la récupération des journaux',
            'error' => $e->getMessage()
        ], 500);
    }
}

//Journals Entries

   public function addNewEntriesForFactFournisseur(Request $request)
    {
        $request->validate([
      
        'num_facture'=> 'nullable',
        'tier_id'=> 'nullable',
          
        'date_echeance'=> 'nullable',
        'debit'=> 'nullable',
        'credit'=> 'nullable'
        ]);

        $result = $this->journalEntriesService->createEtriesForFactFournisseur($request->all());

        return response()->json($result, $result['success'] ? 201 : 500);
    }
      public function addNewEntriesForFactFournisseurFromForm(Request $request)
    {
        $request->validate([
        'jour'=> 'nullable',
        'date'=> 'nullable',
        'num_facture'=> 'nullable',
        'tier_id'=> 'nullable',
        'reference'=> 'nullable',
        'journal_id'=> 'nullable',
        'libelle'=> 'nullable',
        'date_echeance'=> 'nullable',
        'Account_Num'=> 'nullable',
        'debit'=> 'nullable',
        'credit'=> 'nullable'
        ]);

        $result = $this->journalEntriesService->createEntriesForFactForform($request->all());

        return response()->json($result, $result['success'] ? 201 : 500);
    }
    public function deleteEntryById(int $id): JsonResponse
{
    try {
        $this->journalEntriesService->DeleteEntriesForFact($id);

        return response()->json([
            'success' => true,
            'message' => 'Entry supprimé avec succès'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la suppression du Entry',
            'error' => $e->getMessage()
        ], 500);
    }
}




public function filterEntries(Request $request)
{
    $journalId = $request->journal_id;
    $dateFrom = $request->date_from;
    $dateTo   = $request->date_to;

    // Get all entries with related Journal and Account info
    $entries = JournalEntries::with(['Account', 'Journal'])
        ->where('journal_id', $journalId)
        ->whereBetween('date', [$dateFrom, $dateTo])
        ->orderBy('date', 'asc')
        ->get()
        ->map(function ($item) {
            return [
                'date'     => $item->date,
                'piece'    => $item->num_facture,
                'libelle'  => $item->libelle,
                'compte'   => optional($item->Account)->numero,
                'intitule' => optional($item->Account)->intitule,
                'debit'    => $item->debit,
                'credit'   => $item->credit,
            ];
        });

    return response()->json([
        'data' => $entries
    ]);
}
public function filterEntriesForGrandLivreTier(Request $request)
{
   $clientIds = $request->tiersIds ?? [];
    $dateFrom = $request->date_from;
    $dateTo   = $request->date_to;

    // 1️⃣ All journal entries for client accounts
    $entries = JournalEntries::with(['Account', 'Tier'])
        ->whereIn('client_tier_id', $clientIds)
        ->whereBetween('date', [$dateFrom, $dateTo])
        ->orderBy('date')
        ->get();

    // 2️⃣ Opening balances per client tier
    $openingBalances = [];
    foreach ($clientIds as $tierId) {
        $openingBalances[$tierId] = JournalEntries::where('client_tier_id', $tierId)
            ->where('date', '<', $dateFrom)
            ->sum(DB::raw('debit - credit'));
    }

    // 3️⃣ Running balance
    $balanceByTier = $openingBalances;

    $formatted = $entries->map(function ($entry) use (&$balanceByTier) {
        $tierId = $entry->client_tier_id;
        $balanceByTier[$tierId] += ($entry->debit - $entry->credit);

        return [
            'date'      => $entry->date,
            'piece'     => $entry->num_facture,
            'libelle'   => $entry->libelle,
            'compte'    => optional($entry->Account)->numero,
            'intitule'  => optional($entry->Account)->intitule,
            'debit'     => $entry->debit,
            'credit'    => $entry->credit,
            'solde'     => $balanceByTier[$tierId],
            'owner'     => optional($entry->Tier)->name,
        ];
    });

    return response()->json([
        'solde_initial' => $openingBalances,
        'data' => $formatted
    ]);
}

 
 public function GetGrandlivreDAta(Request $request)
{
    $data = $this->comptabiliteService->getGrandLivre(
        $request->date_from,
        $request->date_to,
    );

    return response()->json([
        'status' => 'success',
        'periode' => [
            'du' => $request->date_from,
            'au' => $request->date_to,
        ],
        'data' => $data
    ]);
}
public function GetGrandLivreTiersData(Request $request)
{
    $tierIds = $request->input('tier_ids', []); // expects an array of IDs
    $tierType = $request->input('tier_type');   // optional

    $data = $this->comptabiliteService->getGrandLivreByTiers(
        $request->date_from,
        $request->date_to,
        $tierIds,
        $tierType
    );

    return response()->json([
        'status' => 'success',
        'periode' => [
            'du' => $request->date_from,
            'au' => $request->date_to,
        ],
        'data' => $data
    ]);
}
public function GetAccountBalanceDAta(Request $request)
{
    $data = $this->comptabiliteService->getAccountsBalance(
        $request->date_from,
        $request->date_to,
    );

    return response()->json([
        'status' => 'success',
        'periode' => [
            'du' => $request->date_from,
            'au' => $request->date_to,
        ],
        'data' => $data
    ]);
}

//get files methods
public function getAllDevisFiles(Request $request)
{
    $data = $this->comptabiliteService->getAllDevisFiles();

    return response()->json([
        'status' => 'success',
        'data' => $data
    ]);

}
public function getAllFacturesClientFiles(Request $request)
{
    $data = $this->comptabiliteService->getAllFacturesClientFiles();

    return response()->json([
        'status' => 'success',
        'data' => $data
    ]);
}
public function getAllFacturesFournisseursFiles(Request $request)
{
    $data = $this->comptabiliteService->getAllFacturesFournisseursFiles();

    return response()->json([
        'status' => 'success',
        'data' => $data
    ]);

}
  public function getStatistics(): JsonResponse
    {
        try {
             
            $statistics = $this->comptabiliteService->getInvoiceStatistics();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'factures_payees' => $statistics['Payée'],
                    'factures_impayees' => $statistics['Impayée'],
                    'factures_en_attente' => $statistics['en attente'],
                    'total_factures' => $statistics['total']
                ],
                'message' => 'Statistiques récupérées avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques',
                'error' => $e->getMessage()
            ], 500);
        }
    }  public function getFactureFournisseurStatistics(): JsonResponse
    {
        try {
             
            $statistics = $this->comptabiliteService->getFournisseurInvoiceStatistics();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'factures_payees' => $statistics['Payée'],
                    'factures_impayees' => $statistics['Impayée'],
                    'factures_en_attente' => $statistics['en attente'],
                    'total_factures' => $statistics['total']
                ],
                'message' => 'Statistiques récupérées avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques',
                'error' => $e->getMessage()
            ], 500);
        }
    }

       public function getAllFacturesByMonth(): JsonResponse
    {
        $factures = $this->comptabiliteService->getAllFacturesByMonth();

        return response()->json([
            'success' => true,
            'data' => $factures,
        ]);
    }
    public function getAllFacturesFournisseursByMonth(): JsonResponse
    {
        $factures = $this->comptabiliteService->getAllFacturesFournisseursByMonth();

        return response()->json([
            'success' => true,
            'data' => $factures,
        ]);
}

public function downloadClientInvoice(int $id)
{
    try {
        $facture = Facture::findOrFail($id);
        
        if (!$facture->FactureFile || !file_exists(public_path($facture->FactureFile))) {
            return response()->json([
                'success' => false,
                'message' => 'Fichier non trouvé'
            ], 404);
        }
        
        return response()->download(public_path($facture->FactureFile));
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors du téléchargement',
            'error' => $e->getMessage()
        ], 500);
    }
}

/**
 * Download supplier invoice PDF
 */
public function downloadSupplierInvoice(int $id)
{
    try {
        $facture = FactureFournisseur::findOrFail($id);
        
        if (!$facture->AttachementFacture || !file_exists(public_path($facture->AttachementFacture))) {
            return response()->json([
                'success' => false,
                'message' => 'Fichier non trouvé'
            ], 404);
        }
        
        return response()->download(public_path($facture->AttachementFacture));
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors du téléchargement',
            'error' => $e->getMessage()
        ], 500);
    }
}

 public function getFactureClientsPayee(): JsonResponse
    {
        try {
             
            $data = $this->comptabiliteService->getAllventesFacturePayee();
            
            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'data récupérées avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
 public function getFactureFournisseursPayee(): JsonResponse
    {
        try {
             
            $data = $this->comptabiliteService->getAllFacturesFournisseursPayee();
            
            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'data récupérées avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

  public function createFactureForPrjectPublic(StoreFactureRequest $request): JsonResponse
{
    \Log::info('Request data:', $request->all());

    try {
        // Get validated data (WITHOUT files)
        $data = $request->validated();
 

        $facture = $this->comptabiliteService->createFacturepublicProject($data);

        return response()->json([
            'success' => true,
            'message' => 'Facture créée avec succès',
            'data' => [
                'facture' => $facture,
                'numero_facture' => $facture->numero_facture
            ]
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la création de la facture',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function savePublicProjectFacturePdf(Request $request, string $factureId): JsonResponse
{
    $request->validate([
        'FactureFile' => 'required|file|mimes:pdf|max:10240',
    ]);

    try {
        $file = $request->file('FactureFile');
        
        $facture = $this->comptabiliteService->saveFacturePdfForPublicProject($file, $factureId);

        return response()->json([
            'success' => true,
            'message' => 'PDF enregistré avec succès pour la facture publique',
            'data' => $facture
        ]);

    } catch (\Exception $e) {
        \Log::error('Error saving public project facture PDF:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'enregistrement du PDF',
            'error' => $e->getMessage()
        ], 500);
    }
}

}