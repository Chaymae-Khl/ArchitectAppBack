<?php

namespace App\Services;
use App\Repositories\ProjectRepository;


class ProjectService
{
      protected $repository;

    public function __construct(ProjectRepository $repository)
    {
        $this->repository = $repository;
    }

    public function create(array $data)
    {
        return $this->repository->create($data);  
    }
     public function getAllProjects()
    {
        return $this->repository->getAllProjects();
    }

      public function getProjectBasicInfo()
    {
        return $this->repository->ProjectInfoForMapInfo();
    }
      public function getoneProjectById($id)
    {
        return $this->repository->getProjectById($id);
    }
    
}
