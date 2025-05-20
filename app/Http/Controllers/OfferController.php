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
use App\Models\OfferPhaseSuivi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class OfferController extends Controller


{ public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'PrestationType' => 'required|string',
            'StatutJuridique' => 'required|string',
            'MaitreOuvrage' => 'required|string',
            'Tel' => 'required|string',
            'Addresse' => 'required|string',
            'Email' => 'nullable|email',
            'StatutFancier' => 'required|in:immatricule,requisition,non_immatricule',
            'Region' => 'required|string',
            'Perfecture_Province' => 'required|string',
            'Commune' => 'required|string',
            'Adresse' => 'required|string',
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
            'designations' => 'required|array',
            'designations.*.label' => 'required|string',
            'designations.*.taux' => 'required|numeric',
            'designations.*.cout' => 'required|numeric',
            'phase_suivis' => 'required|array',
            'phase_suivis.*.label' => 'required|string',
            'phase_suivis.*.sortie' => 'required|integer',
            'phase_suivis.*.cout' => 'required|numeric',
            'phase_suivis.*.total' => 'required|numeric',
            'divers' => 'required|array',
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

            // Create the offer
            $offer = Offer::create([
                'prestation_type' => $request->PrestationType,
                'statut_juridique' => $request->StatutJuridique,
                'maitre_ouvrage' => $request->MaitreOuvrage,
                'denomination' => $request->Denomination,
                'nom' => $request->Nom,
                'prenom' => $request->Prenom,
                'cin' => $request->CIN,
                'tel' => $request->Tel,
                'addresse' => $request->Addresse,
                'email' => $request->Email,
                'rc' => $request->RC,
                'ice' => $request->ICE,
                'statut_fancier' => $request->StatutFancier,
                'g_numero' => $request->G_Numero,
                'ni_numero' => $request->NI_Numero,
                'num_cahier' => $request->Num_cahier,
                'num_journal' => $request->Num_Journal,
                'indice' => $request->Indice,
                'region' => $request->Region,
                'perfecture_province' => $request->Perfecture_Province,
                'commune' => $request->Commune,
                'adresse' => $request->Adresse,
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
                'data' => $offer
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




    
}
