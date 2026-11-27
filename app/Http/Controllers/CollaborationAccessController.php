<?php

namespace App\Http\Controllers;

use App\Models\CollaborationComment;
use App\Services\CollaborationAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
}
