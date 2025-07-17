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
        // 1. Get project details with eager loading
        $project = $this->service->getoneProjectById($projectId, [
            'offer.designations', 
            'offer.phaseSuivis', 
            'offer.divers',
            'offer.maitreOuvrageSections',
            'offer.foncierSections'
        ]);
        
        if (!$project) {
            return response()->json(['error' => 'Project not found'], 404);
        }
        
        // 2. Get office details
        $office = $this->OfficeService->getFirstOffice();
        if (!$office) {
            return response()->json(['error' => 'Office details not found'], 404);
        }
        
        // 3. Verify template exists
        $templatePath = $office['ContractArchitecte'] ?? null;
        if (!$templatePath || !file_exists($templatePath)) {
            return response()->json(['error' => 'Contract template not found'], 404);
        }
        
        // 4. Prepare data
        $offer = $project['offer'] ?? null;
        if (!$offer) {
            return response()->json(['error' => 'Offer not found for this project'], 404);
        }

        // Prepare maître d'ouvrage details
        $maitreOuvrageDetails = $this->prepareMaitreOuvrageDetails($offer['maitreOuvrageSections'] ?? []);
        // Prepare foncier details
        $foncierDetails = $this->prepareFoncierDetails($offer['foncierSections'] ?? []);
        // Get table data
        $designations = $offer['designations'] ?? [];
        $phaseSuivis = $offer['phaseSuivis'] ?? [];
        $divers = $offer['divers'] ?? [];

        // Prepare base data
        $data = [
            'project_id' => $project['id'] ?? 'N/A',
            'project_title_prov' => $offer['project_title_prov'] ?? 'N/A',
            'cus' => $project['cus'] ?? 'N/A',
            'cos' => $project['cos'] ?? 'N/A',
            'surface_plancher' => $project['surface_plancher'] ?? 'N/A',
            'ArchitecteName' => $office['ArchitecteName'] ?? 'N/A',
            'Address' => $office['Adress'] ?? 'N/A',
            'maitre_ouvrage_details' => $maitreOuvrageDetails['details'] ?? 'N/A',
            'foncier_details' => $foncierDetails['details'] ?? 'N/A',
            'maitre_ouvrage_full_names' => $maitreOuvrageDetails['full_names'] ?? 'N/A',
        ];

        // 5. Process the template
        $templateProcessor = new TemplateProcessor($templatePath);
        $templateProcessor->setValues($data);
        
        // Add tables if data exists
        $this->addDesignationsTable($templateProcessor, $designations);
        $this->addPhaseSuivisTable($templateProcessor, $phaseSuivis);
        $this->addDiversTable($templateProcessor, $divers);

        // 6. Save the generated contract
        $outputDirectory = public_path('documents/projects/' . $projectId . '/contracts');
        if (!File::exists($outputDirectory)) {
            File::makeDirectory($outputDirectory, 0755, true, true);
        }
        
        $outputFilename = 'architect_contract_' . $projectId . '_' . time() . '.docx';
        $outputPath = $outputDirectory . '/' . $outputFilename;
        $templateProcessor->saveAs($outputPath);
        if ($request->input('preview_only')) {
            // Return the Word document for frontend preview
            $fileContent = file_get_contents($outputPath);
            $base64Content = base64_encode($fileContent);
            
            // Clean up
            unlink($outputPath);
            
            return response()->json([
                'preview' => $base64Content,
                'message' => 'Contract generated for preview',
                'fileType' => 'docx'
            ]);
        }
        return response()->json([
            'contractUrl' => asset('documents/projects/' . $projectId . '/contracts/' . $outputFilename),
            'message' => 'Contract generated successfully'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Contract generation failed: ' . $e->getMessage());
        return response()->json([
            'error' => 'Failed to generate contract: ' . $e->getMessage()
        ], 500);
    }
}

// Helper method to handle Phase Suivis table with both structures
private function addPhaseSuivisTable($templateProcessor, $phaseSuivis) {
    if (empty($phaseSuivis)) {
        $this->clearPhaseSuiviTables($templateProcessor);
        return;
    }

    $phaseSuivisData = method_exists($phaseSuivis, 'toArray') ? $phaseSuivis->toArray() : (array)$phaseSuivis;

    $hasVisitData = !empty(array_filter($phaseSuivisData, fn($item) => isset($item['sortie'])));
    $hasPercentageData = !empty(array_filter($phaseSuivisData, fn($item) => isset($item['taux'])));
    Log::info('Phase Suivis Data: ', ['hasVisitData' => $hasVisitData, 'hasPercentageData' => $hasPercentageData]);
  
if ($hasVisitData) {
    $this->processVisitBasedPhaseSuivi($templateProcessor, $phaseSuivisData);
    $templateProcessor->cloneBlock('visitVisibility', 1, true);
    $templateProcessor->cloneBlock('tauxVisibility', 0, true);
} elseif ($hasPercentageData) {
    $this->processPercentageBasedPhaseSuivi($templateProcessor, $phaseSuivisData);
    $templateProcessor->cloneBlock('tauxVisibility', 1, true);
    $templateProcessor->cloneBlock('visitVisibility', 0, true);
} else {
    $templateProcessor->cloneBlock('visitVisibility', 0, true);
    $templateProcessor->cloneBlock('tauxVisibility', 0, true);
}
}

