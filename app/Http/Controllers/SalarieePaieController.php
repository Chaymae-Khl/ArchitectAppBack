<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\SalarieePaieInterface;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use App\Interfaces\JournalEntriesInterface;
use App\Models\PlanComptable;
use App\Models\Employee;


class SalarieePaieController extends Controller
{
        protected $service;
        protected $journalEntriesService;
    
        public function __construct(SalarieePaieInterface $service,JournalEntriesInterface $journalEntriesService)
        {
            $this->service = $service;
            $this->journalEntriesService = $journalEntriesService;
        }
    
        public function createMasseSalarialeFunction(Request $request)
        {
            $validated = $request->validate([
                'Rubrique' =>'nullable|string|max:255',
                'Salaire' => 'nullable|string|max:255',
                'Avantage' => 'nullable|string|max:255',
                'ChargeSociale' => 'nullable|string|max:255',
                'Total' => 'nullable|string|max:255',

            ]);
    $validated['month'] = Carbon::now()->month;
    $validated['year'] = Carbon::now()->year;
            try {
                $masse = $this->service->createMasseSalariale($validated);
                return response()->json([
                    'message' => 'MasseSalariale created successfully',
                    'masse' => $masse
                ], 201);
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Failed to create MasseSalariale',
                    'error' => $e->getMessage()
                ], 500);
            }
        }
          public function GetAllMasseSalariale()
    {
        $MassesalarialeList = $this->service->getAll();
        return response()->json($MassesalarialeList);
    }
       public function GetMasseSalarialeForSelect()
    {
        $MassesalarialeList = $this->service->getMasseSalarialeForSelect();
        return response()->json($MassesalarialeList);
    }
   public function destroyMasse($id)
    {
        try {
            $this->service->deleteMasseSalarialeById($id);

            return response()->json([
                'message' => 'Masse deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete Masse',
                'error' => $e->getMessage()
            ], 500);
        }
    }
       public function GetMasseByMonth(Request $request)
    {
        $Massesalariale = $this->service->GetMasseByMonth($request);
        return response()->json($Massesalariale);
    }
    public function updateMasseSalariale(Request $request, $id)
{
    $validated = $request->validate([
        'Rubrique' =>'nullable',
        'Salaire' => 'nullable',
        'Avantage' => 'nullable',
        'ChargeSociale' => 'nullable',
        'Total' => 'nullable',
    ]);

    try {
        $updatedMasse = $this->service->updateMasseSalarialeById($id, $validated);

        return response()->json([
            'message' => 'MasseSalariale updated successfully',
            'masse' => $updatedMasse
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to update MasseSalariale',
            'error' => $e->getMessage()
        ], 500);
    }
}


