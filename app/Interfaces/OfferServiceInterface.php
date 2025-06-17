<?php

namespace App\Interfaces;


interface OfferServiceInterface
{
 public function getAllOffers();
    public function getOfferById($id);
    public function createOffer(array $data);
    public function updateOffer($id, array $data);
    public function deleteOffer($id);
    public function updateOfferPdf($id, $file);
    public function updateLegalizedPdf($id, $file);
}
