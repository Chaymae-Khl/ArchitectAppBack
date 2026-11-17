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
use App\Models\OfferPubExtraInfos;
use Illuminate\Support\Facades\Storage;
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


  public function saveFacturationInfos(Request $request, $uuid)
{
    $project = Project::where('uuid', $uuid)->firstOrFail();

    $data = json_decode($request->input('payload', '{}'), true) ?? [];

    $validator = Validator::make($data, [
        // ... same rules as before
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $extra = DB::transaction(function () use ($project, $data, $request) {
        $extra = $project->OfferPubExtraInfos ?? new OfferPubExtraInfos();

        // FIX: read the same attribute you save
        $existing = collect($extra->DecompteProvisoire ?? [])->keyBy('numero');

       $dps = collect($data['DecompteProvisoire'] ?? [])
    ->map(function ($dp, $i) use ($request, $existing, $project) {
        $old       = $existing->get($dp['numero']);
        $pdfMeta   = $old['pdf']   ?? null;
        $excelMeta = $old['excel'] ?? null;

        foreach (['pdf' => &$pdfMeta, 'excel' => &$excelMeta] as $type => &$meta) {
            $key = "dp_{$type}_{$i}";

            if (!isset($_FILES[$key])) continue;          // nothing sent for this slot

            $file = $request->file($key);

            if (!$file || !$file->isValid()) {
                throw new \Exception(
                    "Upload du fichier {$type} échoué : " .
                    ($file ? $file->getErrorMessage() : 'fichier invalide (taille dépassée ?)')
                );
            }

            $path = $this->storeDecompteDocument($file, $project->uuid, $type, $meta['path'] ?? null);
            $meta = ['name' => $file->getClientOriginalName(), 'path' => $path];
        }
        unset($meta);

        return [
            'numero'  => $dp['numero'],
            'montant' => $dp['montant'],
            'pdf'     => $pdfMeta,
            'excel'   => $excelMeta,
        ];
    })->values();

        // delete files of DPs removed from the list
        $keptNumeros = $dps->pluck('numero');
        $existing->reject(fn ($old, $numero) => $keptNumeros->contains($numero))
            ->each(function ($old) {
                foreach (['pdf', 'excel'] as $k) {
                    if (!empty($old[$k]['path'])) {
                        $this->deleteDocumentIfExists($old[$k]['path']);
                    }
                }
            });

        $extra->fill([
            'Honoraires'                                => $data['Honoraires'] ?? null,
            'Montant_Honoraire_HT'                      => $data['Montant_Honoraire_HT'] ?? null,
            'TVA_Honoraire'                             => $data['TVA_Honoraire'] ?? null,
            'Montant_Honoraire_TTC'                     => $data['Montant_Honoraire_TTC'] ?? null,
            'Montant_Adjudication_marche_HT'            => $data['Montant_Adjudication_marche_HT'] ?? null,
            'Montant_Honoraire_Adjudication_marche'     => $data['Montant_Honoraire_Adjudication_marche'] ?? null,
            'TVA_Adjudication_marche'                   => $data['TVA_Adjudication_marche'] ?? null,
            'Montant_Honoraire_Adjudication_marche_TTC' => $data['Montant_Honoraire_Adjudication_marche_TTC'] ?? null,
            'DecompteProvisoire'                        => $dps->all(),
        ])->save();

        if (!$project->OfferPubExtraInfos_id) {
            $project->update(['OfferPubExtraInfos_id' => $extra->id]);
        }

        return $extra;
    });

    return response()->json(['message' => 'Informations de facturation enregistrées', 'data' => $extra]);
}

private function storeDecompteDocument(UploadedFile $file, $projectUuid, string $type, ?string $oldFilePath = null): string
{
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $folder      = $type === 'pdf' ? 'pdf' : 'excel';
    $destination = public_path("documents/projects/{$projectUuid}/Facturation/DecomptesProvisoires/{$folder}");

    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectUuid}/Facturation/DecomptesProvisoires/{$folder}/{$filename}";
}

private function deleteDocumentIfExists(?string $filePath): bool
{
    if ($filePath && File::exists(public_path($filePath))) {
        return File::delete(public_path($filePath));
    }
    return false;
}
public function storeNoteHonoraire(Request $request, $uuid)
{
    $project = Project::where('uuid', $uuid)->firstOrFail();

    $data = json_decode($request->input('payload', '{}'), true) ?? [];

    $validator = Validator::make($data, [
        'base_calcul'                => 'nullable|in:estimation,adjudication',
        'montant_base_ht'            => 'nullable|numeric|min:0',
        'taux_honoraire'             => 'nullable|numeric|min:0',
        'montant_honoraire_base_ht'  => 'nullable|numeric|min:0',
        'tva_base'                   => 'nullable|numeric|min:0|max:100',
        'montant_honoraire_base_ttc' => 'nullable|numeric|min:0',
        'appliquer_ras_ir'           => 'boolean',
        'appliquer_ras_tva'          => 'boolean',
        'taux_ir'                    => 'nullable|numeric',
        'taux_tva'                   => 'nullable|numeric',
        'taux_ras_tva'               => 'nullable|numeric',
        'DecompteProvisoire'                 => 'nullable|array',
        'DecompteProvisoire.*.numero'          => 'required_with:dp_utilise|string',
        'DecompteProvisoire.*.montant'         => 'required_with:DecompteProvisoire|numeric|min:0',
        'tableau_honoraires'         => 'nullable|array|min:1',
        'tableau_honoraires.*.code'  => 'nullable|string',
        'tableau_honoraires.*.section' => 'nullable|in:A,B',
        'tableau_honoraires.*.montant' => 'nullable|numeric',
        'tableau_honoraires.*.taux'    => 'nullable|numeric',
        'deja_percu_ht'              => 'nullable|numeric|min:0',
        'total_honoraires_ht'        => 'nullable|numeric',
        'total_ttc'                  => 'nullable|numeric',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $note = DB::transaction(function () use ($project, $data) {
        $numero = (int) NoteHonoraire::where('project_id', $project->id)
            ->lockForUpdate()->max('numero_note') + 1;

        // Keep only the DP used in the calculation, with a copy of its documents
        $dpUtilise = null;
if (!empty($data['decomptes_provisoires'])) {   // the frontend sends this key
    $last   = collect($data['decomptes_provisoires'])->last();
    $stored = collect(optional($project->OfferPubExtraInfos)->DecompteProvisoire ?? [])
        ->firstWhere('numero', $last['numero']);

    $copy = function ($meta) use ($project, $numero) {
        if (!$meta || empty($meta['path']) || !File::exists(public_path($meta['path']))) return null;

        $relDir = "documents/projects/{$project->uuid}/NotesHonoraires/note_{$numero}";
        $absDir = public_path($relDir);
        if (!File::exists($absDir)) {
            File::makeDirectory($absDir, 0755, true, true);
        }

        $filename = basename($meta['path']);
        File::copy(public_path($meta['path']), "{$absDir}/{$filename}");

        return ['name' => $meta['name'], 'path' => "{$relDir}/{$filename}"];
    };

    $dpUtilise = [
        'numero'  => $last['numero'],
        'montant' => $stored['montant'] ?? $last['montant'],
        'pdf'     => $copy($stored['pdf'] ?? null),
        'excel'   => $copy($stored['excel'] ?? null),
    ];
}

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
            'decomptes_provisoires'                 => $dpUtilise,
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
    public function nextNumeroNote($uuid)
{
    $project = Project::where('uuid', $uuid)->firstOrFail();

    $next = (int) NoteHonoraire::where('project_id', $project->id)->max('numero_note') + 1;

    return response()->json(['data' => ['next_numero' => $next]]);
}
}