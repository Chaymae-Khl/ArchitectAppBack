<?php

namespace App\Services;

use App\Interfaces\OfferServiceInterface;
use App\Models\Offer;
use App\Models\MaitreOuvrageSection;
use App\Models\FoncierSection;
use App\Models\OfferDesignation;
use App\Models\OfferDiver;
use App\Models\OfferConditions;
use App\Models\OfferPhaseSuivi;
use App\Models\Tiers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;

class OfferService implements OfferServiceInterface
{
    public function validateOfferData(Request $request): ValidatorContract
    {
        return Validator::make($request->all(), [
            'PrestationType' => 'nullable|string',
            'ProjectCategory' => 'nullable|string',
            'ProjectSubCategory' => 'nullable|string',
            'X' => 'nullable|numeric',
            'Y' => 'nullable|numeric',
            'distance' => 'nullable|numeric',
            'Surface' => 'nullable|numeric',
            'Project_Title_prov' => 'nullable|string',
            'Description_projet' => 'nullable|string',
            'surface_prov' => 'nullable|numeric',
            'construction_cost_per_m2' => 'nullable|numeric',
            'Estimation_PROV' => 'nullable|numeric',
            'TVA' => 'nullable|numeric',
            'totaleDevisTTC' => 'nullable|numeric',
            'FraisDiverDisplayInDevis' => 'nullable|boolean',
            'baseCalculeEtude' => 'nullable',
            'Honoraires_etude' => 'nullable|numeric',
            'Taux_honoraires_etude' => 'nullable|numeric',
            'Totale_prov_etude' => 'nullable|numeric',
            'Total_honoraire_etude' => 'nullable|numeric',
            'baseCalculeSuivi' => 'nullable',
            'Honoraires_suivis' => 'nullable|numeric',
            'Taux_honoraires_suivis' => 'nullable|numeric',
            'Totale_prov_suivis' => 'nullable|numeric',
            'Total_honoraire_suivis' => 'nullable|numeric',
            'total_Frais_divers' => 'nullable|numeric',
            'Rabais' => 'nullable|boolean',
            'Taux_Rabais' => 'nullable|numeric',
            'Total_Rabais' => 'nullable|numeric',
            'Delai_devis' => 'nullable|integer',
            'Delai_Prestation' => 'nullable|integer',
            'maitreOuvrageSections' => 'nullable|array',
            'maitreOuvrageSections.*.StatutJuridique' => 'nullable|string',
            'maitreOuvrageSections.*.MaitreOuvrage' => 'nullable|string',
            'maitreOuvrageSections.*.Denomination' => 'nullable|string',
            'maitreOuvrageSections.*.Nom' => 'nullable|string',
            'maitreOuvrageSections.*.Prenom' => 'nullable|string',
            'maitreOuvrageSections.*.CIN' => 'nullable|string',
            'maitreOuvrageSections.*.nationalite' => 'nullable|string',
            'maitreOuvrageSections.*.Tel' => 'nullable|string',
            'maitreOuvrageSections.*.Watsp' => 'nullable|string',
            'maitreOuvrageSections.*.Addresse' => 'nullable|string',
            'maitreOuvrageSections.*.Email' => 'nullable|email',
            'maitreOuvrageSections.*.RC' => 'nullable|string',
            'maitreOuvrageSections.*.ICE' => 'nullable|string',
            'maitreOuvrageSections.*.plan_comptable_id' => 'nullable|exists:plan_comptables,id',

            'foncierSections' => 'nullable|array',
            'foncierSections.*.StatutFancier' => 'nullable|string',
            'foncierSections.*.RegimeFancier' => 'nullable|string',
            'foncierSections.*.Num_ordre' => 'nullable|string',
            'foncierSections.*.G_Numero' => 'nullable|string',
            'foncierSections.*.Indice' => 'nullable|string',
            'foncierSections.*.Num_cahier' => 'nullable|string',
            'foncierSections.*.Num_Journal' => 'nullable|string',
            'foncierSections.*.NI_Numero' => 'nullable|string',
            'foncierSections.*.Region' => 'nullable|string',
            'foncierSections.*.Perfecture_Province' => 'nullable|string',
            'foncierSections.*.Commune' => 'nullable|string',
            'foncierSections.*.Adresse' => 'nullable|string',
            'designations' => 'nullable|array',
            'designations.*.label' => 'nullable|string',
            'designations.*.taux' => 'nullable|numeric',
            'designations.*.cout' => 'nullable|numeric',
            'designations.*.CoutAfterRabais' => 'nullable|numeric',

            'phase_suivis' => 'nullable|array',
            'phase_suivis.*.label' => 'nullable|string',
            'phase_suivis.*.taux' => 'nullable|numeric',
            'phase_suivis.*.cout' => 'nullable|numeric',
            'phase_suivis.*.sortie' => 'nullable|integer',
            'phase_suivis.*.total' => 'nullable|numeric',
            'phase_suivis.*.CoutAfterRabais' => 'nullable|numeric',

            'divers' => 'nullable|array',
            'divers.*.label' => 'nullable|string',
            'divers.*.valuediv' => 'nullable|numeric',
            'divers.*.CoutAfterRabais' => 'nullable|numeric',

            'conditions' => 'nullable|array',
            'conditions.*.label' => 'nullable|string',
            'conditions.*.Description' => 'nullable|string',
        ]);
    }

