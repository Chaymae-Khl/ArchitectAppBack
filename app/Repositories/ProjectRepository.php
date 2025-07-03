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
        return Project::create($data);
    }
    public function getAllProjects(){
        return Project::with([
            'offer.maitreOuvrageSections'
        ])->orderBy('created_at', 'desc')->get();
    }
public function ProjectInfoForMapInfo()
{
    $projects = Project::with(['offer'])
        ->select('id', 'coordinates', 'offer_id')
        ->orderBy('created_at', 'desc')
        ->get();

    return ProjectInfoForMapResource::collection($projects); // Transform using DTO
}

public function getProjectById($uuid)
{
   return  $project = Project::where('uuid', $uuid)->with('offer.maitreOuvrageSections')->first();
}

}
