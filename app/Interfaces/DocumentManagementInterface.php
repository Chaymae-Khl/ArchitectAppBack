<?php

namespace App\Interfaces;

use Illuminate\Http\JsonResponse;

interface DocumentManagementInterface
{
    public function getProjectDocuments($projectId);
    public function getProjectAutorisationDocuments($projectId);
    public function getPhaseChantierFiles($projectId);
}