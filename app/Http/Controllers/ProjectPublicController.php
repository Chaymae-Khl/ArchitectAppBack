<?php

namespace App\Http\Controllers;
use App\Services\ProjectService;
use App\Services\OfficeService;
use Illuminate\Http\JsonResponse;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use NumberToWords\NumberToWords;
use Dompdf\Dompdf;
use App\Models\AdminDocs;
use App\Models\ProjectphaseEtudeSubphase;
use App\Models\Project;
use App\Models\MO_Meeting;
use App\Models\ProjectphaseEtude;
use App\Models\Commision;
use App\Models\Autorisation;
use App\Models\ResponsableChantier;
use App\Models\Chantier;
use App\Models\AssuranceChantier;
use App\Models\TimingChantier;
use App\Models\ArretChantier;
use App\Models\MotifArret;
use App\Models\VisiteChantier;
use App\Models\FichiersComplementaire_Chantier;
use App\Models\PhotosChantier;
use App\Models\Collaboration;
use App\Models\phaseEtudesubphaseSeance;
use App\Models\CollaborationComment;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;




class ProjectPublicController extends Controller
{
  protected $service;
 
    public function __construct(ProjectService $service )
    {
        $this->service = $service;
      }


 public function store(Request $request)
{
    try {

        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Project
            |--------------------------------------------------------------------------
            */

            'offerPub_id' => [
                'required',
                'exists:offer_publics,id'
            ],

            'offer_id' => [
                'nullable',
                'exists:offers,id'
            ],

            'coordinates' => [
                'nullable'
            ],

            'surface_batie' => [
                'nullable',
                'numeric'
            ],

            'surface_plancher' => [
                'nullable',
                'numeric'
            ],

            'estimation_Project' => [
                'nullable',
                'numeric'
            ],

            'cos' => [
                'nullable',
                'numeric'
            ],

            'cus' => [
                'nullable',
                'numeric'
            ],

            'agent_Resp' => [
                'nullable'
            ],

            'agentBatiment' => [
                'nullable'
            ],

            'agentChentiers' => [
                'nullable'
            ],

            'intervenants' => [
                'sometimes',
                'array'
            ],

            'intervenants.*' => [
                'exists:_intervenants,id'
            ],
            'status' => [
                'nullable',
                'string',
                'in:En cours,Realisé,Annulé'
            ],

            /*
            |--------------------------------------------------------------------------
            | Extra Public Offer Information
            |--------------------------------------------------------------------------
            */

            'OfferPubExtraInfos' => [
                'required',
                'array'
            ],

            'OfferPubExtraInfos.Honoraires' => [
                'nullable',
                'numeric'
            ],

            'OfferPubExtraInfos.Montant_Honoraire_HT' => [
                'nullable',
                'numeric'
            ],

            'OfferPubExtraInfos.TVA_Honoraire' => [
                'nullable',
                'numeric'
            ],

            'OfferPubExtraInfos.Montant_Honoraire_TTC' => [
                'nullable',
                'numeric'
            ],

            'OfferPubExtraInfos.Montant_Adjudication_marche_TTC' => [
                'nullable',
                'numeric'
            ],

            'OfferPubExtraInfos.montant_Honoraires_Apres_AdjudicationTTC' => [
                'nullable',
                'numeric'
            ],

            'OfferPubExtraInfos.Travaux_DP' => [
                'nullable',
                'array'
            ],
        ]);

        $project = $this->service->createPublicProject($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Public project created successfully',
            'data' => $project
        ], 201);

    } catch (\Exception $e) {

        Log::error(
            'Failed to create public project',
            [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]
        );

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to create public project',
            'error' => $e->getMessage()
        ], 500);
    }
}

 public function index(): JsonResponse
    {
        try {
            $projects = $this->service->getAllProjectsPublics();

            return response()->json([
                'status' => 'success',
                'data' => $projects
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve projects',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}