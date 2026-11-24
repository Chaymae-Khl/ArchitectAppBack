<?php

namespace App\Services;

use App\Models\Collaboration;
use App\Models\Project;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

/**
 * Gestion du code d'accès expirable de la page de collaboration.
 *
 * Principe :
 *  - l'admin génère un code (8 caractères, alphabet sans caractères ambigus) avec une durée de validité ;
 *  - le collaborateur saisit le code → on lui remet un jeton chiffré (collaboration id + version du code) ;
 *  - chaque appel invité vérifie le jeton : version identique ET code non expiré ;
 *  - régénérer le code incrémente la version → tous les accès précédents sont révoqués immédiatement.
 */
class CollaborationAccessService
{
    /** Sans O/0, I/1 pour éviter les erreurs de saisie. 32^8 ≈ 1,1e12 combinaisons. */
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    private const CODE_LENGTH = 8;

    public const MIN_VALIDITY_HOURS = 1;
    public const MAX_VALIDITY_HOURS = 720; // 30 jours

    public function findProjectByUuid(string $uuid): ?Project
    {
        return Project::where('uuid', $uuid)->first();
    }

    public function findCollaboration(Project $project): ?Collaboration
    {
        return Collaboration::where('project_id', $project->id)->first();
    }

    /**
     * Génère (ou régénère) le code. L'ancien code et tous les accès ouverts avec lui deviennent invalides.
     */
    public function regenerate(Project $project, int $validityHours): array
    {
        $validityHours = max(self::MIN_VALIDITY_HOURS, min(self::MAX_VALIDITY_HOURS, $validityHours));

        $collaboration = DB::transaction(function () use ($project, $validityHours) {
            $collaboration = Collaboration::where('project_id', $project->id)->lockForUpdate()->first()
                ?? Collaboration::create(['project_id' => $project->id]);

            $collaboration->forceFill([
                'access_code'            => $this->generateCode(),
                'access_code_expires_at' => now()->addHours($validityHours),
                'access_code_version'    => (int) $collaboration->access_code_version + 1,
            ])->save();

            return $collaboration;
        });

        return $this->describe($collaboration);
    }

    /**
     * Informations du code pour l'admin (le code en clair n'est renvoyé que par l'endpoint admin).
     */
    public function describe(?Collaboration $collaboration): array
    {
        $code      = $collaboration?->access_code;
        $expiresAt = $collaboration?->access_code_expires_at;

        return [
            'has_code'   => (bool) $code,
            'code'       => $code ? $this->format($code) : null,
            'expires_at' => $expiresAt?->toIso8601String(),
            'is_expired' => $code ? !$this->isCodeActive($collaboration) : false,
        ];
    }

    /**
     * Vérifie le code saisi. Renvoie null pour tout échec (message unique côté API : pas d'oracle).
     */
    public function verify(Project $project, string $input): ?array
    {
        $collaboration = $this->findCollaboration($project);

        if (!$collaboration || !$this->isCodeActive($collaboration)) {
            return null;
        }

        if (!hash_equals((string) $collaboration->access_code, $this->normalize($input))) {
            return null;
        }

        $token = Crypt::encryptString(json_encode([
            'cid' => $collaboration->id,
            'v'   => (int) $collaboration->access_code_version,
        ]));

        return [
            'token'      => $token,
            'expires_at' => $collaboration->access_code_expires_at->toIso8601String(),
        ];
    }

    /**
     * Résout la collaboration à partir du jeton invité. Null si jeton absent, falsifié, révoqué ou expiré.
     */
    public function resolveFromToken(Project $project, ?string $token): ?Collaboration
    {
        if (!$token) {
            return null;
        }

        try {
            $payload = json_decode(Crypt::decryptString($token), true);
        } catch (DecryptException) {
            return null;
        }

        if (!is_array($payload)) {
            return null;
        }

        $collaboration = $this->findCollaboration($project);

        if (
            !$collaboration
            || (int) ($payload['cid'] ?? 0) !== (int) $collaboration->id
            || (int) ($payload['v'] ?? -1) !== (int) $collaboration->access_code_version
            || !$this->isCodeActive($collaboration)
        ) {
            return null;
        }

        return $collaboration;
    }

    private function isCodeActive(Collaboration $collaboration): bool
    {
        return !empty($collaboration->access_code)
            && $collaboration->access_code_expires_at !== null
            && $collaboration->access_code_expires_at->isFuture();
    }

    private function generateCode(): string
    {
        $max  = strlen(self::ALPHABET) - 1;
        $code = '';

        for ($i = 0; $i < self::CODE_LENGTH; $i++) {
            $code .= self::ALPHABET[random_int(0, $max)];
        }

        return $code;
    }

    /** "abcd-efgh " → "ABCDEFGH" */
    private function normalize(string $input): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $input));
    }

    /** "ABCDEFGH" → "ABCD-EFGH" */
    private function format(string $code): string
    {
        return substr($code, 0, 4) . '-' . substr($code, 4);
    }
}
