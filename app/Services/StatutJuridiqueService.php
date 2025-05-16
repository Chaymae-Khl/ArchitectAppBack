<?php

namespace App\Services;

use App\Interfaces\StatutJuridiqueRepositoryInterface;

class StatutJuridiqueService
{
    protected $repository;

    public function __construct(StatutJuridiqueRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

  public function create(array $data)
{
    return $this->repository->createWithMaitresOuvrages($data);
}
  public function getall()
{
    return $this->repository->getAll();
}
}
