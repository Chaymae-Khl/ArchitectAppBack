<?php
// app/Http/Requests/StoreFactureRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFactureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Offer_id' => 'sometimes|nullable|integer',
            'OfferPublic_id' => 'sometimes|nullable|integer',
            'MO_id' => 'sometimes|nullable|integer',
            'type_facture' => 'sometimes|string ',
            'montant_ht' => 'sometimes|numeric|min:0',
            'taux_tva' => 'sometimes|numeric|min:0',
            'montant_tva' => 'sometimes|numeric|min:0',
            'montant_ttc' => 'sometimes|numeric|min:0',
            'reste_a_facturer' => 'sometimes|numeric|min:0',
            'articles_selectionnees' => 'sometimes|array',
            'phases_selectionnees' => 'sometimes|array',
            'phases_selectionnees.designations' => 'sometimes|array',
            'phases_selectionnees.phase_suivis' => 'sometimes|array',
            'phases_selectionnees.Divers' => 'sometimes|array',
            'statut' => 'sometimes',
            'StatusArchitecte' => 'sometimes|string|nullable',
            'Mode_Paiement' => 'sometimes|string|nullable',
            'UploadedFile' => 'sometimes|string|nullable',
            'Remarque' => 'sometimes|string|nullable',
            'ExonorationTVA' => 'sometimes|boolean|nullable',
            'NumeroExonoration' => 'sometimes|string|nullable',
            'ModalitePaiement' => 'sometimes|nullable',
            'nmbr_jours' => 'sometimes|integer|nullable',
            'date_echeance'=> 'nullable',
            'NumCheque'=> 'nullable',
            'TVA_taux'=> 'nullable',
            'montant_HT'=> 'nullable',
        ];
    }
}