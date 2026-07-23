<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\PrestationSpecialeInterface;

class PrestationSpecialeController extends Controller
{
    protected $PrestationSpecialeInterface;

    public function __construct(PrestationSpecialeInterface $PrestationSpecialeInterface)
    {
        $this->PrestationSpecialeInterface = $PrestationSpecialeInterface;
    }
    public function GetAllPrectationspeciale()
    {
        $prestationspeciale = $this->PrestationSpecialeInterface->getAllPrestationSpeciale();
        return response()->json($prestationspeciale);
    }

    public function storePrestationSpesiale(Request $request)
    {
        $validated = $request->validate([
            'MO_id' => 'nullable',
            'Date_Debut_Intervention' => 'nullable',
            'Date_Fin_Intervention' => 'nullable',
            'Adresse_Intervention' => 'nullable|string|max:500',
            'Nature_Intervention' => 'nullable|string|max:255',
            'Decriptive' => 'nullable|string',
            'FileAttachement' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'PaymentMethod' => 'nullable|string|max:255',
            'Montant_Prestation' => 'nullable|numeric|min:0',
            'Prestation_Detaille_list' => 'nullable|json',
        ]);

        try {
            // Get the file if provided
            $file = $request->hasFile('FileAttachement') ? $request->file('FileAttachement') : null;
            
            // Decode JSON if present
            if ($request->has('Prestation_Detaille_list')) {
                $validated['Prestation_Detaille_list'] = json_decode($validated['Prestation_Detaille_list'], true);
            }

            // Create prestation
            $prestation = $this->PrestationSpecialeInterface->createPrestationSpeciale($validated, $file);

            return response()->json([
                'success' => true,
                'message' => 'Prestation spéciale créée avec succès',
                'data' => $prestation
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la prestation: ' . $e->getMessage()
            ], 500);
        }
    }
       public function uploadDevis(Request $request)
    {
        $request->validate([
            'devis' => 'required|file|mimes:pdf|max:10240',
            'prestation_id' => 'required|integer|exists:prestation_speciales,id'
        ]);

        try {
            $result = $this->PrestationSpecialeInterface->uploadDevis(
                $request->input('prestation_id'),
                $request->file('devis')
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload devis: ' . $e->getMessage()
            ], 500);
        }
    }


       public function deletePrectationspeciale($id){
         $deleted = $this->PrestationSpecialeInterface->deletePrestationSpeciale($id);
        
        return response()->json([
            'message' => $deleted ? 'Prestation deleted successfully' : 'Prestation not found',
            'deleted' => $deleted
        ], $deleted ? 200 : 404);
       }
}