//  Générer la paie pour un employé
    public function generatePaiementForEmployee(Request $request)
    {
 
        $request->validate([
            'employe_id'=> 'required|exists:employees,id',
             
            'salaire_base'=> 'nullable',
            'avantages'=> 'nullable',
            'primes'=> 'nullable',
            'heures_sup'=> 'nullable',
            'montant_heures_sup'=> 'nullable',
            'total_montant_heures_sup'=> 'nullable',
            'absences'=> 'nullable',
            'montant_par_absence'=> 'nullable',
            'total_montant_absences'=> 'nullable',
            'salaire_brut'=> 'nullable',
            'AMO'=> 'nullable',
            'CNSS'=> 'nullable',
            'charges_sociales'=> 'nullable',
            'taux_ir'=> 'nullable',
            'ir'=> 'nullable',
            'salaire_net'=> 'nullable',    
            'TypePrime'=> 'nullable',    
            'taux_prime'=> 'nullable',  
            'fiche_paie' => 'nullable|file|mimes:pdf|max:2048',        ]);

       try {

$data = $request->except('fiche_paie');

        // 🔥 HANDLE FILE
        if ($request->hasFile('fiche_paie')) {
            $file = $request->file('fiche_paie');

            $data['fiche_paie'] = $this->storeFichePaie(
                $file,
                $request->employe_id
            );
        }

        $paie = $this->service->createSalariePaie($data);

        // get employee name
     $employee = Employee::with('user')->findOrFail($request->employe_id);

$employeeName = $employee->user?->name ?? 'Employé inconnu';
// calculate the charge patronale CNSS (DO NOT CHANGE)
$salaire_brut= $paie->salaire_brut;
$plafond = min($salaire_brut, 6000);
$cnss = $plafond * 0.0898;
$amo = $salaire_brut * 0.0411;
$alloc = $salaire_brut * 0.064;
$tfp = $salaire_brut * 0.016;
$cnss_patronal = $cnss + $amo + $alloc + $tfp;


// ===============================
// ACCOUNTS IDS
// ===============================
$accounts = [
    '61710000' => 'Compte de charge de salaire',
    '44320000' => 'Compte salaire net à payer',
    '44410000' => 'Compte CNSS à payer',
    '44520000' => 'Compte IR',
    '61740000' => 'Compte charges patronales',
    '51410000' => 'Compte bancaire',
];

$accountIds = [];

foreach ($accounts as $numero => $description) {
    $account = PlanComptable::where('numero', $numero)->first();

    if (!$account) {
        throw new \RuntimeException(
            "Compte comptable introuvable : {$numero} ({$description})"
        );
    }

    $accountIds[$numero] = $account->id;
}

$Idcompt1 = $accountIds['61710000'];
$Idcompt2 = $accountIds['44320000'];
$Idcompt3 = $accountIds['44410000'];
$Idcompt4 = $accountIds['44520000'];
$Idcompt5 = $accountIds['61740000'];
$Idcompt6 = $accountIds['51410000'];


 
// ===============================
// JOURNAL ENTRIES (PAIE)
// ===============================
$journalEntriesData = [

    // =========================
    // SALAIRE BRUT (CHARGE)
    // =========================
    [
        'Account_Num' => $Idcompt1,
        'num_facture' => $paie->num_paie,
        'debit' => $paie->salaire_brut,
        'credit' => 0,
        'libelle' => "Salaire brut employé: {$employeeName}",
        'reference' =>$employeeName  

    ],

    // =========================
    // NET À PAYER
    // =========================
    [
        'Account_Num' => $Idcompt2,
        'num_facture' => $paie->num_paie,
        'debit' => 0,
        'credit' => $paie->salaire_net,
        'libelle' => "Salaire net employé ID: {$employeeName}",
        'reference' =>$employeeName 
    ],

    // =========================
    // IR (IMPÔT SUR REVENU)
    // =========================
    [
        'Account_Num' => $Idcompt4,
        'num_facture' => $paie->num_paie,
        'debit' => 0,
        'credit' => $paie->ir,
        'libelle' => "IR employé ID: {$employeeName}",
        'reference' =>$employeeName 
    ],

    // =========================
    // CNSS (SALARIÉ + PATRONAL)
    // =========================
    [
        'Account_Num' => $Idcompt3,
        'num_facture' => $paie->num_paie,
        'debit' => 0,
        'credit' => $paie->charges_sociales,
        'libelle' => "CNSS global employé ID: {$employeeName}",
        'reference' =>$employeeName 
    ],

   
];


// ===============================
// CREATE JOURNAL ENTRIES
// ===============================
$this->journalEntriesService->createEntriesForSalarieePayement($journalEntriesData);

//banque entry
$journalEntriesBanqueData = [
    [
        'Account_Num' => $Idcompt2,
        'num_facture' => $paie->num_paie,
        'debit' => $paie->salaire_net,
        'credit' => 0,
        'libelle' => "Paiement salaire net employé ID: {$employeeName}",
        'reference' =>$employeeName 
    ],
    [
        'Account_Num' => $Idcompt6, // Banque account
        'num_facture' => $paie->num_paie,
        'debit' => 0,
        'credit' => $paie->salaire_net,
        'libelle' => "Paiement salaire net employé ID: {$employeeName}",
        'reference' =>$employeeName 
    ],
];

$this->journalEntriesService->createEntriesForFactFournisseurBanque($journalEntriesBanqueData);


        return response()->json([
            'message' => 'Salarie Paie generated successfully',
            'paie' => $paie
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to generate Salarie Paie',
            'error' => $e->getMessage()
        ], 500);
    }
}
private function storeFichePaie(UploadedFile $file, $employeeId): string
{
    $destination = public_path("documents/employees/{$employeeId}/paies");

    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    $filename = uniqid() . '_fiche_paie.pdf';
    $file->move($destination, $filename);

    return "documents/employees/{$employeeId}/paies/{$filename}";
}
public function GetAllSalariePaiements(Request $request)
{
    $request->validate([
        'month' => 'required|integer|min:1|max:12',
        'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
    ]);

    $month = $request->input('month');
    $year = $request->input('year');

    try {
        $paiements = $this->service->getAllSalariePaiements($year, $month);
        return response()->json($paiements, 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to retrieve Salarie Paiements',
            'error' => $e->getMessage()
        ], 500);
    }
    }


