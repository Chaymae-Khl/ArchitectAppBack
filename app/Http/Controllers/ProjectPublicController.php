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
use App\Models\NoteHonoraire;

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
     public function GetAllNoteHonoraireByProject($uuid)
    {
        $project = Project::where('uuid', $uuid)->firstOrFail();
        return response()->json(['data' => $project->notesHonoraires()->orderBy('numero_note')->get()]);
    }
public function storeNoteHonoraire(Request $request, $uuid)
    {
        $project = Project::where('uuid', $uuid)->firstOrFail();

        // payload comes as a JSON string because we also send files (FormData)
        $data = json_decode($request->input('payload', '{}'), true) ?? [];

        $validator = Validator::make($data, [
            'base_calcul'                => 'required|in:estimation,adjudication',
            'montant_base_ht'            => 'required|numeric|min:0',
            'taux_honoraire'             => 'required|numeric|min:0',
            'montant_honoraire_base_ht'  => 'required|numeric|min:0',
            'tva_base'                   => 'required|numeric|min:0|max:100',
            'montant_honoraire_base_ttc' => 'required|numeric|min:0',
            'appliquer_ras_ir'           => 'boolean',
            'appliquer_ras_tva'          => 'boolean',
            'taux_ir'                    => 'nullable|numeric',
            'taux_tva'                   => 'required|numeric',
            'taux_ras_tva'               => 'nullable|numeric',
            'decomptes_provisoires'      => 'nullable|array',
            'decomptes_provisoires.*.numero'  => 'required|string',
            'decomptes_provisoires.*.montant' => 'required|numeric|min:0',
            'tableau_honoraires'         => 'required|array|min:1',
            'tableau_honoraires.*.code'  => 'required|string',
            'tableau_honoraires.*.section' => 'required|in:A,B',
            'tableau_honoraires.*.montant' => 'nullable|numeric',
            'tableau_honoraires.*.taux'    => 'nullable|numeric',
            'deja_percu_ht'              => 'nullable|numeric|min:0',
            'total_honoraires_ht'        => 'required|numeric',
            'total_ttc'                  => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $note = DB::transaction(function () use ($project, $data, $request) {
            // next note number for this project (locked to avoid duplicates)
            $numero = (int) NoteHonoraire::where('project_id', $project->id)
                ->lockForUpdate()->max('numero_note') + 1;

            // Store DP files and keep their paths inside the JSON
            $dps = collect($data['decomptes_provisoires'] ?? [])->map(function ($dp, $i) use ($request, $project, $numero) {
                $dir = "notes_honoraires/{$project->uuid}/note_{$numero}";
                $pdf = $request->file("dp_pdf_{$i}");
                $xls = $request->file("dp_excel_{$i}");

                return [
                    'numero'  => $dp['numero'],
                    'montant' => $dp['montant'],
                    'pdf'     => $pdf ? ['name' => $pdf->getClientOriginalName(), 'path' => $pdf->store($dir, 'public')] : null,
                    'excel'   => $xls ? ['name' => $xls->getClientOriginalName(), 'path' => $xls->store($dir, 'public')] : null,
                ];
            })->values()->all();

            return NoteHonoraire::create([
                'project_id'                 => $project->id,
                'numero_note'                => $numero,
                'base_calcul'                => $data['base_calcul'],
                'montant_base_ht'            => $data['montant_base_ht'],
                'taux_honoraire'             => $data['taux_honoraire'],
                'montant_honoraire_base_ht'  => $data['montant_honoraire_base_ht'],
                'tva_base'                   => $data['tva_base'],
                'montant_honoraire_base_ttc' => $data['montant_honoraire_base_ttc'],
                'appliquer_ras_ir'           => $data['appliquer_ras_ir'] ?? false,
                'appliquer_ras_tva'          => $data['appliquer_ras_tva'] ?? false,
                'taux_ir'                    => $data['taux_ir'] ?? null,
                'taux_tva'                   => $data['taux_tva'],
                'taux_ras_tva'               => $data['taux_ras_tva'] ?? null,
                'decomptes_provisoires'      => $dps,
                'tableau_honoraires'         => $data['tableau_honoraires'],
                'total_honoraires_ht'        => $data['total_honoraires_ht'],
                'montant_ir'                 => $data['montant_ir'] ?? 0,
                'honoraires_apres_ir'        => $data['honoraires_apres_ir'] ?? 0,
                'montant_tva'                => $data['montant_tva'] ?? 0,
                'montant_ras_tva'            => $data['montant_ras_tva'] ?? 0,
                'tva_nette_a_percevoir'      => $data['tva_nette_a_percevoir'] ?? 0,
                'deja_percu_ht'              => $data['deja_percu_ht'] ?? 0,
                'a_percevoir_ht'             => $data['a_percevoir_ht'] ?? 0,
                'total_ttc'                  => $data['total_ttc'],
            ]);
        });

        return response()->json(['message' => 'Note d\'honoraire enregistrée', 'data' => $note], 201);
    }
}