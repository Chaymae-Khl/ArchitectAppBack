<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfferRequest;
use App\Services\OfferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\OfferDesignation;
use App\Models\OfferDiver;
use App\Models\OfferConditions;

use App\Models\MaitreOuvrageSection;
use App\Models\FoncierSection;
use App\Models\OfferPhaseSuivi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class OfferController extends Controller
{

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'PrestationType' => 'nullable|string',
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
            // Phase Étude
            'baseCalculeEtude' => 'nullable',
            'Honoraires_etude' => 'nullable|numeric',
            'Taux_honoraires_etude' => 'nullable|numeric',
            'Totale_prov_etude' => 'nullable|numeric',
            'Total_honoraire_etude' => 'nullable|numeric',

            // Phase Suivi
            'baseCalculeSuivi' => 'nullable',
            'Honoraires_suivis' => 'nullable|numeric',
            'Taux_honoraires_suivis' => 'nullable|numeric',
            'Totale_prov_suivis' => 'nullable|numeric',
            'Total_honoraire_suivis' => 'nullable|numeric',

            // Frais divers
            'total_Frais_divers' => 'nullable|numeric',
            'Rabais' => 'nullable|boolean',
            'Taux_Rabais' => 'nullable|numeric',
            'Total_Rabais' => 'nullable|numeric',


            'Delai_devis' => 'nullable|integer',
            'Delai_Prestation' => 'nullable|integer',

            // Maitre d'ouvrage sections
            'maitreOuvrageSections' => 'nullable|array',
            'maitreOuvrageSections.*.StatutJuridique' => 'nullable|string',
            'maitreOuvrageSections.*.MaitreOuvrage' => 'nullable|string',
            'maitreOuvrageSections.*.Denomination' => 'nullable|string',
            'maitreOuvrageSections.*.Nom' => 'nullable|string',
            'maitreOuvrageSections.*.Prenom' => 'nullable|string',
            'maitreOuvrageSections.*.CIN' => 'nullable|string',
            'maitreOuvrageSections.*.nationalite' => 'nullable|string',
            'maitreOuvrageSections.*.Tel' => 'nullable|string',
            'maitreOuvrageSections.*.Addresse' => 'nullable|string',
            'maitreOuvrageSections.*.Email' => 'nullable|email',
            'maitreOuvrageSections.*.RC' => 'nullable|string',
            'maitreOuvrageSections.*.ICE' => 'nullable|string',

            // Foncier sections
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

            // Designations
            'designations' => 'nullable|array',
            'designations.*.label' => 'nullable|string',
            'designations.*.taux' => 'nullable|numeric',
            'designations.*.cout' => 'nullable|numeric',

            // Phase suivis
            'phase_suivis' => 'nullable|array',
            'phase_suivis.*.label' => 'nullable|string',
            'phase_suivis.*.taux' => 'nullable|numeric',
            'phase_suivis.*.cout' => 'nullable|numeric',
            'phase_suivis.*.sortie' => 'nullable|integer',
            'phase_suivis.*.total' => 'nullable|numeric',
            // Divers
            'divers' => 'nullable|array',
            'divers.*.label' => 'nullable|string',
            'divers.*.valuediv' => 'nullable|numeric',
            // Conditions
            'conditions' => 'nullable|array',
            'conditions.*.label' => 'nullable|string',
            'conditions.*.Description' => 'nullable|string',
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Calculate total devis
            $totaleDevis = 0;

            // Sum designations
            foreach ($request->designations as $designation) {
                $totaleDevis += $designation['cout'];
            }

            // Sum phase suivis
            foreach ($request->phase_suivis as $phase) {
                $totaleDevis += $phase['total'];
            }

            // Sum divers
            foreach ($request->divers as $diver) {
                $totaleDevis += $diver['valuediv'];
            }

            // Create the offer (without maitre d'ouvrage and foncier data)
            $offer = Offer::create([
                'prestation_type' => $request->PrestationType,
                'ProjectCategory' => $request->ProjectCategory,
                'ProjectSubCategory' => $request->ProjectSubCategory,
                'x' => $request->X,
                'y' => $request->Y,
                'distance' => $request->distance,
                'surface' => $request->Surface,
                'project_title_prov' => $request->Project_Title_prov,
                'description_projet' => $request->Description_projet,
                'surface_prov' => $request->surface_prov,
                'construction_cost_per_m2' => $request->construction_cost_per_m2,
                'estimation_prov' => $request->Estimation_PROV,
                'TVA' => $request->TVA,
                'totaleDevisTTC' => $request->totaleDevisTTC,
                'FraisDiverDisplayInDevis' => $request->FraisDiverDisplayInDevis,
                // Phase Étude
                'base_calcule_etude' => $request->baseCalculeEtude,
                'honoraires_etude' => $request->Honoraires_etude,
                'taux_honoraires_etude' => $request->Taux_honoraires_etude,
                'totale_prov_etude' => $request->Totale_prov_etude,
                'total_honoraire_etude' => $request->Total_honoraire_etude,

                // Phase Suivi
                'base_calcule_suivi' => $request->baseCalculeSuivi,
                'honoraires_suivis' => $request->Honoraires_suivis,
                'taux_honoraires_suivis' => $request->Taux_honoraires_suivis,
                'totale_prov_suivis' => $request->Totale_prov_suivis,
                'total_honoraire_suivis' => $request->Total_honoraire_suivis,
                // Frais divers
                'total_frais_divers' => $request->total_Frais_divers,
                'rabais' => $request->Rabais,
                'taux_rabais' => $request->Taux_Rabais,
                'total_rabais' => $request->Total_Rabais,

                'delai_devis' => $request->Delai_devis,
                'delai_prestation' => $request->Delai_Prestation,
                'filename' => $request->filename,
                'offrelegalisee' => $request->offrelegalisee ,
                'filepath' => $request->filepath,
                'totale_devis' => $totaleDevis,
            ]);

            // Create maitre d'ouvrage sections
            foreach ($request->maitreOuvrageSections as $section) {
                MaitreOuvrageSection::create([
                    'offer_id' => $offer->id,
                    'statut_juridique' => $section['StatutJuridique'] ?? null,
                    'maitre_ouvrage' => $section['MaitreOuvrage'] ?? null,
                    'denomination' => $section['Denomination'] ?? null,
                    'nom' => $section['Nom'] ?? null,
                    'prenom' => $section['Prenom'] ?? null,
                    'cin' => $section['CIN'] ?? null,
                    'nationalite' => $section['nationalite'],
                    'tel' => $section['Tel'],
                    'addresse' => $section['Addresse'],
                    'email' => $section['Email'] ?? null,
                    'rc' => $section['RC'] ?? null,
                    'ice' => $section['ICE'] ?? null,
                ]);
            }

            // Create foncier sections
            foreach ($request->foncierSections as $section) {
                FoncierSection::create([
                    'offer_id' => $offer->id ?? null,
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
            foreach ($request->designations as $designation) {
                OfferDesignation::create([
                    'offer_id' => $offer->id,
                    'label' => $designation['label'] ?? null,
                    'taux' => $designation['taux'] ?? null,
                    'cout' => $designation['cout'] ?? null,
                ]);
            }

            // Create phase suivis
            foreach ($request->phase_suivis as $phase) {
                OfferPhaseSuivi::create([
                    'offer_id' => $offer->id,
                    'label' => $phase['label'] ?? null,
                    'sortie' => $phase['sortie'] ?? null,
                    'taux' => $phase['taux'] ?? null,
                    'cout' => $phase['cout'] ?? null,
                    'total' => $phase['total'] ?? null,
                ]);
            }

            // Create divers
            foreach ($request->divers as $diver) {
                OfferDiver::create([
                    'offer_id' => $offer->id,
                    'label' => $diver['label'] ?? null,
                    'valuediv' => $diver['valuediv'] ?? null,
                ]);
            }
            // Create conditions    
            foreach ($request->conditions as $condition) {
                OfferConditions::create([
                    'offer_id' => $offer->id,
                    'label' => $condition['label'] ?? null,
                    'Description' => $condition['Description'] ?? null,
                ]);
            }
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Offer created successfully',
                'data' => $offer->load([
                    'maitreOuvrageSections',
                    'foncierSections',
                    'designations',
                    'phaseSuivis',
                    'divers'
                ])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create offer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        try {
            $offers = Offer::with([

                'maitreOuvrageSections',
                'foncierSections',
                'designations',
                'phaseSuivis',
                'divers',
                'conditions'


            ])
                ->orderBy('created_at', 'desc') // Orders by creation date, newest first
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $offers
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve offers',
                'error' => $e->getMessage()
            ], 500);
        }
    }

public function destroy($id)
{
    try {
        $offer = Offer::with([
            'maitreOuvrageSections',
            'foncierSections',
            'designations',
            'phaseSuivis',
            'divers',
            'conditions'
        ])->findOrFail($id);

        DB::beginTransaction();

        // Delete related data
        $offer->maitreOuvrageSections()->delete();
        $offer->foncierSections()->delete();
        $offer->designations()->delete();
        $offer->phaseSuivis()->delete();
        $offer->divers()->delete();
        $offer->conditions()->delete();

        // Delete the offer itself
        $offer->delete();

        DB::commit();

        return response()->json([
            'status' => 'success',
            'message' => 'Offer and related data deleted successfully'
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete offer',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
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

            // Phase Étude
            'baseCalculeEtude' => 'nullable',
            'Honoraires_etude' => 'nullable|numeric',
            'Taux_honoraires_etude' => 'nullable|numeric',
            'Totale_prov_etude' => 'nullable|numeric',
            'Total_honoraire_etude' => 'nullable|numeric',

            // Phase Suivi
            'baseCalculeSuivi' => 'nullable',
            'Honoraires_suivis' => 'nullable|numeric',
            'Taux_honoraires_suivis' => 'nullable|numeric',
            'Totale_prov_suivis' => 'nullable|numeric',
            'Total_honoraire_suivis' => 'nullable|numeric',

            // Frais divers
            'total_Frais_divers' => 'nullable|numeric',
            'Rabais' => 'nullable|boolean',
            'Taux_Rabais' => 'nullable|numeric',
            'Total_Rabais' => 'nullable|numeric',

            'Delai_devis' => 'nullable|integer',
            'Delai_Prestation' => 'nullable|integer',

            // Maitre d'ouvrage sections
            'maitreOuvrageSections' => 'nullable|array',
            'maitreOuvrageSections.*.StatutJuridique' => 'nullable|string',
            'maitreOuvrageSections.*.MaitreOuvrage' => 'nullable|string',
            'maitreOuvrageSections.*.Denomination' => 'nullable|string',
            'maitreOuvrageSections.*.Nom' => 'nullable|string',
            'maitreOuvrageSections.*.Prenom' => 'nullable|string',
            'maitreOuvrageSections.*.CIN' => 'nullable|string',
            'maitreOuvrageSections.*.nationalite' => 'nullable|string',
            'maitreOuvrageSections.*.Tel' => 'nullable|string',
            'maitreOuvrageSections.*.Addresse' => 'nullable|string',
            'maitreOuvrageSections.*.Email' => 'nullable|email',
            'maitreOuvrageSections.*.RC' => 'nullable|string',
            'maitreOuvrageSections.*.ICE' => 'nullable|string',

            // Foncier sections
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

            // Designations
            'designations' => 'nullable|array',
            'designations.*.label' => 'nullable|string',
            'designations.*.taux' => 'nullable|numeric',
            'designations.*.cout' => 'nullable|numeric',

            // Phase suivis
            'phase_suivis' => 'nullable|array',
            'phase_suivis.*.label' => 'nullable|string',
            'phase_suivis.*.taux' => 'nullable|numeric',
            'phase_suivis.*.cout' => 'nullable|numeric',
            'phase_suivis.*.sortie' => 'nullable|integer',
            'phase_suivis.*.total' => 'nullable|numeric',
            // Divers
            'divers' => 'nullable|array',
            'divers.*.label' => 'nullable|string',
            'divers.*.valuediv' => 'nullable|numeric',
            // Conditions
            'conditions' => 'nullable|array',
            'conditions.*.label' => 'nullable|string',
            'conditions.*.Description' => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        DB::beginTransaction();

        $offer = Offer::findOrFail($id);

        // Recalculate totale devis
        $totaleDevis = 0;

        foreach ($request->designations ?? [] as $designation) {
            $totaleDevis += $designation['cout'];
        }

        foreach ($request->phase_suivis ?? [] as $phase) {
            $totaleDevis += $phase['total'];
        }

        foreach ($request->divers ?? [] as $diver) {
            $totaleDevis += $diver['valuediv'];
        }

        // Update the main offer
        $offer->update([
            'prestation_type' => $request->PrestationType,
            'x' => $request->X,
            'y' => $request->Y,
            'distance' => $request->distance,
            'surface' => $request->Surface,
            'project_title_prov' => $request->Project_Title_prov,
            'description_projet' => $request->Description_projet,
            'surface_prov' => $request->surface_prov,
            'construction_cost_per_m2' => $request->construction_cost_per_m2,
            'estimation_prov' => $request->Estimation_PROV,
            'TVA' => $request->TVA,
            'base_calcule_etude' => $request->baseCalculeEtude,
            'honoraires_etude' => $request->Honoraires_etude,
            'taux_honoraires_etude' => $request->Taux_honoraires_etude,
            'totale_prov_etude' => $request->Totale_prov_etude,
            'total_honoraire_etude' => $request->Total_honoraire_etude,

            'base_calcule_suivi' => $request->baseCalculeSuivi,
            'honoraires_suivis' => $request->Honoraires_suivis,
            'taux_honoraires_suivis' => $request->Taux_honoraires_suivis,
            'totale_prov_suivis' => $request->Totale_prov_suivis,
            'total_honoraire_suivis' => $request->Total_honoraire_suivis,

           'total_frais_divers' => $request->total_Frais_divers ?? 0,
    'rabais' => $request->Rabais ?? false,
    'taux_rabais' => $request->Taux_Rabais ?? 0,
    'total_rabais' => $request->Total_Rabais ?? 0,
    'totale_devis' => $totaleDevis,
    'totaleDevisTTC' => $request->totaleDevisTTC ?? 0,

            'delai_devis' => $request->Delai_devis,
            'delai_prestation' => $request->Delai_Prestation,
        ]);

        // Delete existing related data
        $offer->maitreOuvrageSections()->delete();
        $offer->foncierSections()->delete();
        $offer->designations()->delete();
        $offer->phaseSuivis()->delete();
        $offer->divers()->delete();
        $offer->conditions()->delete();

        // Recreate related data
        foreach ($request->maitreOuvrageSections ?? [] as $section) {
            MaitreOuvrageSection::create([
                'offer_id' => $offer->id,
                'statut_juridique' => $section['StatutJuridique'] ?? null,
                'maitre_ouvrage' => $section['MaitreOuvrage'] ?? null,
                'denomination' => $section['Denomination'] ?? null,
                'nom' => $section['Nom'] ?? null,
                'prenom' => $section['Prenom'] ?? null,
                'cin' => $section['CIN'] ?? null,
                'nationalite' => $section['nationalite'],
                'tel' => $section['Tel'],
                'addresse' => $section['Addresse'],
                'email' => $section['Email'] ?? null,
                'rc' => $section['RC'] ?? null,
                'ice' => $section['ICE'] ?? null,
            ]);
        }

        foreach ($request->foncierSections ?? [] as $section) {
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

        foreach ($request->designations ?? [] as $designation) {
            OfferDesignation::create([
                'offer_id' => $offer->id,
                'label' => $designation['label'] ?? null,
                'taux' => $designation['taux'] ?? null,
                'cout' => $designation['cout'] ?? null,
            ]);
        }

        foreach ($request->phase_suivis ?? [] as $phase) {
            OfferPhaseSuivi::create([
                'offer_id' => $offer->id,
                'label' => $phase['label'] ?? null,
                'sortie' => $phase['sortie'] ?? null,
                'taux' => $phase['taux'] ?? null,
                'cout' => $phase['cout'] ?? null,
                'total' => $phase['total'] ?? null,
            ]);
        }

        foreach ($request->divers ?? [] as $diver) {
            OfferDiver::create([
                'offer_id' => $offer->id,
                'label' => $diver['label'] ?? null,
                'valuediv' => $diver['valuediv'] ?? null,
            ]);
        }

        foreach ($request->conditions ?? [] as $condition) {
            OfferConditions::create([
                'offer_id' => $offer->id,
                'label' => $condition['label'] ?? null,
                'Description' => $condition['Description'] ?? null,
            ]);
        }

        DB::commit();

        return response()->json([
            'status' => 'success',
            'message' => 'Offer updated successfully',
            'data' => $offer->load([
                'maitreOuvrageSections',
                'foncierSections',
                'designations',
                'phaseSuivis',
                'divers',
                'conditions'
            ])
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to update offer',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function updatePdf($id, Request $request)
{
    $offer = Offer::find($id);

    if (!$offer) {
        return response()->json([
            'status' => 'error',
            'message' => 'Offer not found'
        ], 404);
    }

    $validator = Validator::make($request->all(), [
        'pdf' => 'required|file|mimes:pdf|max:5120', // 5MB max
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $file = $request->file('pdf');
        $monthYear = date('m-Y');
        $filename = 'DV-' . $monthYear . '-00'. $offer->id . '.pdf';

        $directory = 'documents/Offers';
        $filepath = $directory . '/' . $filename;

        // Create directory if it doesn't exist
        if (!file_exists(public_path($directory))) {
            mkdir(public_path($directory), 0777, true);
        }

        // Save file to public/documents/Offers
        $file->move(public_path($directory), $filename);

        // Update offer record
        $offer->filename = $filename;
        $offer->filepath = $filepath;
        $offer->save();

        return response()->json([
            'status' => 'success',
            'message' => 'PDF uploaded successfully',
            'data' => [
                'filename' => $filename,
                'filepath' => $filepath,
            ]
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to upload PDF',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function updateOfferFileLegalisee($id, Request $request)
{
    $offer = Offer::find($id);

    if (!$offer) {
        return response()->json([
            'status' => 'error',
            'message' => 'Offer not found'
        ], 404);
    }

    $validator = Validator::make($request->all(), [
        'offrelegalisee' => 'required|file|mimes:pdf|max:5120', // 5MB max
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $file = $request->file('offrelegalisee');
        $monthYear = date('m-Y');
        $filename = 'DV-LEGALISEE-' . $monthYear . '-00' . $offer->id . '.pdf';

        $directory = 'documents/Offers/Legalisee';
        $filepath = $directory . '/' . $filename;

        // Create directory if it doesn't exist
        if (!file_exists(public_path($directory))) {
            mkdir(public_path($directory), 0777, true);
        }

        // Save file to public/documents/Offers/Legalisee
        $file->move(public_path($directory), $filename);

        // Update offer record
        $offer->offrelegalisee = $filename;
        $offer->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Legalized PDF uploaded successfully',
            'data' => [
                'offrelegalisee' => $filename,
                'filepath' => $filepath,
            ]
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to upload legalized PDF',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function downloadLegalizedPdf($id)
{
    $offer = Offer::find($id);

    if (!$offer || !$offer->offrelegalisee) {
        return response()->json([
            'status' => 'error',
            'message' => 'Legalized PDF not found'
        ], 404);
    }

    $filePath = public_path('documents/Offers/Legalisee/' . $offer->offrelegalisee);
    
    if (!file_exists($filePath)) {
        return response()->json([
            'status' => 'error',
            'message' => 'PDF file not found'
        ], 404);
    }

    return response()->download($filePath, $offer->offrelegalisee, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . $offer->offrelegalisee . '"'
    ]);
}
public function downloadPdf($id)
{
    $offer = Offer::find($id);

    if (!$offer) {
        return response()->json([
            'status' => 'error',
            'message' => 'Offer not found'
        ], 404);
    }

    // Check if the file exists
    $filePath = public_path($offer->filepath);
    
    if (!file_exists($filePath)) {
        return response()->json([
            'status' => 'error',
            'message' => 'PDF file not found'
        ], 404);
    }

    // Get the file name from the path if needed
    $fileName = basename($offer->filepath);

    // Return the file as a download response
    return response()->download($filePath, $fileName, [
        'Content-Type' => 'application/pdf',
    ]);
}

}
