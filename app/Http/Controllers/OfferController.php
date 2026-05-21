<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Interfaces\OfferServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OfferController extends Controller
{
    private $offerService;

    public function __construct(OfferServiceInterface $offerService)
    {
        $this->offerService = $offerService;
    }

    public function store(Request $request): JsonResponse
    {
        $validator = $this->offerService->validateOfferData($request);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $offer = $this->offerService->createOffer($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Offer created successfully',
                'data' => $offer
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create offer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function index(): JsonResponse
    {
        try {
            $offers = $this->offerService->getAllOffers();

            return response()->json([
                'status' => 'success',
                'data' => $offers
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve offers',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $this->offerService->deleteOffer($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Offer and related data deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete offer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        $validator = $this->offerService->validateOfferData($request);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $offer = $this->offerService->updateOffer($id, $request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Offer updated successfully',
                'data' => $offer
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update offer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updatePdf($id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pdf' => 'required|file|mimes:pdf|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $result = $this->offerService->updateOfferPdf($id, $request->file('pdf'));

            return response()->json([
                'status' => 'success',
                'message' => 'PDF uploaded successfully',
                'data' => $result
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to upload PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateOfferFileLegalisee($id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'offrelegalisee' => 'required|file|mimes:pdf|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $result = $this->offerService->updateLegalizedPdf($id, $request->file('offrelegalisee'));

            return response()->json([
                'status' => 'success',
                'message' => 'Legalized PDF uploaded successfully',
                'data' => $result
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to upload legalized PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function downloadLegalizedPdf($id)
    {
        try {
            $offer = $this->offerService->getOfferById($id);

            if (!$offer->offrelegalisee) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Legalized PDF not found'
                ], 404);
            }

            $filePath = public_path('documents/Offers/Legalisee/' . $offer->offrelegalisee);

            if (!file_exists($filePath)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'PDF file not found'
                ], 404);
            }

            return response()->download($filePath, $offer->offrelegalisee, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $offer->offrelegalisee . '"'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to download PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function downloadPdf($id)
    {
        try {
            $offer = $this->offerService->getOfferById($id);

            if (!$offer->filepath) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'PDF file not found'
                ], 404);
            }

            $filePath = public_path($offer->filepath);

            if (!file_exists($filePath)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'PDF file not found'
                ], 404);
            }

            $fileName = basename($offer->filepath);

            return response()->download($filePath, $fileName, [
                'Content-Type' => 'application/pdf',
            ]);
        } catch (\Exception $e) {
            \Log::error('PDF download failed: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to download PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function gettheOfferById($id)
    {
        try {
            $offer = $this->offerService->getOfferById($id);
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

  public function updateStatutOffer(Request $request, $id)
{
    $request->validate([
        'statutOffer' => 'required|string'
    ]);

    \Log::info('Updating offer status', [
        'id' => $id,
        'statut' => $request->statutOffer
    ]);

    $offer = $this->offerService->updateStatutOffer($id, $request->statutOffer);

    return response()->json([
        'status' => 'success',
        'data' => $offer
    ]);
}
 public function statistics()
    {
        $data = $this->offerService->getOfferStatistics();

        return response()->json($data);
    }
}