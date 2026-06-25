<?php

namespace App\Http\Controllers;

use App\Interfaces\OfferPublicInterface;
use Illuminate\Http\Request;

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
}