<?php


namespace App\Repositories;

use App\Interfaces\OfferServiceInterface;
use App\Models\Offer;

class OfferRepository implements OfferServiceInterface 
{
     public function __construct(private Offer $model) {}
     
    public function createOffer(array $offerDetails) 
    {

        return Offer::create($offerDetails);
    }

     public function getAll(array $columns = ['*'])
    {
        return $this->model->select($columns)->get();

         
    }
}