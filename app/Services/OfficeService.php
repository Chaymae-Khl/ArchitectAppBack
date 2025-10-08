<?php

namespace App\Services;

use App\Interfaces\OfficeInterface;

class OfficeService
{
    protected $repository;

    public function __construct(OfficeInterface $repository)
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
    public function getFirstOffice()
    {
        return $this->repository->getFirstOffice();
    }
  public function FindById($id)
    {
        return $this->repository->find($id);
    }
}