private function processVisitBasedPhaseSuivi($templateProcessor, $data)
{
    $rows = [];
    $totalVisits = 0;
    $totalCost = 0;

    foreach ($data as $index => $item) {
        $visitCount = $item['sortie'] ?? 0;
        $unitCost = $item['cout'] ?? 0;
        $totalItemCost = $item['total'] ?? ($visitCount * $unitCost);

        $rows[] = [
            'suivi_num' => $index + 1,
            'suivi_label' => $item['label'] ?? '',
            'suivi_nombre' => $visitCount,
            'suivi_cout_unitaire' => number_format($unitCost, 2, ',', ' '),
            'suivi_cout_total' => number_format($totalItemCost, 2, ',', ' '),
        ];

        $totalVisits += $visitCount;
        $totalCost += $totalItemCost;
    }

    // Add total row
    $rows[] = [
        'suivi_num' => 'Total',
        'suivi_label' => '',
        'suivi_nombre' => $totalVisits,
        'suivi_cout_unitaire' => '',
        'suivi_cout_total' => number_format($totalCost, 2, ',', ' '),
    ];

    $templateProcessor->cloneRowAndSetValues('suivi_num', $rows);
    
    // Clear percentage-based table
    $this->clearPercentageBasedTable($templateProcessor);
}

private function processPercentageBasedPhaseSuivi($templateProcessor, $data)
{
    $rows = [];
    foreach ($data as $index => $item) {
        $rows[] = [
            'suivi_numPercentage' => $index + 1,
            'suivi_labelPercentage' => $item['label'] ?? '',
            'suivi_tauxPercentage' => $item['taux'] ?? '',
            'suivi_coutPercentage' => isset($item['cout']) ? number_format($item['cout'], 2, ',', ' ') : '',
        ];
    }

    $templateProcessor->cloneRowAndSetValues('suivi_numPercentage', $rows);

    // Clear visit-based table
    $this->clearVisitBasedTable($templateProcessor);
}

private function clearPhaseSuiviTables($templateProcessor)
{
    $this->clearVisitBasedTable($templateProcessor);
    $this->clearPercentageBasedTable($templateProcessor);
}

private function clearVisitBasedTable($templateProcessor)
{
    $templateProcessor->setValue('suivi_nombre', '');
    $templateProcessor->setValue('suivi_cout_unitaire', '');
    $templateProcessor->setValue('suivi_cout_total', '');
}

private function clearPercentageBasedTable($templateProcessor)
{
    $templateProcessor->setValue('suivi_taux', '');
    $templateProcessor->setValue('suivi_cout', '');
}

// Helper method for Designations table
private function addDesignationsTable($templateProcessor, $designations)
{
    if (empty($designations)) {
        return;
    }

    $rows = [];
    foreach ($designations as $index => $item) {
        $rows[] = [
            'designation_num' => $index + 1,
            'designation_label' => $item['label'] ?? '',
            'designation_taux' => $item['taux'] ?? '',
            'designation_cout' => $item['cout'] ?? '',
        ];
    }
    $templateProcessor->cloneRowAndSetValues('designation_num', $rows);
}

// Helper method for Divers table
private function addDiversTable($templateProcessor, $divers)
{
    if (empty($divers)) {
        return;
    }

    $rows = [];
    foreach ($divers as $index => $item) {
        $rows[] = [
            'divers_num' => $index + 1,
            'divers_label' => $item['label'] ?? '',
            'divers_value' => $item['valuediv'] ?? '',
        ];
    }
    $templateProcessor->cloneRowAndSetValues('divers_num', $rows);
}

// Helper method to prepare maître d'ouvrage details
private function prepareMaitreOuvrageDetails($maitreOuvrageList)
{
    $maitreOuvrageBlocks = [];
    $maitreOuvrageFullNames = [];

    foreach ($maitreOuvrageList as $maitreOuvrage) {
        $nom = $maitreOuvrage['nom'] ?? '';
        $prenom = $maitreOuvrage['prenom'] ?? '';
        $denomination = $maitreOuvrage['denomination'] ?? null;
        $cin = $maitreOuvrage['cin'] ?? '...……………………';
        $address = $maitreOuvrage['addresse'] ?? '………………………………………………………………………………………………….………….……………………………...';

        $fullName = $denomination 
            ? "{$denomination} représentée par {$nom} {$prenom}"
            : "{$nom} {$prenom}";

        $maitreOuvrageFullNames[] = $fullName;

        $block = "{$fullName} agissant en qualité de : Propriétaire et maitre d'ouvrage du projet cité ci-dessous.\n"
            . "C.I.N n° : {$cin} \n"
            . "Adresse : {$address}";
        $maitreOuvrageBlocks[] = $block;
    }

    return [
        'details' => implode("\n\n", $maitreOuvrageBlocks),
        'full_names' => implode(',et ', $maitreOuvrageFullNames)
    ];
}
// Helper method to prepare maître d'ouvrage details
private function prepareFoncierDetails($foncierList)
{
    $foncierBlocks = [];
    $fonciers = [];

    foreach ($foncierList as $foncier) {
        $numordre = $foncier['g_numero'] ?? '';
        $Indice = $foncier['indice'] ?? '';
        $Adresse = $foncier['adresse'] ?? null;
        $Region = $foncier['region'] ?? '...……………………';
        $Prefecture = $foncier['perfecture_province'] ?? '…………………………………………………';
        $Commune = $foncier['commune'] ?? '……………………………………………………………';

        $block = "- Sur un terrain objet du Titre Foncier n°:{$numordre}/{$Indice}, Sis à : {$Adresse}.\n"
            .  "Région : {$Region}, " . "Préfecture : {$Prefecture}, " . "Commune  : {$Commune}";
        $foncierBlocks[] = $block;
    }

    return [
        'details' => implode("\n\n", $foncierBlocks),
    ];
}
}
