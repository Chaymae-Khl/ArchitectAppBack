<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\DocumentManagementInterface;
use Illuminate\Http\JsonResponse;

class DocumentManagementModuleController extends Controller
{
    protected $docManagementInterface;

    public function __construct(DocumentManagementInterface $docManagementInterface)
    {
        $this->docManagementInterface = $docManagementInterface;
    }

    // Phase etude docs
    public function getProjectDocuments($projectId): JsonResponse
    {
        $result = $this->docManagementInterface->getProjectDocuments($projectId);
        return response()->json($result, $result['status'] ?? 500);
    }

    // Autorisation docs
    public function getProjectAutorisationDocuments($projectId): JsonResponse
    {
        $result = $this->docManagementInterface->getProjectAutorisationDocuments($projectId);
        return response()->json($result, $result['status'] ?? 500);
    }

    public function getPhaseChantierFiles($projectId): JsonResponse
    {
        $result = $this->docManagementInterface->getPhaseChantierFiles($projectId);
        return response()->json($result, $result['status_code'] ?? 500);
    }
}