<?php

namespace App\Services;

use App\Interfaces\PrestationRepositoryInterface;

class PrestationService
{
    protected $repository;

    public function __construct(PrestationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->all();
    }

  

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

  

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
