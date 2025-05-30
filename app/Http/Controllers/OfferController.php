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
            'surface_prov' => 'nullable|numeric',
            'construction_cost_per_m2' => 'nullable|numeric',
            'Estimation_PROV' => 'nullable|numeric',

            // Phase Étude
            'baseCalculeEtude' => 'nullable|in:surface,estimation',
            'Honoraires_etude' => 'nullable|numeric',
            'Taux_honoraires_etude' => 'nullable|numeric',
            'Totale_prov_etude' => 'nullable|numeric',
            'Total_honoraire_etude' => 'nullable|numeric',

            // Phase Suivi
            'baseCalculeSuivi' => 'nullable|in:surface,estimation,NBRsortie',
            'Honoraires_suivis' => 'nullable|numeric',
            'Taux_honoraires_suivis' => 'nullable|numeric',
            'Totale_prov_suivis' => 'nullable|numeric',
            'Total_honoraire_suivis' => 'nullable|numeric',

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

            // Divers
            'divers' => 'nullable|array',
            'divers.*.label' => 'nullable|string',
            'divers.*.value' => 'nullable|numeric',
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
                $totaleDevis += $diver['value'];
            }

            // Create the offer (without maitre d'ouvrage and foncier data)
            $offer = Offer::create([
                'prestation_type' => $request->PrestationType,
                'x' => $request->X,
                'y' => $request->Y,
                'distance' => $request->distance,
                'surface' => $request->Surface,
                'project_title_prov' => $request->Project_Title_prov,
                'surface_prov' => $request->surface_prov,
                'construction_cost_per_m2' => $request->construction_cost_per_m2,
                'estimation_prov' => $request->Estimation_PROV,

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

                'delai_devis' => $request->Delai_devis,
                'delai_prestation' => $request->Delai_Prestation,
                'filename' => 'devis_' . time() . '.pdf',
                'filepath' => '/documents/devis_' . time() . '.pdf',
                'totale_devis' => $totaleDevis,
            ]);

            // Create maitre d'ouvrage sections
            foreach ($request->maitreOuvrageSections as $section) {
                MaitreOuvrageSection::create([
                    'offer_id' => $offer->id,
                    'statut_juridique' => $section['StatutJuridique']?? null,
                    'maitre_ouvrage' => $section['MaitreOuvrage']?? null,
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
                    'label' => $designation['label']?? null,
                    'taux' => $designation['taux']?? null,
                    'cout' => $designation['cout']?? null,
                ]);
            }

            // Create phase suivis
            foreach ($request->phase_suivis as $phase) {
                OfferPhaseSuivi::create([
                    'offer_id' => $offer->id,
                    'label' => $phase['label']?? null,
                    'sortie' => $phase['sortie']?? null,
                    'cout' => $phase['cout']?? null,
                    'total' => $phase['total']?? null,
                ]);
            }

            // Create divers
            foreach ($request->divers as $diver) {
                OfferDiver::create([
                    'offer_id' => $offer->id,
                    'label' => $diver['label']?? null,
                    'value' => $diver['value']?? null,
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
                'divers'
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



}
