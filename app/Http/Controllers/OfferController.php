<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfferRequest;
use App\Services\OfferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OfferController extends Controller
{
     private OfferService $offerService;

    public function __construct(OfferService $offerService)
    {
        $this->offerService = $offerService;
    }

    public function store(StoreOfferRequest $request): JsonResponse
    {
     
        
        $validatedData = $request->validated();
        try {
            $offer = $this->offerService->createOffer($validatedData);
            
            return response()->json([
                'success' => true,
                'data' => $offer,
                'message' => 'Offer created successfully'
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create offer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    
}
