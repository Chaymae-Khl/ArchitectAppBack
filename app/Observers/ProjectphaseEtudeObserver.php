<?php

namespace App\Observers;
use App\Models\ProjectphaseEtudeSubphase;

use App\Models\ProjectphaseEtude;
class ProjectphaseEtudeObserver
{
    /**
     * Handle the ProjectphaseEtude "created" event.
     */
    public function created(ProjectphaseEtude $projectphaseEtude): void
    {
         foreach (ProjectphaseEtudeSubphase::TYPES as $type) {
        $projectphaseEtude->subphases()->create([
            'name' => $type,
            'date_debut' => null,
            'date_fin' => null,
            'agents' => [],
            'documents' => []
        ]);
    }
    }

    /**
     * Handle the ProjectphaseEtude "updated" event.
     */
    public function updated(ProjectphaseEtude $projectphaseEtude): void
    {
        //
    }

    /**
     * Handle the ProjectphaseEtude "deleted" event.
     */
    public function deleted(ProjectphaseEtude $projectphaseEtude): void
    {
        //
    }

    /**
     * Handle the ProjectphaseEtude "restored" event.
     */
    public function restored(ProjectphaseEtude $projectphaseEtude): void
    {
        //
    }

    /**
     * Handle the ProjectphaseEtude "force deleted" event.
     */
    public function forceDeleted(ProjectphaseEtude $projectphaseEtude): void
    {
        //
    }
}
