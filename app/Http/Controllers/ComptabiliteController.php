<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\ComptabiliteInterface;
use App\Http\Requests\StoreFactureRequest;
use App\Models\Facture;
use App\Services\FactureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ComptabiliteController extends Controller
{
 
    private $comptabiliteService;

    public function __construct(ComptabiliteInterface $comptabiliteService)
    {
        $this->comptabiliteService = $comptabiliteService;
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
      public function store(StoreFactureRequest $request): JsonResponse
    {
        try {
            $facture = $this->comptabiliteService->createFacture($request->validated());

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
 public function savePDF(Request $request, int $factureId): JsonResponse
    {
        $request->validate([
            'pdf_base64' => 'required|string',
            'file_name' => 'required|string'
        ]);

        try {
            $success = $this->comptabiliteService->saveFacturePDF(
                $factureId,
                $request->pdf_base64,
                $request->file_name
            );

            if ($success) {
                // Get updated facture with PDF path
                $facture = Facture::findOrFail($factureId);
                
                return response()->json([
                    'success' => true,
                    'message' => 'PDF sauvegardé avec succès',
                    'data' => [
                        'pdf_path' => $facture->chemin_pdf,
                        'pdf_url' => $facture->chemin_pdf ? 
                            asset('storage/' . $facture->chemin_pdf) : null
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Échec de la sauvegarde du PDF'
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la sauvegarde du PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

// Add this helper method if it doesn't exist
private function deleteDocumentIfExists(string $filePath): void
{
    if (File::exists(public_path($filePath))) {
        File::delete(public_path($filePath));
    }
}

    /**
     * Get invoice by ID
     */
    public function show(int $id): JsonResponse
    {
        try {
            $facture = $this->comptabiliteService->getFactureWithProject($id);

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
    
    \Log::info('Form data values:', [
        'statut' => $statut,
        'Mode_Paiement' => $modePaiement,
        'Remarque' => $remarque,
    ]);
    
    $request->validate([
        'statut' => 'sometimes|in:Payée,Impayée,En attente',
        'Mode_Paiement' => 'sometimes|string|max:255',
        'UploadedFile' => 'sometimes|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        'Remarque' => 'sometimes|string|nullable',
    ]);
    
    $facture = $this->comptabiliteService->updateFactureDetails(
        $id, 
        [
            'statut' => $statut,
            'Mode_Paiement' => $modePaiement,
            'Remarque' => $remarque,
            'UploadedFile' => $request->file('UploadedFile')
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
}