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
}
