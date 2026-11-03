<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateOfferPublicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your authorization logic
    }

    public function rules(): array
    {
        return [
            // Basic info
            'mode_passation' => 'nullable|string|max:255',
            'prestation_type' => 'nullable|string|max:255',
            'ProjectCategory' => 'nullable|string|max:255',
            'ProjectSubCategory' => 'nullable|string|max:255',
            
            // Location
            'x' => 'nullable|numeric',
            'y' => 'nullable|numeric',
            'distance' => 'nullable|numeric',
            'surface' => 'nullable|numeric',
            
            // Project
            'project_title_prov' => 'nullable|string|max:255',
            'description_projet' => 'nullable|string',
            'surface_prov' => 'nullable|numeric',
            
            // Budget
            'budget' => 'nullable|numeric',
            'budget_TVA' => 'nullable|numeric',
            'budget_TTC' => 'nullable|numeric',
            
            // Architecte
            'estimation_Architecte_HT' => 'nullable|numeric',
            'estimation_Architecte_TVA' => 'nullable|numeric',
            'estimation_Architecte_TTC' => 'nullable|numeric',
            
            // Concours
            'resultat_concours' => 'nullable|string|max:255',
            'classement' => 'nullable|string|max:255',
            'montant_Prime' => 'nullable|numeric',
            'honoraires_proposes' => 'nullable|numeric',
            
            // RIB & Status
            'RIB' => 'nullable|string|max:255',
            'statutOffer' => 'nullable|string|max:255',
            
            // Financial
            'total_frais_divers' => 'nullable|numeric',
            'totaleDevis' => 'nullable|numeric',
            'TVA' => 'nullable|numeric',
            'estimation_TVA' => 'nullable|numeric',
            'estimation_prov_TTC' => 'nullable|numeric',
            'totaleDevisTTC' => 'nullable|numeric',
            'delai_devis' => 'nullable|integer',
            'delai_prestation' => 'nullable|integer',
            'FraisDiverDisplayInDevis' => 'nullable|boolean',
            'taux_prestation' => 'nullable|numeric',
            'cout_prestation' => 'nullable|numeric',
            'Num_appel_offre' => 'nullable|string|max:255',
            'Objet_appel_offre' => 'nullable|string|max:255',
            'Date_lancement' => 'nullable|date',
            'Date_ouverture_plis' => 'nullable|date',
            'Docs_appel_offre_zip' => 'nullable|file|mimes:zip',
            // Relations (JSON)
            'documents' => 'nullable|json',
            'tableau_honoraires' => 'nullable|json',

            'maitreOuvrageSections' => 'nullable|json',
            'foncierSections' => 'nullable|json',
            
            // Files
            'documents_files' => 'nullable|array',
            'documents_files.*' => 'file|max:20480', // 20MB max per file
        ];
    }

    public function messages(): array
    {
        return [
            'documents_files.*.max' => 'Each document must not exceed 20MB.',
            'documents_files.*.file' => 'Each document must be a valid file.',
        ];
    }
}