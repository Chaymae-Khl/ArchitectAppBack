<?php


namespace App\Repositories;
use App\Models\Project;
use App\Http\Resources\ProjectInfoForMapResource;
use App\Models\OfferPubExtraInfos;
use Illuminate\Support\Facades\DB;
use App\Interfaces\ProjectServiceInterface;
 
class ProjectRepository implements ProjectServiceInterface
{
    
 public function create(array $data): Project
{
    return DB::transaction(function () use ($data) {
        $project = Project::create($data);
        
        if (isset($data['intervenants']) && is_array($data['intervenants'])) {
            $project->intervenants()->sync($data['intervenants']);
        }
        
        return $project->load('intervenants'); // Return the project with intervenants
    });
}

   public function getAllProjects(){
    return Project::with([
        'offer.maitreOuvrageSections','intervenants'
    ])->whereNotNull('offer_id')
      ->orderBy('created_at', 'desc')
      ->get();
}
public function ProjectInfoForMapInfo()
{
    $projects = Project::with(['offer'])
        ->select('id', 'coordinates', 'offer_id') // Select only necessary fields
        ->orderBy('created_at', 'desc')
        ->get();

    return ProjectInfoForMapResource::collection($projects); // Transform using DTO
}

 public function getProjectById($uuid)
    {
     return Project::where('uuid', $uuid)
    ->with([
        'offer.maitreOuvrageSections',
        'offer.foncierSections',
        'intervenants',
        'phaseEtude.subphases.seances',
        'phaseEtude.moMeetings',
        'chantier.ResponsableChantier',
        'chantier.AssuranceChantier',
        'chantier.VisiteChantier.PhotosChantier',
        'chantier.VisiteChantier.FichiersComplementaire_Chantier',
        'chantier.TimingChantier.ArretChantier',
        'Autorisation.Commision',
        'Tasks.User:id,name',
        'Tasks.TaskCreatedByUser:id,name',
        'AdminDocs',
        'offerPublic.maitreOuvrageSections',
        'offerPublic.foncierSections',
        'OfferPubExtraInfos',
        'notesHonoraires',
    ])
    ->first();

    }
public function getProjectByID_Not_UUID($id)
{
   return  $project = Project::where('id', $id)->first();
}
public function updateProject($id, array $data)
{
    return DB::transaction(function () use ($id, $data) {

        /*
        |--------------------------------------------------------------------------
        | FIND PROJECT
        |--------------------------------------------------------------------------
        */

        $project = Project::where('id', $id)
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | EXTRACT RELATIONS DATA
        |--------------------------------------------------------------------------
        */

        $intervenants =
            $data['intervenants'] ?? null;

        $extraInfosData =
            $data['OfferPubExtraInfos'] ?? null;


        /*
        |--------------------------------------------------------------------------
        | REMOVE NON-PROJECT FIELDS
        |--------------------------------------------------------------------------
        */

        unset(
            $data['intervenants'],
            $data['OfferPubExtraInfos']
        );


        /*
        |--------------------------------------------------------------------------
        | UPDATE PROJECT
        |--------------------------------------------------------------------------
        */

        $project->update($data);


        /*
        |--------------------------------------------------------------------------
        | UPDATE INTERVENANTS
        |--------------------------------------------------------------------------
        */

        if (is_array($intervenants)) {

            $project->intervenants()
                ->sync($intervenants);
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE OFFER PUB EXTRA INFOS
        |--------------------------------------------------------------------------
        */

        if ($extraInfosData !== null) {

            /*
            | Get existing extra infos
            */

            $extraInfos =
                $project->OfferPubExtraInfos;


            /*
            | If it doesn't exist, create it
            */

            if (!$extraInfos) {

                $extraInfos =
                    OfferPubExtraInfos::create([

                        'Honoraires' =>
                            $extraInfosData['Honoraires'] ?? null,

                        'Montant_Honoraire_HT' =>
                            $extraInfosData['Montant_Honoraire_HT'] ?? null,

                        'TVA_Honoraire' =>
                            $extraInfosData['TVA_Honoraire'] ?? null,

                        'Montant_Honoraire_TTC' =>
                            $extraInfosData['Montant_Honoraire_TTC'] ?? null,

                        'Montant_Adjudication_marche_TTC' =>
                            $extraInfosData[
                                'Montant_Adjudication_marche_TTC'
                            ] ?? null,

                        'montant_Honoraires_Apres_AdjudicationTTC' =>
                            $extraInfosData[
                                'montant_Honoraires_Apres_AdjudicationTTC'
                            ] ?? null,

                        'Travaux_DP' =>
                            $extraInfosData[
                                'Travaux_DP'
                            ] ?? null,

                    ]);


                /*
                | Link Extra Infos to Project
                */

                $project->OfferPubExtraInfos_id =
                    $extraInfos->id;

                $project->save();

            } else {

                /*
                |--------------------------------------------------------------------------
                | UPDATE EXISTING EXTRA INFOS
                |--------------------------------------------------------------------------
                */

                $extraInfos->update([

                    'Honoraires' =>
                        $extraInfosData['Honoraires']
                        ?? $extraInfos->Honoraires,

                    'Montant_Honoraire_HT' =>
                        $extraInfosData['Montant_Honoraire_HT']
                        ?? $extraInfos->Montant_Honoraire_HT,

                    'TVA_Honoraire' =>
                        $extraInfosData['TVA_Honoraire']
                        ?? $extraInfos->TVA_Honoraire,

                    'Montant_Honoraire_TTC' =>
                        $extraInfosData['Montant_Honoraire_TTC']
                        ?? $extraInfos->Montant_Honoraire_TTC,

                    'Montant_Adjudication_marche_TTC' =>
                        $extraInfosData[
                            'Montant_Adjudication_marche_TTC'
                        ]
                        ?? $extraInfos
                            ->Montant_Adjudication_marche_TTC,

                    'montant_Honoraires_Apres_AdjudicationTTC' =>
                        $extraInfosData[
                            'montant_Honoraires_Apres_AdjudicationTTC'
                        ]
                        ?? $extraInfos
                            ->montant_Honoraires_Apres_AdjudicationTTC,

                    'Travaux_DP' =>
                        $extraInfosData[
                            'Travaux_DP'
                        ]
                        ?? $extraInfos->Travaux_DP,

                ]);

            }

        }


        /*
        |--------------------------------------------------------------------------
        | RETURN COMPLETE UPDATED PROJECT
        |--------------------------------------------------------------------------
        */

        return $project->fresh()->load([

            'offerPublic',

            'OfferPubExtraInfos',

            'intervenants'

        ]);

    });
}
public function deleteProject($id)
{
    $project = Project::where('id', $id)->firstOrFail();
    $project->intervenants()->detach(); // Detach all intervenants
    $project->delete();

    return response()->json(['message' => 'Project deleted successfully'], 200);
}

public function createPublicProject(array $data)
{
    return DB::transaction(function () use ($data) {

        /*
        |--------------------------------------------------------------------------
        | 1. Create OfferPubExtraInfos
        |--------------------------------------------------------------------------
        */

        $extraInfosData = $data['OfferPubExtraInfos'] ?? [];

        $extraInfos = OfferPubExtraInfos::create([
            'Honoraires' =>
                $extraInfosData['Honoraires'] ?? null,

            'Montant_Honoraire_HT' =>
                $extraInfosData['Montant_Honoraire_HT'] ?? null,

            'TVA_Honoraire' =>
                $extraInfosData['TVA_Honoraire'] ?? null,

            'Montant_Honoraire_TTC' =>
                $extraInfosData['Montant_Honoraire_TTC'] ?? null,

            'Montant_Adjudication_marche_TTC' =>
                $extraInfosData['Montant_Adjudication_marche_TTC'] ?? null,

            'montant_Honoraires_Apres_AdjudicationTTC' =>
                $extraInfosData[
                    'montant_Honoraires_Apres_AdjudicationTTC'
                ] ?? null,

            'Travaux_DP' =>
                $extraInfosData['Travaux_DP'] ?? null,
        ]);


        /*
        |--------------------------------------------------------------------------
        | 2. Create Project
        |--------------------------------------------------------------------------
        */

        $project = Project::create([

            // Public offer
            'offerPub_id' =>
                $data['offerPub_id'],

            // Private offer remains NULL
            'offer_id' =>
                $data['offer_id'] ?? null,

            // Link extra information
            'OfferPubExtraInfos_id' =>
                $extraInfos->id,

            'coordinates' =>
                $data['coordinates'] ?? null,

            'surface_batie' =>
                $data['surface_batie'] ?? null,

            'surface_plancher' =>
                $data['surface_plancher'] ?? null,

            'estimation_Project' =>
                $data['estimation_Project'] ?? null,

            'cos' =>
                $data['cos'] ?? null,

            'cus' =>
                $data['cus'] ?? null,

            'agent_Resp' =>
                $data['agent_Resp'] ?? null,

            'agentBatiment' =>
                $data['agentBatiment'] ?? null,

            'agentChentiers' =>
                $data['agentChentiers'] ?? null,
        ]);


        /*
        |--------------------------------------------------------------------------
        | 3. Intervenants
        |--------------------------------------------------------------------------
        */

        if (!empty($data['intervenants'])) {

            $project->intervenants()->sync(
                $data['intervenants']
            );
        }


        /*
        |--------------------------------------------------------------------------
        | 4. Return complete project
        |--------------------------------------------------------------------------
        */

        return $project->load([
            'offerPublic',
            'OfferPubExtraInfos',
            'intervenants'
        ]);
    });
}

   public function getAllProjectsPublics(){
    return Project::with([
        'offerPublic.maitreOuvrageSections','intervenants','OfferPubExtraInfos'
    ])->whereNotNull('offerPub_id')
      ->orderBy('created_at', 'desc')
      ->get();
}
}
