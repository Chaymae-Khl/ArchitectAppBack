<?php

namespace App\Interfaces;

use Illuminate\Http\Request;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;

interface OfferPublicInterface
{
    /**
     * Validate the offer public data
     * 
     * @param Request $request
     * @return ValidatorContract
     */
    public function validateOfferPublicData(Request $request): ValidatorContract;

    /**
     * Get all public offers with their relationships
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllPublicOffers();

    // /**
    //  * Get a specific public offer by ID with its relationships
    //  * 
    //  * @param int $id
    //  * @return \App\Models\OfferPublic
    //  */
    // public function getPublicOfferById($id);

    /**
     * Create a new public offer
     * 
     * @param array $data
     * @return \App\Models\OfferPublic
     */
    public function createPublicOffer(array $data);

    /**
     * Update an existing public offer
     * 
     * @param int $id
     * @param array $data
     * @return \App\Models\OfferPublic
     */
    public function updatePublicOffer($id, array $data);
    public function getPublicOfferById($id);
    
    // /**
    //  * Delete a public offer
    //  * 
    //  * @param int $id
    //  * @return bool
    //  */
    // public function deletePublicOffer($id);

    // /**
    //  * Update the status of a public offer
    //  * 
    //  * @param int $id
    //  * @param string $statut
    //  * @return \App\Models\OfferPublic
    //  */
    // public function updatePublicOfferStatus($id, $statut);

    // /**
    //  * Update documents for a public offer
    //  * 
    //  * @param int $id
    //  * @param array $documents
    //  * @return \App\Models\OfferPublic
    //  */
    // public function updatePublicOfferDocuments($id, array $documents);

    // /**
    //  * Get public offer statistics
    //  * 
    //  * @return array
    //  */
    // public function getPublicOfferStatistics();
}