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
            'Offer_id' => 'required|exists:offers,id',
            'type_facture' => 'required|string|in:Facture de project,Facture generale',
            'montant_ht' => 'required|numeric|min:0',
            'taux_tva' => 'required|numeric|min:0',
            'montant_tva' => 'required|numeric|min:0',
            'montant_ttc' => 'required|numeric|min:0',
            'reste_a_facturer' => 'required|numeric|min:0',
            'phases_selectionnees' => 'required|array',
            'phases_selectionnees.designations' => 'sometimes|array',
            'phases_selectionnees.phase_suivis' => 'sometimes|array',
            'phases_selectionnees.Divers' => 'sometimes|array',
            'statut' => 'required|string|in:brouillon,sauvegarde,generee'
        ];
    }
}