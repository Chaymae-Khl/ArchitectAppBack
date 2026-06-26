<?php

namespace App\Http\Controllers;

use App\Interfaces\OfferPublicInterface;
use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;
class OfferPublicController extends Controller
{
    protected $offerPublicService;

    public function __construct(OfferPublicInterface $offerPublicService)
    {
        $this->offerPublicService = $offerPublicService;
    }

    public function index()
    {
        $offers = $this->offerPublicService->getAllPublicOffers();
        return response()->json($offers);
    }

    public function store(Request $request)
    {
        $validator = $this->offerPublicService->validateOfferPublicData($request);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $offer = $this->offerPublicService->createPublicOffer($request->all());
        return response()->json($offer, 201);
    }

    public function show($id)
    {
        $offer = $this->offerPublicService->getPublicOfferById($id);
        return response()->json($offer);
    }

    public function update(Request $request, $id)
    {
        $offer = $this->offerPublicService->updatePublicOffer($id, $request->all());
        return response()->json($offer);
    }

    public function destroy($id)
    {
        $this->offerPublicService->deletePublicOffer($id);
        return response()->json(['message' => 'Offer deleted successfully']);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'statutOffer' => 'required|in:En cours,Annulé,Réalisé,En attente'
        ]);

        $offer = $this->offerPublicService->updatePublicOfferStatus($id, $request->statutOffer);
        return response()->json($offer);
    }

    public function statistics()
    {
        $stats = $this->offerPublicService->getPublicOfferStatistics();
        return response()->json($stats);
    }
 private function storeOfferDocument(UploadedFile $file, $offerId, $documentType): string
    {
        // Get the offer to retrieve its UUID
        $offer = $this->offerPublicService->getPublicOfferById($offerId);
        $offerUuid = $offer['uuid'] ?? $offer->uuid ?? null;
        
        // If no UUID, create one or use the ID
        if (!$offerUuid) {
            $offerUuid = $offerId;
        }

        // Define the destination path
        $destination = public_path("documents/public_offers/{$offerUuid}/{$documentType}");

        // Create directory if it doesn't exist
        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true, true);
        }

        // Generate unique filename
        $filename = uniqid() . '_' . $file->getClientOriginalName();
        
        // Move the file
        $file->move($destination, $filename);

        // Return the relative path for storage in database
        return "documents/public_offers/{$offerUuid}/{$documentType}/{$filename}";
    }

    private function deleteOfferDocuments($offerId)
    {
        $offer = $this->offerPublicService->getPublicOfferById($offerId);
        $offerUuid = $offer['uuid'] ?? $offer->uuid ?? $offerId;
        
        $documentPath = public_path("documents/public_offers/{$offerUuid}");
        
        if (File::exists($documentPath)) {
            File::deleteDirectory($documentPath);
        }
    }

  
 public function createWithFiles(Request $request)
{
    try {
        // Validate the request
        $validator = $this->offerPublicService->validateOfferPublicData($request);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Get validated data
        $data = $request->all();
        
        // Decode JSON fields
        if ($request->has('documents') && is_string($request->input('documents'))) {
            $data['documents'] = json_decode($request->input('documents'), true);
        }
        
        if ($request->has('maitreOuvrageSections') && is_string($request->input('maitreOuvrageSections'))) {
            $data['maitreOuvrageSections'] = json_decode($request->input('maitreOuvrageSections'), true);
        }
        
        if ($request->has('foncierSections') && is_string($request->input('foncierSections'))) {
            $data['foncierSections'] = json_decode($request->input('foncierSections'), true);
        }

        // Get all uploaded files
        $files = $request->allFiles();
        
        // Create the offer with files
        $offer = $this->offerPublicService->createPublicOffer($data, $files);

        return response()->json([
            'success' => true,
            'message' => 'Offer created successfully',
            'data' => $offer
        ], 201);

    } catch (\Exception $e) {
        Log::error('Error creating public offer: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to create offer: ' . $e->getMessage()
        ], 500);
    }
}
   public function updateWithFiles(Request $request, $id)
    {
        try {
            // Validate the request
            $validator = $this->offerPublicService->validateOfferPublicData($request);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Get validated data
            $data = $request->all();
            
            // Decode JSON fields
            if ($request->has('documents') && is_string($request->input('documents'))) {
                $data['documents'] = json_decode($request->input('documents'), true);
            }
            
            if ($request->has('maitreOuvrageSections') && is_string($request->input('maitreOuvrageSections'))) {
                $data['maitreOuvrageSections'] = json_decode($request->input('maitreOuvrageSections'), true);
            }
            
            if ($request->has('foncierSections') && is_string($request->input('foncierSections'))) {
                $data['foncierSections'] = json_decode($request->input('foncierSections'), true);
            }

            // Update the offer without files first
            $offer = $this->offerPublicService->updatePublicOffer($id, $data);

            // Handle file uploads
            $files = $request->allFiles();
            $uploadedFiles = [];

            if (!empty($files)) {
                foreach ($files as $fieldName => $file) {
                    // Handle multiple files for the same field
                    if (is_array($file)) {
                        $uploadedFiles[$fieldName] = [];
                        foreach ($file as $singleFile) {
                            if ($singleFile instanceof UploadedFile) {
                                $path = $this->storeOfferDocument($singleFile, $id, $fieldName);
                                $uploadedFiles[$fieldName][] = $path;
                            }
                        }
                    } else if ($file instanceof UploadedFile) {
                        $path = $this->storeOfferDocument($file, $id, $fieldName);
                        $uploadedFiles[$fieldName] = $path;
                    }
                }

                // Update the offer with file paths
                $updateData = [];
                foreach ($uploadedFiles as $key => $value) {
                    // Pass as array, not JSON string
                    $updateData[$key] = $value;
                }

                if (!empty($updateData)) {
                    $this->offerPublicService->updatePublicOffer($id, $updateData);
                    // Refresh the offer
                    $offer = $this->offerPublicService->getPublicOfferById($id);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Offer updated successfully',
                'data' => $offer
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error updating public offer: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update offer: ' . $e->getMessage()
            ], 500);
        }
    }

}