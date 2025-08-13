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
public function delete($id)
{
    return $this->repository->deleteWithMaitresOuvrages($id);
}
public function deleteMaitreOuvrageById($maitreOuvrageId)
{
    return $this->repository->deleteMaitreOuvrageById($maitreOuvrageId);
}
public function update($id, array $data)
{
    return $this->repository->updateWithMaitresOuvrages($id, $data);
}

}
