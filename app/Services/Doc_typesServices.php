<?php

namespace App\Services;

use App\Interfaces\Doc_typesServiceInterface;

class Doc_typesServices
{
    protected $repository;

    public function __construct(Doc_typesServiceInterface $repository)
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
