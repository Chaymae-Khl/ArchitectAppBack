<?php


namespace App\Repositories;
use App\Models\Project;

use App\Interfaces\ProjectServiceInterface;
use Illuminate\Support\Facades\DB;

class ProjectRepository implements ProjectServiceInterface
{
    
  public function create(array $data): Project  
    {
        return Project::create($data);
    }
}
