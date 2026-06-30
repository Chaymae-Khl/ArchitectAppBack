<?php

namespace App\Http\Requests;

class UpdateOfferPublicRequest extends CreateOfferPublicRequest
{
    // Same rules as Create, but you can add specific rules for update if needed
    public function rules(): array
    {
        $rules = parent::rules();
        
        // Remove unique constraints that might conflict with update
        // if any exist
        
        return $rules;
    }
}