//IR salire methods
    public function createIrSalaire(Request $request)
    {
        $validated = $request->validate([
            'Tranche_Revenu_mensuel_Net' => 'nullable|string|max:255',
            'debut_tranche' => 'nullable',
            'fin_tranche' => 'nullable ',
            'Taux' => 'nullable',
            'Somme_deduire' => 'nullable',
        ]);

        try {
            $irSalaire = $this->service->createIrSalaire($validated);
            return response()->json([
                'message' => 'IR Salaire created successfully',
                'irSalaire' => $irSalaire
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create IR Salaire',
                'error' => $e->getMessage()
            ], 500);
        }

}
public function getAllIrSalaires()
{
    try {
        $irSalaires = $this->service->getAllIrSalaires();
        return response()->json($irSalaires, 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to retrieve IR Salaires',
            'error' => $e->getMessage()
        ], 500);
    }
}






// Slaire primes
public function getAllSalairePrimes(Request $request)
{
    try {
        $SalairesPrimes = $this->service->getAllSalairePrimes();
        return response()->json($SalairesPrimes, 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to retrieve Salaire Primes',
            'error' => $e->getMessage()
        ], 500);
    }  
}
public function getPrimejustNature(Request $request)
{
    try {
        $PrimejustNature = $this->service->getPrimejustNature();
        return response()->json($PrimejustNature, 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to retrieve Salaire Primes',
            'error' => $e->getMessage()
        ], 500);
    }  
}
public function createNewPrime(Request $request)
{
    $validated = $request->validate([
        'Type_prime' => 'required|string|max:255',
        'Nature' => 'required|string|max:255',
        'Formule_calcul' => 'required|string|max:255',
        'quand' => 'required|string|max:255',
        'obligation' => 'required|string|max:255',
    ]);

    try {
        $newPrime = $this->service->createNewPrime($validated);
        return response()->json([
            'message' => 'Prime created successfully',
            'prime' => $newPrime
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to create Prime',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function deletePrime(Request $request, $Id)
{
    try {
        $this->service->deletePrime($Id);
        return response()->json([
            'message' => 'Prime deleted successfully'
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to delete Prime',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function updatePrime(Request $request, $id)
{
    $validated = $request->validate([
        'Type_prime' => 'nullable|string|max:255',
        'Nature' => 'nullable|string|max:255',
        'Formule_calcul' => 'nullable|string|max:255',
        'quand' => 'nullable|string|max:255',
        'obligation' => 'nullable|string|max:255',
    ]);

    try {
        $updatedPrime = $this->service->updatePrime($id, $validated);
        return response()->json([
            'message' => 'Prime updated successfully',
            'prime' => $updatedPrime
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to update Prime',
            'error' => $e->getMessage()
        ], 500);
    }
}
}

