<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\SalarieePaieInterface;
use Carbon\Carbon;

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
        'Rubrique' =>'nullable|string|max:255',
        'Salaire' => 'nullable|string|max:255',
        'Avantage' => 'nullable|string|max:255',
        'ChargeSociale' => 'nullable|string|max:255',
        'Total' => 'nullable|string|max:255',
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
// 🟢 Générer la paie pour un employé
    public function generatePaiementForEmployee(Request $request)
    {
        $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer',
            'primes' => 'nullable|numeric',
            'heures_sup' => 'nullable|numeric',
            'absences' => 'nullable|numeric',
            'ir' => 'nullable|numeric',
        ]);

        try {
            $paie = $this->service->createSalariePaie($request->all());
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
}
