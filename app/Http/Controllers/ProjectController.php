<?php

namespace App\Http\Controllers;
use App\Services\ProjectService;
use App\Services\OfficeService;
use Illuminate\Http\JsonResponse;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class ProjectController extends Controller
{
    protected $service;
    protected $OfficeService;

    public function __construct(ProjectService $service, OfficeService $OfficeService)
    {
        $this->service = $service;
        $this->OfficeService = $OfficeService;
    }
  public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'offer_id' => 'nullable|exists:offers,id',
            'coordinates' => 'nullable',
            'surface_batie' => 'nullable',
            'surface_plancher' => 'nullable',
            'estimation_Project' => 'nullable',
            'cos' => 'nullable',
            'cus' => 'nullable',
            'agent_Resp' => 'nullable|string',
            'agentBatiment' => 'nullable|string',
            'agentChentiers' => 'nullable|string',
            'delai_estimatif_projet' => 'nullable',
            'delai_phase_etude' => 'nullable',
            'intervenants' => 'sometimes|array',
            'intervenants.*' => 'exists:_intervenants,id',

        ]);

        $project = $this->service->create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Project created successfully with intervenants',
            'data' => $project
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to create project',
            'error' => $e->getMessage()
        ], 500);
    }
}
    public function index(): JsonResponse
    {
        try {
            $projects = $this->service->getAllProjects();

            return response()->json([
                'status' => 'success',
                'data' => $projects
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve offers',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function ProjectMapInfo(): JsonResponse
{
    try {
        $projects = $this->service->getProjectBasicInfo();
        return response()->json(['data' => $projects]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


 public function getByuuid($uuid): JsonResponse
{
    try {
        $project = $this->service->getoneProjectById($uuid);
        return response()->json(['data' => $project]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
public function update(Request $request, $uuid): JsonResponse
{
    try {
        $validated = $request->validate([
            'offer_id' => 'nullable|exists:offers,id',
            'coordinates' => 'nullable',
            'surface_batie' => 'nullable',
            'surface_plancher' => 'nullable',
            'estimation_Project' => 'nullable',
            'cos' => 'nullable',
            'cus' => 'nullable',
            'agent_Resp' => 'nullable|string',
            'agentBatiment' => 'nullable|string',
            'agentChentiers' => 'nullable|string',
            'delai_estimatif_projet' => 'nullable',
            'delai_phase_etude' => 'nullable',
            'intervenants' => 'sometimes|array',
            'intervenants.*' => 'exists:_intervenants,id',

        ]);

        $project = $this->service->updateProject($uuid, $validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Project updated successfully with intervenants',
            'data' => $project
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to update project',
            'error' => $e->getMessage()
        ], 500);
    }

}
public function destroy($uuid): JsonResponse
{
    try {
        $this->service->deleteProject($uuid);
        return response()->json(['message' => 'Project deleted successfully'], 200);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


public function generateContract(Request $request, $projectId)
{
    try {
        // 1. Get project details
        $project = $this->service->getoneProjectById($projectId);
        
        if (!$project) {
            return response()->json(['error' => 'Project not found'], 404);
        }
        
        // 2. Get office details
        $office = $this->OfficeService->getFirstOffice();
        if (!$office) {
            return response()->json(['error' => 'Office details not found'], 404);
        }
        
        // 3. Load the contract template
        $templatePath = $office['ContractArchitecte'] ?? null;
        if (!file_exists($templatePath)) {
            return response()->json(['error' => 'Contract template not found'], 404);
        }
        
        // 4. Prepare data with proper null checks
        $offer = $project['offer'] ?? null;
        $maitreOuvrageList = $offer['maitreOuvrageSections'] ?? [];
        
        // Prepare formatted info for each maître d’ouvrage
        $maitreOuvrageBlocks = [];
        foreach ($maitreOuvrageList as $maitreOuvrage) {
            $nom = $maitreOuvrage['nom'] ?? '';
            $prenom = $maitreOuvrage['prenom'] ?? '';
            $denomination = $maitreOuvrage['denomination'] ?? null;
            $cin = $maitreOuvrage['cin'] ?? '...……………………';
            $address = $maitreOuvrage['addresse'] ?? '………………………………………………………………………………………………….………….……………………………...';

            if ($denomination) {
            // If denomination exists, show: [denomination] représentée par M. [nom] [prenom]
            $fullName = "{$denomination} représentée par M. {$nom} {$prenom}";
            } else {
            // Otherwise, just show: M. [nom] [prenom]
            $fullName = "M. {$nom} {$prenom}";
            }

            $block = "{$fullName} agissant en qualité de : Propriétaire et maitre d’ouvrage du projet cité ci-dessous.\n"
            . "C.I.N n° : {$cin} \n"
            . "Adresse : {$address}";
            $maitreOuvrageBlocks[] = $block;
        }
        // Join blocks with double line breaks for separation
        $maitreOuvrageDetails = implode("\n\n", $maitreOuvrageBlocks);

        $data = [
            'project_id' => $project['id'] ?? 'N/A',
            'project_title_prov' => $offer['project_title_prov'] ?? 'N/A',
            'cus' => $project['cus'] ?? 'N/A',
            'cos' => $project['cos'] ?? 'N/A',
            'ArchitecteName' => $office['ArchitecteName'] ?? 'N/A',
            'Address' => $office['Address'] ?? 'N/A',
            // All maîtres d’ouvrage as a single formatted block
            'maitre_ouvrage_details' => $maitreOuvrageDetails ?: 'N/A',
        ];
        
        // 5. Create a new TemplateProcessor instance
        $templateProcessor = new TemplateProcessor($templatePath);
        $templateProcessor->setValues($data);
        
        // 6. Save the generated contract
        $outputDirectory = public_path('documents/projects/' . $projectId . '/contracts');
        if (!File::exists($outputDirectory)) {
            File::makeDirectory($outputDirectory, 0755, true, true);
        }
        
        $outputFilename = 'architect_contract_' . $projectId . '_' . time() . '.docx';
        $outputPath = $outputDirectory . '/' . $outputFilename;
        $templateProcessor->saveAs($outputPath);
        
        // 7. Return the URL to the generated contract
        $publicPath = 'documents/projects/' . $projectId . '/contracts/' . $outputFilename;
        
        return response()->json([
            'contractUrl' => asset($publicPath),
            'message' => 'Contract generated successfully'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTrace() // Only for development
        ], 500);
    }
}

}