    public function getAllOffers()
    {
        return Offer::with([
            'maitreOuvrageSections',
            'foncierSections',
            'designations',
            'phaseSuivis',
            'divers',
            'conditions',
            'project'
        ])->orderBy('created_at', 'desc')->get();
    }

    public function getOfferById($id)
    {
        return Offer::with([
            'maitreOuvrageSections',
            'foncierSections',
            'designations',
            'phaseSuivis',
            'divers',
            'conditions'
        ])->findOrFail($id);
    }

    public function createOffer(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Calculate total devis
            $totaleDevis = $this->calculateTotalDevis($data);

            // Create the offer
            $offer = Offer::create([
                'prestation_type' => $data['PrestationType'],
                'ProjectCategory' => $data['ProjectCategory'],
                'ProjectSubCategory' => $data['ProjectSubCategory'],
                'x' => $data['X'],
                'y' => $data['Y'],
                'distance' => $data['distance'],
                'surface' => $data['Surface'],
                'project_title_prov' => $data['Project_Title_prov'],
                'description_projet' => $data['Description_projet'],
                'statutOffer' => 'En cours',
                'surface_prov' => $data['surface_prov'],
                'construction_cost_per_m2' => $data['construction_cost_per_m2'],
                'estimation_prov' => $data['Estimation_PROV'],
                'estimation_TVA' => $data['estimation_TVA'],
                'estimation_prov_TTC' => $data['estimation_prov_TTC'],
                'TVA' => $data['TVA'],
                'totaleDevisTTC' => $data['totaleDevisTTC'],
                'cout_prestation' => $data['cout_prestation'],
                'taux_prestation' => $data['taux_prestation'],
                'FraisDiverDisplayInDevis' => $data['FraisDiverDisplayInDevis'],
                'base_calcule_etude' => $data['baseCalculeEtude'],
                'honoraires_etude' => $data['Honoraires_etude'],
                'taux_honoraires_etude' => $data['Taux_honoraires_etude'],
                'totale_prov_etude' => $data['Totale_prov_etude'],
                'total_honoraire_etude' => $data['Total_honoraire_etude'],
                'base_calcule_suivi' => $data['baseCalculeSuivi'],
                'honoraires_suivis' => $data['Honoraires_suivis'],
                'taux_honoraires_suivis' => $data['Taux_honoraires_suivis'],
                'totale_prov_suivis' => $data['Totale_prov_suivis'],
                'total_honoraire_suivis' => $data['Total_honoraire_suivis'],
                'total_frais_divers' => $data['total_Frais_divers'],
                'rabais' => $data['Rabais'] ?? false,
                'taux_rabais' => $data['Taux_Rabais'] ?? 0,
                'total_rabais' => $data['Total_Rabais'] ?? 0,
                'delai_devis' => $data['Delai_devis'],
                'delai_prestation' => $data['Delai_Prestation'],
                'filename' => $data['filename'] ?? null,
                'offrelegalisee' => $data['offrelegalisee'] ?? null,
                'filepath' => $data['filepath'] ?? null,
                'totale_devis' => $totaleDevis,
            ]);

            // Create related data
            $this->createRelatedData($offer, $data);

            return $offer->load([
                'maitreOuvrageSections',
                'foncierSections',
                'designations',
                'phaseSuivis',
                'divers',
                'conditions'
            ]);
        });
    }

    public function updateOffer($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $offer = Offer::findOrFail($id);

            // Recalculate total devis
            $totaleDevis = $this->calculateTotalDevis($data);

            // Update the main offer
            $offer->update([
                'prestation_type' => $data['PrestationType'],
                'x' => $data['X'],
                'y' => $data['Y'],
                'distance' => $data['distance'],
                'surface' => $data['Surface'],
                'project_title_prov' => $data['Project_Title_prov'],
                'description_projet' => $data['Description_projet'],
                'surface_prov' => $data['surface_prov'],
                'construction_cost_per_m2' => $data['construction_cost_per_m2'],
                'estimation_prov' => $data['Estimation_PROV'],
                'TVA' => $data['TVA'],
                'taux_prestation' => $data['taux_prestation'],
                'cout_prestation' => $data['cout_prestation'],
                'estimation_TVA' => $data['estimation_TVA'],
                'estimation_prov_TTC' => $data['estimation_prov_TTC'],
                'base_calcule_etude' => $data['baseCalculeEtude'],
                'honoraires_etude' => $data['Honoraires_etude'],
                'taux_honoraires_etude' => $data['Taux_honoraires_etude'],
                'totale_prov_etude' => $data['Totale_prov_etude'],
                'total_honoraire_etude' => $data['Total_honoraire_etude'],
                'base_calcule_suivi' => $data['baseCalculeSuivi'],
                'honoraires_suivis' => $data['Honoraires_suivis'],
                'taux_honoraires_suivis' => $data['Taux_honoraires_suivis'],
                'totale_prov_suivis' => $data['Totale_prov_suivis'],
                'total_honoraire_suivis' => $data['Total_honoraire_suivis'],
                'total_frais_divers' => $data['total_Frais_divers'] ?? 0,
                'rabais' => $data['Rabais'] ?? false,
                'taux_rabais' => $data['Taux_Rabais'] ?? 0,
                'total_rabais' => $data['Total_Rabais'] ?? 0,
                'totale_devis' => $totaleDevis,
                'totaleDevisTTC' => $data['totaleDevisTTC'] ?? 0,
                'delai_devis' => $data['Delai_devis'],
                'delai_prestation' => $data['Delai_Prestation'],
            ]);

            // Delete existing related data
            $this->deleteRelatedData($offer);

            // Recreate related data
            $this->createRelatedData($offer, $data);

            return $offer->load([
                'maitreOuvrageSections',
                'foncierSections',
                'designations',
                'phaseSuivis',
                'divers',
                'conditions'
            ]);
        });
    }

    public function deleteOffer($id)
    {
        return DB::transaction(function () use ($id) {
            $offer = Offer::with([
                'maitreOuvrageSections',
                'foncierSections',
                'designations',
                'phaseSuivis',
                'divers',
                'conditions'
            ])->findOrFail($id);

            // Delete related data
            $this->deleteRelatedData($offer);

            // Delete the offer itself
            $offer->delete();

            return true;
        });
    }

    public function updateOfferPdf($id, $file)
    {
        $offer = Offer::findOrFail($id);

        $monthYear = date('m-Y');
        $filename = 'DV-' . $monthYear . '-00' . $offer->id . '.pdf';
        $directory = 'documents/Offers';
        $filepath = $directory . '/' . $filename;

        // Create directory if it doesn't exist
        if (!file_exists(public_path($directory))) {
            mkdir(public_path($directory), 0777, true);
        }

        // Save file
        $file->move(public_path($directory), $filename);

        // Update offer record
        $offer->filename = $filename;
        $offer->filepath = $filepath;
        $offer->save();

        return [
            'filename' => $filename,
            'filepath' => $filepath,
        ];
    }

    public function updateLegalizedPdf($id, $file)
    {
        $offer = Offer::findOrFail($id);

        $monthYear = date('m-Y');
        $filename = 'DV-LEGALISEE-' . $monthYear . '-00' . $offer->id . '.pdf';
        $directory = 'documents/Offers/Legalisee';
        $filepath = $directory . '/' . $filename;

        // Create directory if it doesn't exist
        if (!file_exists(public_path($directory))) {
            mkdir(public_path($directory), 0777, true);
        }

        // Save file
        $file->move(public_path($directory), $filename);

        // Update offer record
        $offer->offrelegalisee = $filename;
        $offer->IsOffreLegaliseImported = 1;
        $offer->dateImportationOffreLegalise = now();
        $offer->save();

        return [
            'offrelegalisee' => $filename,
            'filepath' => $filepath,
        ];
    }

    private function calculateTotalDevis(array $data): float
    {
        $totaleDevis = 0;

        // Sum designations
        foreach ($data['designations'] ?? [] as $designation) {
            $totaleDevis += $designation['cout'] ?? 0;
        }

        // Sum phase suivis
        foreach ($data['phase_suivis'] ?? [] as $phase) {
            $totaleDevis += $phase['total'] ?? 0;
        }

        // Sum divers
        foreach ($data['divers'] ?? [] as $diver) {
            $totaleDevis += $diver['valuediv'] ?? 0;
        }

        return $totaleDevis;
    }

  private function createRelatedData($offer, $data)
{
    // Maitre d'ouvrage sections - handle existing vs new
    $mosIds = [];
    
    // First, handle selected existing MOs (from dropdown)
    if (!empty($data['selectedMaitreOuvrageIds'])) {
        foreach ($data['selectedMaitreOuvrageIds'] as $moId) {
            // Check if this MO exists
            $existingMO = MaitreOuvrageSection::find($moId);
            if ($existingMO) {
                $mosIds[] = $existingMO->id;
            }
        }
    }
    
    // Then handle new MO sections (without ID)
    foreach ($data['maitreOuvrageSections'] ?? [] as $section) {
        // Only create new section if it doesn't have an ID
        if (empty($section['id'])) {
            $newSection = MaitreOuvrageSection::create([
                'statut_juridique' => $section['StatutJuridique'] ?? null,
                'maitre_ouvrage' => $section['MaitreOuvrage'] ?? null,
                'denomination' => $section['Denomination'] ?? null,
                'nom' => $section['Nom'] ?? null,
                'prenom' => $section['Prenom'] ?? null,
                'cin' => $section['CIN'] ?? null,
                'nationalite' => $section['nationalite'] ?? null,
                'tel' => $section['Tel'] ?? null,
                'Watsp' => $section['Watsp'] ?? null,
                'addresse' => $section['Addresse'] ?? null,
                'email' => $section['Email'] ?? null,
                'rc' => $section['RC'] ?? null,
                'ice' => $section['ICE'] ?? null,
                'plan_comptable_id' => $section['plan_comptable_id'] ?? null,
            ]);

            // Attach Tier if needed
            if (!empty($section['plan_comptable_id'])) {
                $this->attachTierToAccount($section['plan_comptable_id'], $newSection);
            }

            $mosIds[] = $newSection->id;
        } else {
            // This is an existing MO section from the form (should already be in selectedMaitreOuvrageIds)
            // But add it if it's not already there
            if (!in_array($section['id'], $mosIds)) {
                $mosIds[] = $section['id'];
            }
        }
    }

    // Attach all MOS to the offer (sync replaces previous relations)
    $offer->maitreOuvrageSections()->sync($mosIds);

 

        // Create foncier sections
        foreach ($data['foncierSections'] ?? [] as $section) {
            FoncierSection::create([
                'offer_id' => $offer->id,
                'statut_fancier' => $section['StatutFancier'] ?? null,
                'RegimeFancier' => $section['RegimeFancier'] ?? null,
                'Num_ordre' => $section['Num_ordre'] ?? null,
                'g_numero' => $section['G_Numero'] ?? null,
                'indice' => $section['Indice'] ?? null,
                'num_cahier' => $section['Num_cahier'] ?? null,
                'num_journal' => $section['Num_Journal'] ?? null,
                'ni_numero' => $section['NI_Numero'] ?? null,
                'region' => $section['Region'] ?? null,
                'perfecture_province' => $section['Perfecture_Province'] ?? null,
                'commune' => $section['Commune'] ?? null,
                'adresse' => $section['Adresse'] ?? null,
            ]);
        }

        // Create designations
        foreach ($data['designations'] ?? [] as $designation) {
            OfferDesignation::create([
                'offer_id' => $offer->id,
                'label' => $designation['label'] ?? null,
                'taux' => $designation['taux'] ?? null,
                'cout' => $designation['cout'] ?? null,
               'CoutAfterRabais' => $designation['CoutAfterRabais'] ?? null,

            ]);
        }

        // Create phase suivis
        foreach ($data['phase_suivis'] ?? [] as $phase) {
            OfferPhaseSuivi::create([
                'offer_id' => $offer->id,
                'label' => $phase['label'] ?? null,
                'sortie' => $phase['sortie'] ?? null,
                'taux' => $phase['taux'] ?? null,
                'cout' => $phase['cout'] ?? null,
                'total' => $phase['total'] ?? null,
                 'CoutAfterRabais' => $phase['CoutAfterRabais'] ?? null,
            ]);
        }

        // Create divers
        foreach ($data['divers'] ?? [] as $diver) {
            OfferDiver::create([
                'offer_id' => $offer->id,
                'label' => $diver['label'] ?? null,
                'valuediv' => $diver['valuediv'] ?? null,
                 'CoutAfterRabais' => $diver['CoutAfterRabais'] ?? null,

            ]);
        }

        // Create conditions
        foreach ($data['conditions'] ?? [] as $condition) {
            OfferConditions::create([
                'offer_id' => $offer->id,
                'label' => $condition['label'] ?? null,
                'Description' => $condition['Description'] ?? null,
            ]);
        }
    }

  private function deleteRelatedData($offer)
{
    // Only detach pivot for MOS, don't delete the sections themselves
    $offer->maitreOuvrageSections()->detach();

    // Other related models can still be deleted
    $offer->foncierSections()->delete();
    $offer->designations()->delete();
    $offer->phaseSuivis()->delete();
    $offer->divers()->delete();
    $offer->conditions()->delete();
}
    public function updateStatutOffer($id, $statut)
    {
        $offer = Offer::findOrFail($id);
        $offer->statutOffer = $statut;
        $offer->save();

        return $offer;
    }
private function attachTierToAccount($planComptableId, $entity)
{
    Tiers::create([
        'plan_comptable_id' => $planComptableId,
        'tierable_id' => $entity->id,
        'tierable_type' => get_class($entity), // MaitreOuvrageSection or Fournisseur
    ]);
}
public function getOfferStatistics()
    {
        return [
            'total_offers' => Offer::count(),
            'en_cours' => Offer::where('statutOffer', 'En cours')->count(),
            'annule' => Offer::where('statutOffer', 'Annulé')->count(),
            'realise' => Offer::where('statutOffer', 'Réalisé')->count(),
        ];
    }
}
