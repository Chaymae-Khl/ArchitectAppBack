<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOfferRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           'PrestationType' => 'required|string',
            'StatutJuridique' => 'required|string',
            'MaitreOuvrage' => 'required|string',
            'Nom' => 'required|string',
            'Prenom' => 'required|string',
            'CIN' => 'nullable|string',
            'Tel' => 'required|string',
            'Watsp' => 'required|string',
            'Addresse' => 'required|string',
            'Email' => 'nullable|email',
            'Denomination' => 'nullable|string',
            'RC' => 'nullable|string',
            'ICE' => 'nullable|string',
            'StatutFancier' => 'nullable|string',
            'G_Numero' => 'nullable|string',
            'NI_Numero' => 'nullable|string',
            'Num_cahier' => 'nullable|string',
            'Num_Journal' => 'nullable|string',
            'Indice' => 'nullable|string',
            'Region' => 'required|string',
            'Perfecture_Province' => 'required|string',
            'Commune' => 'required|string',
            'Adresse' => 'required|string',
            'X' => 'nullable|numeric',
            'Y' => 'nullable|numeric',
            'Surface' => 'required|numeric',
            'Project_Title_prov' => 'required|string',
            'surface_prov' => 'required|numeric',
            'Estimation_PROV'=> 'required|numeric',
            //for the Base de calcule
            'baseCalcule'=>'required|string',
            'Taux_Honoraires'=> 'nullable|integer',
            'Honoraires_Surface' => 'nullable|integer',
            'Delai_devis' => 'required|integer',
            'Delai_Prestation' => 'required|integer',
            'filename' => 'nullable|string',
            'filepath' => 'nullable|string',

            'designations' => 'nullable|array',
            'designations.*.label' => 'required|string',
            'designations.*.taux' => 'nullable|numeric',
            'designations.*.cout' => 'nullable|numeric',
        
            'phase_suivis' => 'nullable|array',
            'phase_suivis.*.label' => 'required|string',
            'phase_suivis.*.sortie' => 'nullable|numeric',
            'phase_suivis.*.cout' => 'nullable|numeric',
        
            'divers' => 'nullable|array',
            'divers.*.label' => 'required|string',
            'divers.*.value' => 'nullable|numeric',
            'divers.*.readonly' => 'nullable|boolean',

            'totaleDevis'=> 'required|integer'
        ];
    }
}
