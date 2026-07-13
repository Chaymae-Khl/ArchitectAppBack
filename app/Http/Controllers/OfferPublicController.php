<?php

namespace App\Http\Controllers;
use App\Services\OfferPublicService;

use App\Interfaces\OfferPublicInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
 use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;
use App\Http\Requests\CreateOfferPublicRequest;
use App\Http\Requests\UpdateOfferPublicRequest;
use App\Models\OfferPublic;
class OfferPublicController extends Controller
{
      protected OfferPublicService $offerPublicService;

    public function __construct(OfferPublicService $offerPublicService)
    {
        $this->offerPublicService = $offerPublicService;
    }

    /**
     * Get all public offers
     */
    public function index() 
    {
        return OfferPublic::with([
            'maitreOuvrageSections',
            'foncierSections'
        ])->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get a single public offer
     */
    public function show(OfferPublic $offer): JsonResponse
    {
        $offer->load(['maitreOuvrageSections', 'foncierSections']);
        
        return response()->json([
            'success' => true,
            'data' => $offer,
            'message' => 'Offer retrieved successfully'
        ]);
    }

    /**
     * Create a new public offer with files
     */
    public function store(CreateOfferPublicRequest $request): JsonResponse
    {
        try {
            $offer = $this->offerPublicService->create($request);
            
            return response()->json([
                'success' => true,
                'data' => $offer,
                'message' => 'Offer created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create offer: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update an existing public offer with files
     */
    public function update(UpdateOfferPublicRequest $request, OfferPublic $offer): JsonResponse
    {
        try {
            $updatedOffer = $this->offerPublicService->update($offer, $request);
            
            return response()->json([
                'success' => true,
                'data' => $updatedOffer,
                'message' => 'Offer updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update offer: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete an offer
     */
    public function destroy(OfferPublic $offer): JsonResponse
    {
        try {
            $this->offerPublicService->delete($offer);
            
            return response()->json([
                'success' => true,
                'message' => 'Offer deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete offer: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get documents for an offer
     */
    public function getDocuments(OfferPublic $offer): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $offer->documents ?? [],
            'message' => 'Documents retrieved successfully'
        ]);
    }

    /**
     * Download a document
     */
    public function downloadDocument(OfferPublic $offer, Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse|JsonResponse
    {
        $documentPath = $request->input('file_path');
        
        if (!$documentPath) {
            return response()->json([
                'success' => false,
                'message' => 'File path is required'
            ], 400);
        }

        // Verify the document belongs to the offer
        $documents = $offer->documents ?? [];
        $document = collect($documents)->firstWhere('file_path', $documentPath);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => 'Document not found for this offer'
            ], 404);
        }

        if (!Storage::exists($documentPath)) {
            return response()->json([
                'success' => false,
                'message' => 'File not found'
            ], 404);
        }

        $headers = [
            'Content-Type' => $document['file_type'] ?? 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . ($document['file_name'] ?? 'document') . '"',
        ];

        return response()->download(Storage::path($documentPath), $document['file_name'] ?? 'document', $headers);
    }

    /**
     * Delete a document from an offer
     */
    public function deleteDocument(OfferPublic $offer, Request $request): JsonResponse
    {
        $documentPath = $request->input('file_path');
        
        if (!$documentPath) {
            return response()->json([
                'success' => false,
                'message' => 'File path is required'
            ], 400);
        }

        $documents = $offer->documents ?? [];
        
        // Find the document
        $index = collect($documents)->search(function ($doc) use ($documentPath) {
            return $doc['file_path'] === $documentPath;
        });

        if ($index === false) {
            return response()->json([
                'success' => false,
                'message' => 'Document not found for this offer'
            ], 404);
        }

        // Remove from array
        unset($documents[$index]);
        $documents = array_values($documents); // Reindex
        
        // Delete the file
        if (Storage::exists($documentPath)) {
            Storage::delete($documentPath);
        }
        
        // Update the offer
        $offer->update(['documents' => $documents]);
        
        return response()->json([
            'success' => true,
            'message' => 'Document deleted successfully'
        ]);
    }
     public function gettheOfferPublicById($id)
    {
        try {
            $offer = $this->offerPublicService->getOfferPublicById($id);
            return response()->json([
                'status' => 'success',
                'data' => $offer
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve offers',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}