<?php

namespace App\Http\Controllers;

use App\Models\CollaborationComment;
use App\Services\CollaborationAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

/**
 * Séparé de ProjectController volontairement (déjà ~3800 lignes).
 *
 *  ADMIN (auth:sanctum) : show, regenerate
 *  INVITÉ (public + throttle, protégé par code puis jeton X-Collaboration-Token) : verify, content, comment
 */
class CollaborationAccessController extends Controller
{
    private const TOKEN_HEADER = 'X-Collaboration-Token';
    private const INVALID_SESSION = 'Accès invalide ou expiré. Veuillez saisir un nouveau code.';

    public function __construct(private CollaborationAccessService $access)
    {
    }

    /* ======================================================================
     |  ADMIN
     * ====================================================================== */

    public function show(string $projectUuid): JsonResponse
    {
        $project = $this->access->findProjectByUuid($projectUuid);
        if (!$project) {
            return response()->json(['message' => 'Projet introuvable'], 404);
        }

        return response()->json([
            'data' => $this->access->describe($this->access->findCollaboration($project)),
        ]);
    }

    public function regenerate(Request $request, string $projectUuid): JsonResponse
    {
        $validated = $request->validate([
            'validity_hours' => 'required|integer|min:' . CollaborationAccessService::MIN_VALIDITY_HOURS
                . '|max:' . CollaborationAccessService::MAX_VALIDITY_HOURS,
        ]);

        $project = $this->access->findProjectByUuid($projectUuid);
        if (!$project) {
            return response()->json(['message' => 'Projet introuvable'], 404);
        }

        return response()->json([
            'message' => 'Nouveau code généré. L\'ancien code n\'est plus valide.',
            'data'    => $this->access->regenerate($project, (int) $validated['validity_hours']),
        ]);
    }

    /* ======================================================================
     |  INVITÉ
     * ====================================================================== */

    public function verify(Request $request, string $projectUuid): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20',
        ]);

        $project = $this->access->findProjectByUuid($projectUuid);
        $result  = $project ? $this->access->verify($project, $validated['code']) : null;

        if (!$result) {
            // Même réponse pour projet inconnu / code faux / code expiré.
            return response()->json(['message' => 'Code invalide ou expiré.'], 401);
        }

        return response()->json(['data' => $result]);
    }

    public function content(Request $request, string $projectUuid): JsonResponse
    {
        $project       = $this->access->findProjectByUuid($projectUuid);
        $collaboration = $project
            ? $this->access->resolveFromToken($project, $request->header(self::TOKEN_HEADER))
            : null;

        if (!$collaboration) {
            return response()->json(['message' => self::INVALID_SESSION], 401);
        }

        $project->loadMissing(['offer', 'offerPublic']);
        $collaboration->load([
            'comments' => fn ($q) => $q->orderBy('created_at'),
            'comments.user:id,name',
        ]);

        // Réponse minimale : on n'expose QUE ce que l'admin a choisi de partager.
        return response()->json([
            'data' => [
                'project' => [
                    'uuid'              => $project->uuid,
                    'Num_appel_offre'=>$project->offerPublic?->Num_appel_offre,
                    'ProjectCategory'  =>$project->offer?->ProjectCategory ?? $project->offerPublic?->ProjectCategory,
                    'ProjectSubCategory'  =>$project->offer?->ProjectSubCategory ?? $project->offerPublic?->ProjectCategory,
                    'mode_passation'  =>$project->offer?->mode_passation ?? $project->offerPublic?->ProjectCategory,
                    'prestation_type' =>$project->offer?->prestation_type ?? $project->offerPublic?->prestation_type,
                    'project_id_Format' => $project->project_id_Format,
                   
                    'Hauteur_Constru'=> $project->Hauteur_Constru,
                    'surface_plancher'=> $project->surface_plancher,
                    'surface_Utile'=> $project->surface_Utile,
                    'surface_batie'=> $project->surface_batie,
                    'cos'=> $project->cos,
                    'cus'=> $project->cus,
                    'Numero_Marche'=> $project->ProjectphaseEtude?->Numero_Marche,
                    'Montant_Marche'=> $project->ProjectphaseEtude?->Montant_Marche,


                    'title'             => $project->offer?->project_title_prov
                        ?? $project->offerPublic?->project_title_prov,
                    'description_projet'=> $project->offer?->description_projet
                        ?? $project->offerPublic?->description_projet,
                    'maitre_ouvrage_sections' => ($project->offer?->maitreOuvrageSections
                        ?? $project->offerPublic?->maitreOuvrageSections
                        ?? collect())
                        ->map(fn ($section) => [
                            'prenom' => $section->prenom,
                            'nom'    => $section->nom,
                        ])
                        ->values(),
                ],
                'collaboration' => [
                    'id'       => $collaboration->id,
                    'docs'     => $collaboration->Collaboration_Docs ?? [],
                    'comments' => $collaboration->comments,
                ],
                'expires_at' => $collaboration->access_code_expires_at->toIso8601String(),
            ],
        ]);
    }
