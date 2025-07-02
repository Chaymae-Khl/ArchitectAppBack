<?php

namespace App\Interfaces;

interface ProjectServiceInterface
{
    public function create(array $data); 
    public function getAllProjects();
    public function ProjectInfoForMapInfo();
    public function getProjectById($id);

}
