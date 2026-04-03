<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\SalarieePaieInterface;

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
    
            try {
                $tiers = $this->service->createMasseSalariale($validated);
                return response()->json([
                    'message' => 'MasseSalariale created successfully',
                    'tiers' => $tiers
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
}
