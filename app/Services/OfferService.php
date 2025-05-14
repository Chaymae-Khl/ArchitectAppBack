<?php
// app/Services/OfferService.php

namespace App\Services;

use App\Interfaces\OfferServiceInterface;

class OfferService 
{
    private OfferServiceInterface $offerRepository;

    public function __construct(OfferServiceInterface $offerRepository) 
    {
        $this->offerRepository = $offerRepository;
    }

    public function createOffer(array $offerDetails) 
    {
        return $this->offerRepository->createOffer($offerDetails);
    }
      public function getAllOffers()
    {
        return $this->offerRepository->getAll();
    }
}