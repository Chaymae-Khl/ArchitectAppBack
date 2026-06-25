<?php

namespace App\Services;

use App\Models\OfferPublic;
use App\Models\MaitreOuvrageSection;
use App\Models\FoncierSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use App\Interfaces\OfferPublicInterface;

class OfferPublicService implements OfferPublicInterface
{
    /**
     * Validate the offer public data
     */
      public function validateOfferPublicData(Request $request): ValidatorContract
    {
        return Validator::make($request->all(), [
            // Main offer fields
            'mode_passation' => 'nullable|string|max:255',
            'prestation_type' => 'nullable|string|max:255',
            'ProjectCategory' => 'nullable|string|max:255',
            'ProjectSubCategory' => 'nullable|string|max:255',
            'x' => 'nullable|numeric',
            'y' => 'nullable|numeric',
            'distance' => 'nullable|numeric',
            'surface' => 'nullable|numeric',
            'project_title_prov' => 'nullable|string|max:500',
            'description_projet' => 'nullable|string',
            'surface_prov' => 'nullable|numeric',
            
            // Budget fields
            'budget' => 'nullable|numeric',
            'budget_TVA' => 'nullable|numeric',
            'budget_TTC' => 'nullable|numeric',
            
            // Architecte fields
            'estimation_Architecte_HT' => 'nullable|numeric',
            'estimation_Architecte_TVA' => 'nullable|numeric',
            'estimation_Architecte_TTC' => 'nullable|numeric',
            
            // Concours fields
            'resultat_concours' => 'nullable|string|max:255',
            'classement' => 'nullable|integer|min:0',
            'montant_Prime' => 'nullable|numeric|min:0',
            'honoraires_proposes' => 'nullable|numeric|min:0',
            'RIB' => 'nullable|string|max:50',
            
            // Documents
            'documents' => 'nullable|array',
            'statutOffer' => 'nullable|string|in:En cours,Annulé,Réalisé,En attente',
            
            // Maitre ouvrage sections
            'maitreOuvrageSections' => 'nullable|array',
            'maitreOuvrageSections.*.StatutJuridique' => 'nullable|string|max:255',
            'maitreOuvrageSections.*.MaitreOuvrage' => 'nullable|string|max:255',
            'maitreOuvrageSections.*.Denomination' => 'nullable|string|max:255',
            'maitreOuvrageSections.*.Nom' => 'nullable|string|max:255',
            'maitreOuvrageSections.*.Prenom' => 'nullable|string|max:255',
            'maitreOuvrageSections.*.CIN' => 'nullable|string|max:50',
            'maitreOuvrageSections.*.nationalite' => 'nullable|string|max:100',
            'maitreOuvrageSections.*.Tel' => 'nullable|string|max:20',
            'maitreOuvrageSections.*.Watsp' => 'nullable|string|max:20',
            'maitreOuvrageSections.*.Addresse' => 'nullable|string|max:500',
            'maitreOuvrageSections.*.Email' => 'nullable|email|max:255',
            'maitreOuvrageSections.*.RC' => 'nullable|string|max:50',
            'maitreOuvrageSections.*.ICE' => 'nullable|string|max:50',
            
            // Foncier sections
            'foncierSections' => 'nullable|array',
            'foncierSections.*.StatutFancier' => 'nullable|string|max:255',
            'foncierSections.*.RegimeFancier' => 'nullable|string|max:255',
            'foncierSections.*.Num_ordre' => 'nullable|string|max:50',
            'foncierSections.*.G_Numero' => 'nullable|string|max:50',
            'foncierSections.*.Indice' => 'nullable|string|max:50',
            'foncierSections.*.Num_cahier' => 'nullable|string|max:50',
            'foncierSections.*.Num_Journal' => 'nullable|string|max:50',
            'foncierSections.*.NI_Numero' => 'nullable|string|max:50',
            'foncierSections.*.Region' => 'nullable|string|max:255',
            'foncierSections.*.Perfecture_Province' => 'nullable|string|max:255',
            'foncierSections.*.Commune' => 'nullable|string|max:255',
            'foncierSections.*.Adresse' => 'nullable|string|max:500',
        ]);
    }
    //    public function getAllPublicOffers()
    // {
    //     return OfferPublic::with([
    //         'maitreOuvrageSections',
    //         'foncierSections'
    //     ])->orderBy('created_at', 'desc')->get();
    // }

