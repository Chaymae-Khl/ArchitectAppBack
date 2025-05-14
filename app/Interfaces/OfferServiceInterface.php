<?php

namespace App\Interfaces;

interface OfferServiceInterface
{
public function createOffer(array $offerDetails);
   public function getAll(array $columns = ['*']);
}
