<?php

namespace App\Interfaces;

use Illuminate\Http\Request;
use Illuminate\Contracts\Validation\Validator;

interface OfferServiceInterface
{
    public function validateOfferData(Request $request): Validator;
    public function getAllOffers();
    public function getOfferById($id);
    public function createOffer(array $data);
    public function updateOffer($id, array $data);
    public function deleteOffer($id);
    public function updateOfferPdf($id, $file);
    public function updateLegalizedPdf($id, $file);
    public function updateStatutOffer($id, $statut);
    public function getOfferStatistics();

}