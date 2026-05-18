<?php


namespace App\Repositories;
use App\Models\Project;
use App\Http\Resources\ProjectInfoForMapResource;

use App\Interfaces\ProjectServiceInterface;
use Illuminate\Support\Facades\DB;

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
        ])->orderBy('created_at', 'desc')->get();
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
        'AdminDocs'  
    ])
    ->first();

    }
public function getProjectByID_Not_UUID($id)
{
   return  $project = Project::where('id', $id)->first();
}
public function updateProject($id, array $data)
{
    $project = Project::where('id', $id)->firstOrFail();
    $project->update($data);

    if (isset($data['intervenants']) && is_array($data['intervenants'])) {
        $project->intervenants()->sync($data['intervenants']);
    }

    return $project->load('intervenants'); // Return the updated project with intervenants

}
public function deleteProject($id)
{
    $project = Project::where('id', $id)->firstOrFail();
    $project->intervenants()->detach(); // Detach all intervenants
    $project->delete();

    return response()->json(['message' => 'Project deleted successfully'], 200);
}
}