public function comment(Request $request, string $projectUuid): JsonResponse
{
    $validated = $request->validate([
        'Comment' => 'required|string|max:2000',
    ]);

    $project = $this->access->findProjectByUuid($projectUuid);

    $collaboration = $project
        ? $this->access->resolveFromToken(
            $project,
            $request->header(self::TOKEN_HEADER)
        )
        : null;

    if (!$collaboration) {
        return response()->json([
            'message' => self::INVALID_SESSION
        ], 401);
    }

    $user = auth()->user();

    $comment = new CollaborationComment();
    $comment->collaboration_id = $collaboration->id;
    $comment->user_id          = $user?->id;
    $comment->author_name      = $user?->name ?? 'Utilisateur externe';
    $comment->Comment          = trim($validated['Comment']);
    $comment->save();

    return response()->json([
        'message' => 'Commentaire ajouté',
        'data'    => $comment->load('user:id,name'),
    ], 201);
}

/**
 * Upload collaboration documents.
 *
 * Protected by the collaboration token.
 * Saves physical files and their metadata in Collaboration_Docs JSON.
 */
public function uploadDocuments(Request $request, string $projectUuid): JsonResponse
{
    $validated = $request->validate([
        'category' => 'required|string|max:150',
        'files' => 'required|array|min:1|max:20',
        'files.*' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:20480',
    ]);

    $project = $this->access->findProjectByUuid($projectUuid);

    $collaboration = $project
        ? $this->access->resolveFromToken(
            $project,
            $request->header(self::TOKEN_HEADER)
        )
        : null;

    if (!$collaboration) {
        return response()->json([
            'message' => self::INVALID_SESSION
        ], 401);
    }

    $category = trim($validated['category']);

    // Physical directory for this project's collaboration documents.
    $categorySlug = Str::slug($category);

    $relativeDirectory = "documents/projects/{$project->uuid}/collaboration/{$categorySlug}";
    $absoluteDirectory = public_path($relativeDirectory);

    if (!File::exists($absoluteDirectory)) {
        File::makeDirectory($absoluteDirectory, 0755, true, true);
    }

    // Existing JSON documents.
    $documents = $collaboration->Collaboration_Docs ?? [];

    if (is_string($documents)) {
        $documents = json_decode($documents, true) ?? [];
    }

    if (!is_array($documents)) {
        $documents = [];
    }

    $uploadedDocuments = [];
    $storedPaths = [];

    try {

        foreach ($request->file('files', []) as $file) {

    if (!$file->isValid()) {
        throw new \RuntimeException(
            'Fichier invalide : ' . $file->getClientOriginalName()
        );
    }

    // IMPORTANT : récupérer les informations AVANT le déplacement.
    $originalName = $file->getClientOriginalName();
    $fileSize = $file->getSize();
    $mimeType = $file->getMimeType();
    $extension = strtolower($file->getClientOriginalExtension());
    $uploadedBy = Auth::user()->name;
    // Nom unique pour éviter les conflits.
    $filename = Str::uuid() . '.' . $extension;

    // Déplacer le fichier.
    $file->move($absoluteDirectory, $filename);

    $relativePath = "{$relativeDirectory}/{$filename}";

    $storedPaths[] = public_path($relativePath);

    $uploadedDocuments[] = [
        'name' => $originalName,
        'doc' => $relativePath,
        'uploadDate' => now()->toIso8601String(),
        'size' => $fileSize,
        'mimeType' => $mimeType,
        'uploadedBy'=>$uploadedBy
    ];
}

        if (empty($uploadedDocuments)) {
            return response()->json([
                'message' => 'Aucun fichier valide à enregistrer.'
            ], 422);
        }

        // Append documents to the correct category.
        $categoryFound = $this->appendDocumentsToCategory(
    $documents,
    $category,
    $uploadedDocuments
);

if (!$categoryFound) {
    $documents[] = [
        'name' => $category,
        'docs' => $uploadedDocuments,
    ];
}

        // Persist the complete JSON.
        $collaboration->Collaboration_Docs = $documents;
        $collaboration->save();

        // Return uploaded documents with accessible URLs.
        $responseDocuments = array_map(function ($document) {
            return [
                ...$document,
                'url' => asset($document['doc']),
            ];
        }, $uploadedDocuments);

        return response()->json([
            'status' => 'success',
            'message' => 'Documents téléversés avec succès.',
            'data' => [
                'category' => $category,
                'documents' => $responseDocuments,
            ]
        ], 201);

    } catch (\Throwable $e) {

        // Clean up files if saving the operation fails.
        foreach ($storedPaths as $path) {
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        Log::error('Collaboration document upload failed', [
            'project_uuid' => $projectUuid,
            'category' => $category,
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Impossible de téléverser les documents.',
        ], 500);
    }
}


/**
 * Append uploaded files to an existing category.
 * Supports nested categories such as PVs-BET.
 */

private function appendDocumentsToCategory(
    array &$categories,
    string $category,
    array $newDocuments
): bool {

    foreach ($categories as &$item) {

        if (($item['name'] ?? null) === $category) {

            $item['docs'] = array_merge(
                $item['docs'] ?? [],
                $newDocuments
            );

            unset($item);
            return true;
        }

        if (!empty($item['secondSubMenu']) &&
            is_array($item['secondSubMenu'])) {

            if ($this->appendDocumentsToCategory(
                $item['secondSubMenu'],
                $category,
                $newDocuments
            )) {
                unset($item);
                return true;
            }
        }
    }

    unset($item);

    return false;
}

/**
 * Check whether a category exists recursively.
 */
private function categoryExists(array $categories, string $category): bool
{
    foreach ($categories as $item) {

        if (($item['name'] ?? null) === $category) {
            return true;
        }

        if (!empty($item['secondSubMenu']) &&
            $this->categoryExists($item['secondSubMenu'], $category)) {
            return true;
        }
    }

    return false;
}

}
