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
use App\Models\Facture;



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
        return response()->json(['data' => $project->notesHonoraires()->orderBy('created_at', 'desc')->get()]);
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

    // ==================================================
    // 1. VALIDATION
    // ==================================================

    $validator = Validator::make($data, [

        'base_calcul'                => 'nullable|in:estimation,adjudication',
        'montant_base_ht'            => 'nullable|numeric|min:0',
        'taux_honoraire'             => 'nullable|numeric|min:0',
        'montant_honoraire_base_ht'  => 'nullable|numeric|min:0',
        'tva_base'                   => 'nullable|numeric|min:0|max:100',
        'montant_honoraire_base_ttc' => 'nullable|numeric|min:0',

        'appliquer_ras_ir'           => 'nullable|boolean',
        'appliquer_ras_tva'          => 'nullable|boolean',

        'taux_ir'                    => 'nullable|numeric|min:0|max:100',
        'taux_tva'                   => 'nullable|numeric|min:0|max:100',
        'taux_ras_tva'               => 'nullable|numeric|min:0|max:100',

        'decomptes_provisoires'      => 'nullable|array',
        'decomptes_provisoires.*.numero'  => 'required|string',
        'decomptes_provisoires.*.montant' => 'required|numeric|min:0',

        'tableau_honoraires'         => 'nullable|array',
        'tableau_honoraires.*.code'  => 'nullable|string',
        'tableau_honoraires.*.section' => 'nullable|in:A,B',
        'tableau_honoraires.*.montant' => 'nullable|numeric',
        'tableau_honoraires.*.taux'    => 'nullable|numeric',

        'deja_percu_ht'              => 'nullable|numeric|min:0',
        'total_honoraires_ht'        => 'nullable|numeric|min:0',
        'montant_ir'                 => 'nullable|numeric|min:0',
        'honoraires_apres_ir'        => 'nullable|numeric|min:0',
        'montant_tva'                => 'nullable|numeric|min:0',
        'montant_ras_tva'            => 'nullable|numeric|min:0',
        'tva_nette_a_percevoir'      => 'nullable|numeric|min:0',
        'a_percevoir_ht'             => 'nullable|numeric|min:0',
        'total_ttc'                  => 'required|numeric|min:0',

    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422);
    }

    // ==================================================
    // 2. CREATE NOTE + FACTURE IN ONE TRANSACTION
    // ==================================================

    try {

        $result = DB::transaction(function () use ($project, $data) {

            // ------------------------------------------
            // GENERATE NOTE NUMBER
            // ------------------------------------------

            $numero = (int) NoteHonoraire::where(
                'project_id',
                $project->id
            )
                ->lockForUpdate()
                ->max('numero_note') + 1;


            // ------------------------------------------
            // GET LAST DP USED IN THE CALCULATION
            // AND COPY ITS DOCUMENTS
            // ------------------------------------------

            $dpUtilise = null;

            if (!empty($data['decomptes_provisoires'])) {

                $last = collect($data['decomptes_provisoires'])->last();

                $stored = collect(
                    optional($project->OfferPubExtraInfos)->DecompteProvisoire ?? []
                )->firstWhere('numero', $last['numero']);


                $copy = function ($meta) use ($project, $numero) {

                    if (
                        !$meta ||
                        empty($meta['path']) ||
                        !File::exists(public_path($meta['path']))
                    ) {
                        return null;
                    }

                    $relDir = "documents/projects/{$project->uuid}/NotesHonoraires/note_{$numero}";

                    $absDir = public_path($relDir);

                    if (!File::exists($absDir)) {
                        File::makeDirectory($absDir, 0755, true, true);
                    }

                    $filename = basename($meta['path']);

                    $destination = "{$absDir}/{$filename}";

                    File::copy(public_path($meta['path']), $destination);

                    return [
                        'name' => $meta['name'] ?? $filename,
                        'path' => "{$relDir}/{$filename}"
                    ];
                };


                $dpUtilise = [

                    'numero' => $last['numero'],

                    'montant' => $stored['montant'] ?? $last['montant'],

                    'pdf' => $copy($stored['pdf'] ?? null),

                    'excel' => $copy($stored['excel'] ?? null),

                ];
            }


            // ------------------------------------------
            // CREATE NOTE D'HONORAIRE
            // ------------------------------------------

            $note = NoteHonoraire::create([

                'project_id'                 => $project->id,

                'numero_note'                => $numero,

                'base_calcul'                => $data['base_calcul'] ?? null,

                'montant_base_ht'            => $data['montant_base_ht'] ?? 0,

                'taux_honoraire'             => $data['taux_honoraire'] ?? 0,

                'montant_honoraire_base_ht'  => $data['montant_honoraire_base_ht'] ?? 0,

                'tva_base'                   => $data['tva_base'] ?? 0,

                'montant_honoraire_base_ttc' => $data['montant_honoraire_base_ttc'] ?? 0,

                'appliquer_ras_ir'           => $data['appliquer_ras_ir'] ?? false,

                'appliquer_ras_tva'          => $data['appliquer_ras_tva'] ?? false,

                'taux_ir'                    => $data['taux_ir'] ?? null,

                'taux_tva'                   => $data['taux_tva'] ?? 0,

                'taux_ras_tva'               => $data['taux_ras_tva'] ?? null,

                'decomptes_provisoires'      => $dpUtilise,

                'tableau_honoraires'         => $data['tableau_honoraires'] ?? [],

                'total_honoraires_ht'        => $data['total_honoraires_ht'] ?? 0,

                'montant_ir'                 => $data['montant_ir'] ?? 0,

                'honoraires_apres_ir'        => $data['honoraires_apres_ir'] ?? 0,

                'montant_tva'                => $data['montant_tva'] ?? 0,

                'montant_ras_tva'            => $data['montant_ras_tva'] ?? 0,

                'tva_nette_a_percevoir'      => $data['tva_nette_a_percevoir'] ?? 0,

                'deja_percu_ht'              => $data['deja_percu_ht'] ?? 0,

                'a_percevoir_ht'             => $data['a_percevoir_ht'] ?? 0,

                'total_ttc'                  => $data['total_ttc'],

            ]);


            // ==================================================
            // 3. AUTOMATICALLY CREATE ASSOCIATED FACTURE
            // ==================================================

            $offerPublicId = $project->offerPub_id;

            if (!$offerPublicId) {
                throw new \RuntimeException(
                    'Aucune offre publique associée à ce projet.'
                );
            }

            // Amounts to invoice
            $montantHT = (float) $note->a_percevoir_ht;

            $montantTVA = (float) $note->tva_nette_a_percevoir;

            $montantTTC = $montantHT + $montantTVA;


            // Generate invoice number
            $numeroFacture = Facture::generateInvoiceNumber(
                'CB',
                null,
                $offerPublicId
            );


            // Create facture
            $facture = Facture::create([

                'numero_facture' => $numeroFacture,

                'OfferPublic_id' => $offerPublicId,

                'note_honoraire_id' => $note->id,

                'type_facture' => 'Facture note d\'honoraire',

                'montant_ht' => $montantHT,
                'taux_tva' => $note->taux_tva,
                'FactureFile'=> $note->noteHonoraireFile,
                'montant_tva' => $montantTVA,

                'montant_ttc' => $montantTTC,

                'reste_a_facturer' => $montantHT,

                'date_facturation' => now(),

                'statut' => 'en attente',

            ]);


            // ------------------------------------------
            // RETURN NOTE + FACTURE
            // ------------------------------------------

            return [
                'note' => $note,
                'facture' => $facture
            ];

        });


        // ==================================================
        // 4. SUCCESS RESPONSE
        // ==================================================

        return response()->json([

            'status' => 'success',

            'message' => 'Note d\'honoraire et facture créées avec succès',

            'data' => [

                'note' => $result['note'],

                'facture' => $result['facture'],

            ]

        ], 201);


    } catch (\Throwable $e) {

        Log::error('Failed to create note honoraire and facture', [

            'project_uuid' => $uuid,

            'error' => $e->getMessage(),

            'trace' => $e->getTraceAsString(),

        ]);

        return response()->json([

            'status' => 'error',

            'message' => 'Erreur lors de la création de la note d\'honoraire et de la facture.',

            'error' => config('app.debug') ? $e->getMessage() : null,

        ], 500);

    }
}

 public function uploadNoteHonorairePdf(Request $request, $uuid, $noteUuid)
{
    $project = Project::where('uuid', $uuid)->firstOrFail();

    $note = NoteHonoraire::where('uuid', $noteUuid)
        ->where('project_id', $project->id)
        ->firstOrFail();

    $validator = Validator::make($request->all(), [
        'note_pdf' => 'required|file|mimes:pdf|max:20480',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors(),
        ], 422);
    }

    $file = $request->file('note_pdf');

    if (!$file->isValid()) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Upload du PDF échoué : ' . $file->getErrorMessage(),
        ], 422);
    }

    // Same folder as the DP documents of this note
    $relDir = $this->noteDocumentsDir($project, $note);
    File::ensureDirectoryExists(public_path($relDir), 0755);

    // Name is built server-side (never trust the client file name on disk)
    $filename = "Note_Honoraires_N{$note->numero_note}_" . uniqid() . '.pdf';
    $file->move(public_path($relDir), $filename);
    $newPath = "{$relDir}/{$filename}";

    $oldPath = $note->noteHonoraireFile;

    try {
        $updatedNote = DB::transaction(function () use ($note, $newPath, $oldPath) {
            $note = NoteHonoraire::whereKey($note->id)->lockForUpdate()->firstOrFail();

            $note->update(['noteHonoraireFile' => $newPath]);

            // Sync the facture only if it still uses the note PDF (or none),
            // so a file uploaded manually on the facture is never overwritten.
            Facture::where('note_honoraire_id', $note->id)
                ->where(function ($q) use ($oldPath) {
                    $q->whereNull('FactureFile');
                    if ($oldPath) {
                        $q->orWhere('FactureFile', $oldPath);
                    }
                })
                ->update(['FactureFile' => $newPath]);

            return $note->fresh();
        });
    } catch (\Throwable $e) {
        // DB rolled back: remove the file we just wrote
        $this->deleteNoteDocument($newPath, $project);

        Log::error('Failed to store note honoraire PDF', [
            'project_uuid' => $uuid,
            'note_uuid'    => $noteUuid,
            'error'        => $e->getMessage(),
        ]);

        return response()->json([
            'status'  => 'error',
            'message' => 'Erreur lors de l\'enregistrement du PDF de la note.',
            'error'   => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }

    // Committed: the previous PDF can be removed
    // (deleteNoteDocument only deletes inside NotesHonoraires/ of this project)
    if ($oldPath && $oldPath !== $newPath) {
        $this->deleteNoteDocument($oldPath, $project);
    }

    return response()->json([
        'status'  => 'success',
        'message' => 'PDF de la note enregistré',
        'data'    => [
            'noteHonoraireFile' => $updatedNote->noteHonoraireFile,
            'url'               => asset($updatedNote->noteHonoraireFile),
            'note'              => $updatedNote,
        ],
    ]);
}

public function updateNoteHonoraire(Request $request, $uuid, $noteUuid)
{
    $project = Project::where('uuid', $uuid)->firstOrFail();

    $note = NoteHonoraire::where('uuid', $noteUuid)
        ->where('project_id', $project->id)
        ->firstOrFail(); 
    $rawPayload = $request->input('payload');

    if (!is_string($rawPayload) || trim($rawPayload) === '') {
        Log::warning('updateNoteHonoraire: empty payload', [
            'note_uuid'    => $noteUuid,
            'real_method'  => $request->getRealMethod(),
            'content_type' => $request->header('Content-Type'),
        ]);

        return response()->json([
            'status'  => 'error',
            'message' => 'Données de la note manquantes. La requête doit être envoyée en POST (multipart) avec _method=PUT.',
        ], 422);
    }

    $data = json_decode($rawPayload, true);

    if (!is_array($data)) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Format des données de la note invalide.',
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Validation (required fields are really required on update)
    |--------------------------------------------------------------------------
    */
    $validator = Validator::make($data, [
        'base_calcul'                => 'required|in:estimation,adjudication',
        'montant_base_ht'            => 'required|numeric|min:0',
        'taux_honoraire'             => 'required|numeric|min:0',
        'montant_honoraire_base_ht'  => 'nullable|numeric|min:0',
        'tva_base'                   => 'nullable|numeric|min:0|max:100',
        'montant_honoraire_base_ttc' => 'nullable|numeric|min:0',

        'appliquer_ras_ir'           => 'nullable|boolean',
        'appliquer_ras_tva'          => 'nullable|boolean',

        'taux_ir'                    => 'nullable|numeric|min:0|max:100',
        'taux_tva'                   => 'nullable|numeric|min:0|max:100',
        'taux_ras_tva'               => 'nullable|numeric|min:0|max:100',

        'decomptes_provisoires'           => 'nullable|array',
        'decomptes_provisoires.*.numero'  => 'required|string|max:50',
        'decomptes_provisoires.*.montant' => 'required|numeric|min:0',

        'tableau_honoraires'           => 'required|array|min:1',
        'tableau_honoraires.*.code'    => 'required|string|max:20',
        'tableau_honoraires.*.section' => 'required|in:A,B',
        'tableau_honoraires.*.montant' => 'nullable|numeric',
        'tableau_honoraires.*.taux'    => 'nullable|numeric|min:0|max:100',

        'total_honoraires_ht'   => 'required|numeric',
        'montant_ir'            => 'nullable|numeric|min:0',
        'honoraires_apres_ir'   => 'nullable|numeric',
        'montant_tva'           => 'required|numeric|min:0',
        'montant_ras_tva'       => 'nullable|numeric|min:0',
        'tva_nette_a_percevoir' => 'nullable|numeric',
        'deja_percu_ht'         => 'nullable|numeric|min:0',
        'a_percevoir_ht'        => 'required|numeric|min:0',
        'total_ttc'             => 'required|numeric|min:0',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors(),
        ], 422);
    }

    $dps       = array_values($data['decomptes_provisoires'] ?? []);
    $lastIndex = count($dps) - 1;

    // Only the DP used in the calculation (the last one) is attached to the note,
    // so only its files (dp_pdf_{last} / dp_excel_{last}) are accepted.
    if ($lastIndex >= 0) {
        $fileValidator = Validator::make($request->allFiles(), [
            "dp_pdf_{$lastIndex}"   => 'nullable|file|mimes:pdf|max:20480',
            "dp_excel_{$lastIndex}" => 'nullable|file|mimes:xls,xlsx|max:20480',
        ]);

        if ($fileValidator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $fileValidator->errors(),
            ], 422);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Update inside a transaction
    |--------------------------------------------------------------------------
    | Files cannot be rolled back by MySQL, so we track them:
    |  - $newFiles      : written during this request -> deleted if it fails
    |  - $obsoleteFiles : old note files no longer used -> deleted after commit
    */
    $newFiles      = [];
    $obsoleteFiles = [];

    try {
        $updatedNote = DB::transaction(function () use (
            $request, $project, $note, $data, $dps, $lastIndex, &$newFiles, &$obsoleteFiles
        ) {
            $note = NoteHonoraire::whereKey($note->id)->lockForUpdate()->firstOrFail();

            $oldDP     = is_array($note->decomptes_provisoires) ? $note->decomptes_provisoires : null;
            $dpUtilise = null;

            if ($lastIndex >= 0) {
                $last = $dps[$lastIndex];

                $sameDp = $oldDP
                    && isset($oldDP['numero'])
                    && (string) $oldDP['numero'] === (string) $last['numero'];

                if ($sameDp) {
                    // Same DP: keep the documents already attached to the note
                    $dpUtilise = [
                        'numero'  => (string) $last['numero'],
                        'montant' => $last['montant'],
                        'pdf'     => $oldDP['pdf'] ?? null,
                        'excel'   => $oldDP['excel'] ?? null,
                    ];
                } else {
                    // Other DP: copy its documents from the project billing data
                    $stored = collect(optional($project->OfferPubExtraInfos)->DecompteProvisoire ?? [])
                        ->first(fn ($dp) => (string) ($dp['numero'] ?? '') === (string) $last['numero']);

                    $dpUtilise = [
                        'numero'  => (string) $last['numero'],
                        // The amount used by the calculation sent by the frontend
                        'montant' => $last['montant'],
                        'pdf'     => $this->copyDocumentToNote($stored['pdf'] ?? null, $project, $note, $newFiles),
                        'excel'   => $this->copyDocumentToNote($stored['excel'] ?? null, $project, $note, $newFiles),
                    ];
                }

                // Files uploaded from the edit screen replace the attached ones
                foreach (['pdf', 'excel'] as $type) {
                    $file = $request->file("dp_{$type}_{$lastIndex}");

                    if (!$file) {
                        continue;
                    }

                    if (!$file->isValid()) {
                        throw new \RuntimeException("Upload du fichier {$type} échoué : " . $file->getErrorMessage());
                    }

                    $path       = $this->storeNoteDocument($file, $project, $note);
                    $newFiles[] = $path;

                    $dpUtilise[$type] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                    ];
                }
            }

            // Old note documents that are not used anymore
            foreach (['pdf', 'excel'] as $type) {
                $oldPath = $oldDP[$type]['path'] ?? null;
                $newPath = $dpUtilise[$type]['path'] ?? null;

                if ($oldPath && $oldPath !== $newPath) {
                    $obsoleteFiles[] = $oldPath;
                }
            }

            // project_id and numero_note are never changed
            $note->fill([
                'base_calcul'                => $data['base_calcul'],
                'montant_base_ht'            => $data['montant_base_ht'],
                'taux_honoraire'             => $data['taux_honoraire'],
                'montant_honoraire_base_ht'  => $data['montant_honoraire_base_ht'] ?? $note->montant_honoraire_base_ht,
                'tva_base'                   => $data['tva_base'] ?? $note->tva_base,
                'montant_honoraire_base_ttc' => $data['montant_honoraire_base_ttc'] ?? $note->montant_honoraire_base_ttc,

                'appliquer_ras_ir'           => (bool) ($data['appliquer_ras_ir'] ?? false),
                'appliquer_ras_tva'          => (bool) ($data['appliquer_ras_tva'] ?? false),

                'taux_ir'                    => $data['taux_ir'] ?? $note->taux_ir,
                'taux_tva'                   => $data['taux_tva'] ?? $note->taux_tva,
                'taux_ras_tva'               => $data['taux_ras_tva'] ?? $note->taux_ras_tva,

                'decomptes_provisoires'      => $dpUtilise,
                'tableau_honoraires'         => $data['tableau_honoraires'],

                'total_honoraires_ht'        => $data['total_honoraires_ht'],
                'montant_ir'                 => $data['montant_ir'] ?? 0,
                'honoraires_apres_ir'        => $data['honoraires_apres_ir'] ?? $data['total_honoraires_ht'],
                'montant_tva'                => $data['montant_tva'],
                'montant_ras_tva'            => $data['montant_ras_tva'] ?? 0,
                'tva_nette_a_percevoir'      => $data['tva_nette_a_percevoir'] ?? $data['montant_tva'],
                'deja_percu_ht'              => $data['deja_percu_ht'] ?? 0,
                'a_percevoir_ht'             => $data['a_percevoir_ht'],
                'total_ttc'                  => $data['total_ttc'],
            ]);

            $note->save();

            return $note->fresh();
        });

        // Committed: the old files can be removed safely
        foreach (array_unique($obsoleteFiles) as $path) {
            $this->deleteNoteDocument($path, $project);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Note d\'honoraire modifiée avec succès',
            'data'    => $updatedNote,
        ], 200);

    } catch (\Throwable $e) {

        // Rolled back: remove the files written during this request
        foreach ($newFiles as $path) {
            $this->deleteNoteDocument($path, $project);
        }

        Log::error('Failed to update note honoraire', [
            'project_uuid' => $uuid,
            'note_uuid'    => $noteUuid,
            'error'        => $e->getMessage(),
            'trace'        => $e->getTraceAsString(),
        ]);

        return response()->json([
            'status'  => 'error',
            'message' => 'Erreur lors de la modification de la note d\'honoraire',
            // Do not expose SQL details in production
            'error'   => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

/*
|--------------------------------------------------------------------------
| Helpers for the documents attached to a note
|--------------------------------------------------------------------------
*/

private function noteDocumentsDir(Project $project, NoteHonoraire $note): string
{
    return "documents/projects/{$project->uuid}/NotesHonoraires/note_{$note->numero_note}";
}

/** Copies a project DP document into the note folder (same naming as storeNoteHonoraire). */
private function copyDocumentToNote(?array $meta, Project $project, NoteHonoraire $note, array &$newFiles): ?array
{
    if (!$meta || empty($meta['path']) || !File::exists(public_path($meta['path']))) {
        return null;
    }

    $relDir = $this->noteDocumentsDir($project, $note);
    File::ensureDirectoryExists(public_path($relDir), 0755);

    $filename = basename($meta['path']);
    $relPath  = "{$relDir}/{$filename}";

    if (!File::exists(public_path($relPath))) {
        File::copy(public_path($meta['path']), public_path($relPath));
        $newFiles[] = $relPath;
    }

    return [
        'name' => $meta['name'] ?? $filename,
        'path' => $relPath,
    ];
}

/** Stores a file uploaded from the edit screen directly in the note folder. */
private function storeNoteDocument(UploadedFile $file, Project $project, NoteHonoraire $note): string
{
    $relDir = $this->noteDocumentsDir($project, $note);
    File::ensureDirectoryExists(public_path($relDir), 0755);

    // Keep the original name for display only; sanitize the name on disk
    $safeName = preg_replace('/[^A-Za-z0-9._ -]/', '_', basename($file->getClientOriginalName()));
    $filename = uniqid() . '_' . $safeName;

    $file->move(public_path($relDir), $filename);

    return "{$relDir}/{$filename}";
}

/** Deletes a file ONLY if it belongs to this project's notes folder (never project-level DP files). */
private function deleteNoteDocument(?string $path, Project $project): void
{
    $prefix = "documents/projects/{$project->uuid}/NotesHonoraires/";

    if (!$path || !str_starts_with($path, $prefix) || str_contains($path, '..')) {
        return;
    }

    $this->deleteDocumentIfExists($path);
}


    public function nextNumeroNote($uuid)
{
      $project = Project::where('uuid', $uuid)->firstOrFail();

    $previousNote = NoteHonoraire::where('project_id', $project->id)
        ->orderByDesc('numero_note')
        ->first();

    $nextNumero = ((int) NoteHonoraire::where('project_id', $project->id)
        ->max('numero_note')) + 1;

    return response()->json([
        'status' => 'success',
        'data' => [
            'next_numero' => $nextNumero,

            // HT amount of the previous note
            'previous_note_ht' => $previousNote
                ? (float) $previousNote->total_honoraires_ht
                : 0,
        ]
    ]);
}


public function uploadPublicProjectArchitectContract(Request $request, $projectUuid)
{
    try {
        $project = Project::where('uuid', $projectUuid)->first();
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found',
            ], 404);
        }

        // Validate file
        $validator = Validator::make($request->all(), [
            'Architectcontractfilepath' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480', // 20MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $file = $request->file('Architectcontractfilepath');

        // Store file using the dedicated method
        $path = $this->storePublicProjectArchitectContractDocument(
            $file, 
            $project->uuid, // Using the actual project ID instead of UUID
            $project->Architectcontractfilepath // Pass old file path for cleanup
        );

        // Update project
        $project->update([
            'Architectcontractfilepath' => $path, 
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'PublicProjectArchitectContract uploaded successfully',
            'data' => [
                'file_path' => asset($path), // Using asset() for public path
                'file_name' => $file->getClientOriginalName(), 
            ],
        ]);

    } catch (\Exception $e) {
        Log::error('Error uploading PublicProjectArchitectContract: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Upload failed: ' . $e->getMessage(),
        ], 500);
    }
}

private function storePublicProjectArchitectContractDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/contracts");
    
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = 'contrat_signe_' . uniqid() . '.' . $file->getClientOriginalExtension();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/contracts/{$filename}";
}


}