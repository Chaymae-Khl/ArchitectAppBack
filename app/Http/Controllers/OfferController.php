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
    { $validator = Validator::make($request->all(), [
        'PrestationType' => 'required|string',
        'X' => 'required|numeric',
        'Y' => 'required|numeric',
        'distance' => 'required|numeric',
        'Surface' => 'required|numeric',
        'Project_Title_prov' => 'required|string',
        'surface_prov' => 'required|numeric',
        'Estimation_PROV' => 'required|numeric',
        'Honoraires_Surface' => 'required|numeric',
        'Taux_Honoraires' => 'required|numeric',
        'baseCalcule' => 'required|in:estimation,surface',
        'Delai_devis' => 'required|integer',
        'Delai_Prestation' => 'required|integer',
        
        // Maitre d'ouvrage sections validation
        'maitreOuvrageSections' => 'required|array|min:1',
        'maitreOuvrageSections.*.StatutJuridique' => 'required|string',
        'maitreOuvrageSections.*.MaitreOuvrage' => 'required|string',
        'maitreOuvrageSections.*.Tel' => 'required|string',
        'maitreOuvrageSections.*.Addresse' => 'required|string',
        'maitreOuvrageSections.*.Email' => 'nullable|email',
        
        // Foncier sections validation
        'foncierSections' => 'required|array|min:1',
        'foncierSections.*.StatutFancier' => 'required|in:immatricule,requisition,non_immatricule',
        'foncierSections.*.Region' => 'required|string',
        'foncierSections.*.Perfecture_Province' => 'required|string',
        'foncierSections.*.Commune' => 'required|string',
        'foncierSections.*.Adresse' => 'required|string',
        
        // Conditional validation for foncier sections
        'foncierSections.*.G_Numero' => 'required_if:foncierSections.*.StatutFancier,immatricule,requisition',
        'foncierSections.*.Indice' => 'required_if:foncierSections.*.StatutFancier,immatricule,requisition',
        'foncierSections.*.Num_cahier' => 'required_if:foncierSections.*.StatutFancier,non_immatricule',
        'foncierSections.*.Num_Journal' => 'required_if:foncierSections.*.StatutFancier,non_immatricule',
        'foncierSections.*.NI_Numero' => 'required_if:foncierSections.*.StatutFancier,non_immatricule',
        
        // Other arrays
        'designations' => 'required|array|min:1',
        'designations.*.label' => 'required|string',
        'designations.*.taux' => 'required|numeric',
        'designations.*.cout' => 'required|numeric',
        'phase_suivis' => 'required|array|min:1',
        'phase_suivis.*.label' => 'required|string',
        'phase_suivis.*.sortie' => 'required|integer',
        'phase_suivis.*.cout' => 'required|numeric',
        'phase_suivis.*.total' => 'required|numeric',
        'divers' => 'required|array|min:1',
        'divers.*.label' => 'required|string',
        'divers.*.value' => 'required|numeric',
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
            'estimation_prov' => $request->Estimation_PROV,
            'honoraires_surface' => $request->Honoraires_Surface,
            'taux_honoraires' => $request->Taux_Honoraires,
            'base_calcule' => $request->baseCalcule,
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
                'statut_juridique' => $section['StatutJuridique'],
                'maitre_ouvrage' => $section['MaitreOuvrage'],
                'denomination' => $section['Denomination'] ?? null,
                'nom' => $section['Nom'] ?? null,
                'prenom' => $section['Prenom'] ?? null,
                'cin' => $section['CIN'] ?? null,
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
                'offer_id' => $offer->id,
                'statut_fancier' => $section['StatutFancier'],
                'g_numero' => $section['G_Numero'] ?? null,
                'indice' => $section['Indice'] ?? null,
                'num_cahier' => $section['Num_cahier'] ?? null,
                'num_journal' => $section['Num_Journal'] ?? null,
                'ni_numero' => $section['NI_Numero'] ?? null,
                'region' => $section['Region'],
                'perfecture_province' => $section['Perfecture_Province'],
                'commune' => $section['Commune'],
                'adresse' => $section['Adresse'],
            ]);
        }

        // Create designations
        foreach ($request->designations as $designation) {
            OfferDesignation::create([
                'offer_id' => $offer->id,
                'label' => $designation['label'],
                'taux' => $designation['taux'],
                'cout' => $designation['cout'],
            ]);
        }

        // Create phase suivis
        foreach ($request->phase_suivis as $phase) {
            OfferPhaseSuivi::create([
                'offer_id' => $offer->id,
                'label' => $phase['label'],
                'sortie' => $phase['sortie'],
                'cout' => $phase['cout'],
                'total' => $phase['total'],
            ]);
        }

        // Create divers
        foreach ($request->divers as $diver) {
            OfferDiver::create([
                'offer_id' => $offer->id,
                'label' => $diver['label'],
                'value' => $diver['value'],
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
