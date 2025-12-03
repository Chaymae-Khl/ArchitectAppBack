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
    public function savePDF(Request $request, int $id): JsonResponse
{
    $request->validate([
        'pdf_content' => 'required|string', // base64 encoded PDF
        'file_name' => 'required|string'
    ]);

    try {
        $facture = Facture::findOrFail($id);
        
        // Decode base64 PDF
        $pdfContent = base64_decode($request->pdf_content);
        
        // Get the original filename without extension
        $originalName = pathinfo($request->file_name, PATHINFO_FILENAME);
        $extension = pathinfo($request->file_name, PATHINFO_EXTENSION);
        
        // If no extension in filename, use pdf as default
        if (empty($extension)) {
            $extension = 'pdf';
        }
        
        // Define destination path
        $destination = public_path("factures/{$facture->numero_facture}");
        
        // Create directory if it doesn't exist
        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true, true);
        }
        
        // Check if invoice already has a PDF and delete it
        if ($facture->pdf_path) {
            $this->deleteDocumentIfExists($facture->pdf_path);
        }
        
        // Generate unique filename to prevent conflicts
        $filename = 'facture_' . uniqid() . '.' . $extension;
        $filePath = "factures/{$facture->numero_facture}/{$filename}";
        
        // Save the decoded content to file
        file_put_contents(public_path($filePath), $pdfContent);
        
        // Update invoice with PDF path
        $this->comptabiliteService->saveFacturePDF($facture, $filePath);
        
        return response()->json([
            'success' => true,
            'message' => 'PDF sauvegardé avec succès',
            'data' => [
                'pdf_url' => asset($filePath)
            ]
        ]);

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
    
}