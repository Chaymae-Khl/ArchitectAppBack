<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\SalarieePaieInterface;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class SalarieePaieController extends Controller
{
        protected $service;
    
        public function __construct(SalarieePaieInterface $service)
        {
            $this->service = $service;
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