    // public function getPublicOfferById($id)
    // {
    //     return OfferPublic::with([
    //         'maitreOuvrageSections',
    //         'foncierSections'
    //     ])->findOrFail($id);
    // }

    public function createPublicOffer(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Create the public offer
            $offer = OfferPublic::create([
                'mode_passation' => $data['mode_passation'] ?? null,
                'prestation_type' => $data['prestation_type'] ?? null,
                'ProjectCategory' => $data['ProjectCategory'] ?? null,
                'ProjectSubCategory' => $data['ProjectSubCategory'] ?? null,
                'x' => $data['x'] ?? null,
                'y' => $data['y'] ?? null,
                'distance' => $data['distance'] ?? null,
                'surface' => $data['surface'] ?? null,
                'project_title_prov' => $data['project_title_prov'] ?? null,
                'description_projet' => $data['description_projet'] ?? null,
                'surface_prov' => $data['surface_prov'] ?? null,
                'budget' => $data['budget'] ?? null,
                'budget_TVA' => $data['budget_TVA'] ?? null,
                'budget_TTC' => $data['budget_TTC'] ?? null,
                'estimation_Architecte_HT' => $data['estimation_Architecte_HT'] ?? null,
                'estimation_Architecte_TVA' => $data['estimation_Architecte_TVA'] ?? null,
                'estimation_Architecte_TTC' => $data['estimation_Architecte_TTC'] ?? null,
                'resultat_concours' => $data['resultat_concours'] ?? null,
                'classement' => $data['classement'] ?? null,
                'montant_Prime' => $data['montant_Prime'] ?? null,
                'honoraires_proposes' => $data['honoraires_proposes'] ?? null,
                'RIB' => $data['RIB'] ?? null,
                'documents' => $data['documents'] ? json_encode($data['documents']) : null,
                'statutOffer' => $data['statutOffer'] ?? 'En cours',
            ]);

            // Create related data
            $this->createRelatedData($offer, $data);

            return $offer->load([
                'maitreOuvrageSections',
                'foncierSections'
            ]);
        });
    }

    public function updatePublicOffer($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $offer = OfferPublic::findOrFail($id);
            
            // Update the offer
            $offer->update([
                'mode_passation' => $data['mode_passation'] ?? $offer->mode_passation,
                'prestation_type' => $data['prestation_type'] ?? $offer->prestation_type,
                'ProjectCategory' => $data['ProjectCategory'] ?? $offer->ProjectCategory,
                'ProjectSubCategory' => $data['ProjectSubCategory'] ?? $offer->ProjectSubCategory,
                'x' => $data['x'] ?? $offer->x,
                'y' => $data['y'] ?? $offer->y,
                'distance' => $data['distance'] ?? $offer->distance,
                'surface' => $data['surface'] ?? $offer->surface,
                'project_title_prov' => $data['project_title_prov'] ?? $offer->project_title_prov,
                'description_projet' => $data['description_projet'] ?? $offer->description_projet,
                'surface_prov' => $data['surface_prov'] ?? $offer->surface_prov,
                'budget' => $data['budget'] ?? $offer->budget,
                'budget_TVA' => $data['budget_TVA'] ?? $offer->budget_TVA,
                'budget_TTC' => $data['budget_TTC'] ?? $offer->budget_TTC,
                'estimation_Architecte_HT' => $data['estimation_Architecte_HT'] ?? $offer->estimation_Architecte_HT,
                'estimation_Architecte_TVA' => $data['estimation_Architecte_TVA'] ?? $offer->estimation_Architecte_TVA,
                'estimation_Architecte_TTC' => $data['estimation_Architecte_TTC'] ?? $offer->estimation_Architecte_TTC,
                'resultat_concours' => $data['resultat_concours'] ?? $offer->resultat_concours,
                'classement' => $data['classement'] ?? $offer->classement,
                'montant_Prime' => $data['montant_Prime'] ?? $offer->montant_Prime,
                'honoraires_proposes' => $data['honoraires_proposes'] ?? $offer->honoraires_proposes,
                'RIB' => $data['RIB'] ?? $offer->RIB,
                'documents' => $data['documents'] ? json_encode($data['documents']) : $offer->documents,
                'statutOffer' => $data['statutOffer'] ?? $offer->statutOffer,
            ]);

            // Delete and recreate related data
            $offer->maitreOuvrageSections()->delete();
            $offer->foncierSections()->delete();
            
            $this->createRelatedData($offer, $data);

            return $offer->load([
                'maitreOuvrageSections',
                'foncierSections'
            ]);
        });
    }

    // public function deletePublicOffer($id)
    // {
    //     $offer = OfferPublic::findOrFail($id);
    //     $offer->maitreOuvrageSections()->delete();
    //     $offer->foncierSections()->delete();
    //     $offer->delete();
        
    //     return true;
    // }

    // public function updatePublicOfferStatus($id, $status)
    // {
    //     $offer = OfferPublic::findOrFail($id);
    //     $offer->statutOffer = $status;
    //     $offer->save();
        
    //     return $offer;
    // }

    // public function getPublicOfferStatistics()
    // {
    //     return [
    //         'total' => OfferPublic::count(),
    //         'en_cours' => OfferPublic::where('statutOffer', 'En cours')->count(),
    //         'annule' => OfferPublic::where('statutOffer', 'Annulé')->count(),
    //         'realise' => OfferPublic::where('statutOffer', 'Réalisé')->count(),
    //         'en_attente' => OfferPublic::where('statutOffer', 'En attente')->count(),
    //     ];
    // }

    protected function createRelatedData(OfferPublic $offer, array $data)
    {
        // Create Maitre Ouvrage Sections
        if (isset($data['maitreOuvrageSections']) && is_array($data['maitreOuvrageSections'])) {
            foreach ($data['maitreOuvrageSections'] as $sectionData) {
                if (!empty($sectionData['Nom']) || !empty($sectionData['Denomination'])) {
                    $offer->maitreOuvrageSections()->create([
                        'statut_juridique' => $sectionData['StatutJuridique'] ?? null,
                        'maitre_ouvrage' => $sectionData['MaitreOuvrage'] ?? null,
                        'denomination' => $sectionData['Denomination'] ?? null,
                        'nom' => $sectionData['Nom'] ?? null,
                        'prenom' => $sectionData['Prenom'] ?? null,
                        'cin' => $sectionData['CIN'] ?? null,
                        'nationalite' => $sectionData['nationalite'] ?? null,
                        'tel' => $sectionData['Tel'] ?? null,
                        'Watsp' => $sectionData['Watsp'] ?? null,
                        'addresse' => $sectionData['Addresse'] ?? null,
                        'email' => $sectionData['Email'] ?? null,
                        'rc' => $sectionData['RC'] ?? null,
                        'ice' => $sectionData['ICE'] ?? null,
                    ]);
                }
            }
        }

        // Create Foncier Sections
        if (isset($data['foncierSections']) && is_array($data['foncierSections'])) {
            foreach ($data['foncierSections'] as $sectionData) {
                if (!empty($sectionData['Adresse']) || !empty($sectionData['Region'])) {
                    $offer->foncierSections()->create([
                        'statut_fancier' => $sectionData['StatutFancier'] ?? null,
                        'RegimeFancier' => $sectionData['RegimeFancier'] ?? null,
                        'num_ordre' => $sectionData['Num_ordre'] ?? null,
                        'g_numero' => $sectionData['G_Numero'] ?? null,
                        'indice' => $sectionData['Indice'] ?? null,
                        'num_cahier' => $sectionData['Num_cahier'] ?? null,
                        'num_journal' => $sectionData['Num_Journal'] ?? null,
                        'ni_numero' => $sectionData['NI_Numero'] ?? null,
                        'region' => $sectionData['Region'] ?? null,
                        'perfecture_province' => $sectionData['Perfecture_Province'] ?? null,
                        'commune' => $sectionData['Commune'] ?? null,
                        'adresse' => $sectionData['Adresse'] ?? null,
                    ]);
                }
            }
        }
    }
}