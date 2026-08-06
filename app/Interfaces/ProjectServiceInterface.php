<?php

namespace App\Interfaces;

interface ProjectServiceInterface
{
    public function create(array $data); 
    public function getAllProjects();
    public function ProjectInfoForMapInfo();
    public function getProjectById($id);
    public function getProjectByID_Not_UUID($id);
    public function updateProject($id, array $data);
    public function deleteProject($id);
    public function createPublicProject(array $data);
    public function getAllProjectsPublics();
} 
