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
        public function getoneProjectByID_Not_UUID($id)
        {
            return $this->repository->getProjectByID_Not_UUID($id);
        }
    public function updateProject($id, array $data)
    {
        return $this->repository->updateProject($id, $data);
    }
    public function deleteProject($id)
    {
        return $this->repository->deleteProject($id);
    }
    public function createPublicProject(array $data)
    {
        return $this->repository->createPublicProject($data);
    }
    public function getAllProjectsPublics()
    {
        return $this->repository->getAllProjectsPublics();
    }
}
