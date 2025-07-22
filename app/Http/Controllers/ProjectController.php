<?php

namespace App\Http\Controllers;
use App\Services\ProjectService;
use App\Services\OfficeService;
use Illuminate\Http\JsonResponse;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use NumberToWords\NumberToWords;
use Dompdf\Dompdf;


class ProjectController extends Controller
{
    protected $service;
    protected $OfficeService;

    public function __construct(ProjectService $service, OfficeService $OfficeService)
    {
        $this->service = $service;
        $this->OfficeService = $OfficeService;

        // Configure PHPWord to use DomPDF
        Settings::setPdfRendererPath(base_path('vendor/dompdf/dompdf'));
        Settings::setPdfRendererName('DomPDF');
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
            'Hauteur_Constru' => 'nullable',
            'surface_Utile' => 'nullable',
            'prix_Surface_Utile' => 'nullable',
            'Totale_Prix_Utile' => 'nullable',
            'Taux_Intere_moratoire' => 'nullable',
            'Taux_Indemnite' => 'nullable',
            'Taux_Indemnite_Resiliation' => 'nullable',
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
            'Hauteur_Constru' => 'nullable',
            'surface_Utile' => 'nullable',
            'prix_Surface_Utile' => 'nullable',
            'Totale_Prix_Utile' => 'nullable',
            'Taux_Intere_moratoire' => 'nullable',
            'Taux_Indemnite' => 'nullable',
            'Taux_Indemnite_Resiliation' => 'nullable',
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

            //calculations
            $grandtotalTTC = $offer['totaleDevisTTC'] ?? 0;
            $estimationTTC = $offer['estimation_prov_TTC'] ?? 0;
            $tauxPrestationHT = $offer['taux_prestation'] ?? 0; 
            $CoutprestationArchoitecte = $offer['cout_prestation'] ?? 0;
            $TVA = $offer['estimation_TVA'] ?? 0;
            $estimation_WithTVA = $CoutprestationArchoitecte * $TVA/100;
            $totalCoutprestationTTc = $estimation_WithTVA + $CoutprestationArchoitecte;

            //Convert numbers to letter
            $numberToWords = new NumberToWords();
            $frenchTransformer = $numberToWords->getNumberTransformer('fr');
            $tauxPrestationHTLettre = $frenchTransformer->toWords($tauxPrestationHT);
            $totalCoutprestationTTcLettre = $frenchTransformer->toWords($totalCoutprestationTTc); 
            // Prepare base data
            $data = [
                'project_id' => $project['id'] ?? 'N/A',
                'project_title_prov' => $offer['project_title_prov'] ?? 'N/A',
                'cus' => $project['cus'] ?? 'N/A',
                'cos' => $project['cos'] ?? 'N/A',
                'delai_estimatif_projet' => $project['delai_estimatif_projet'] ?? 'N/A',
                'surface_plancher' => $project['surface_plancher'] ?? 'N/A',
                'Hauteur_Constru' => $project['Hauteur_Constru'] ?? 'N/A',
                'surface_Utile' => $project['surface_Utile'] ?? 'N/A',
                'prix_Surface_Utile' => isset($project['prix_Surface_Utile']) ? number_format($project['prix_Surface_Utile'], 2, ',', ' ') : 'N/A',
                'Totale_Prix_Utile' => isset($project['Totale_Prix_Utile']) ? number_format($project['Totale_Prix_Utile'], 2, ',', ' ') : 'N/A',
                'Taux_Intere_moratoire' => isset($project['Taux_Intere_moratoire']) ? number_format($project['Taux_Intere_moratoire'], 2, ',', ' ') : 'N/A',
                'Taux_Indemnite' => $project['Taux_Indemnite'] ?? 'N/A', 
                'ArchitecteName' => $office['ArchitecteName'] ?? 'N/A',
                'Address' => $office['Adress'] ?? 'N/A',
                'numAutorisation' => $office['numAutorisation'] ?? 'N/A',
                'DATEautorisation' => $office['DATEautorisation'] ?? 'N/A',
                'Conseil_Regional' => $office['Conseil_Regional'] ?? 'N/A',
                'Patente_Num' => $office['Patente_Num'] ?? 'N/A',
                'TVA_Num' => $office['TVA_Num'] ?? 'N/A',
                'CnssNum' => $office['CnssNum'] ?? 'N/A',
                'maitre_ouvrage_details' => $maitreOuvrageDetails['details'] ?? 'N/A',
                'foncier_details' => $foncierDetails['details'] ?? 'N/A',
                'maitre_ouvrage_full_names' => $maitreOuvrageDetails['full_names'] ?? 'N/A',
                'surface' => $offer['surface'] ?? 'N/A',
                'ProjectCategory' => $offer['ProjectCategory'] ?? 'N/A',
                'construction_cost_per_m2' => isset($offer['construction_cost_per_m2']) ? number_format($offer['construction_cost_per_m2'], 2, ',', ' ') : 'N/A',
                'estimation_prov' => isset($offer['estimation_prov']) ? number_format($offer['estimation_prov'], 2, ',', ' ') : 'N/A',
                'Taux_Indemnite_Resiliation' => $project['Taux_Indemnite_Resiliation'] ?? 'N/A',
                'tauxPrestationHTLettre' => $tauxPrestationHTLettre ?? 'N/A',
                'tauxPrestationHT' => $tauxPrestationHT ?? 'N/A',
                'coutPrestationHT' => $offer['cout_prestation'] ?? 'N/A',
                'totalCoutprestationTTc' => isset($totalCoutprestationTTc) ? number_format($totalCoutprestationTTc, 2, ',', ' ') : 'N/A',
                'totalCoutprestationTTcLettre' => $totalCoutprestationTTcLettre ?? 'N/A',
                
            ];

            // 5. Process the template
            $templateProcessor = new TemplateProcessor($templatePath);
            $templateProcessor->setValues($data);

            $this->addDesignationsTable($templateProcessor, $designations);
            $this->addPhaseSuivisTable($templateProcessor, $phaseSuivis);
            $this->addDiversTable($templateProcessor, $divers);

            // Create temp directory if it doesn't exist
            $tempDir = storage_path('temp/contracts/');
            if (!File::exists($tempDir)) {
                File::makeDirectory($tempDir, 0755, true, true);
            }
            
            $tempFilename = 'contract_' . $projectId . '_' . time();
            $tempWordPath = $tempDir . $tempFilename . '.docx';
            $templateProcessor->saveAs($tempWordPath);

            if ($request->input('preview_only')) {
                // For preview, return Word content as before
                $fileContent = file_get_contents($tempWordPath);
                $base64Content = base64_encode($fileContent);
                
                // Clean up temp file
                unlink($tempWordPath);
                
                return response()->json([
                    'preview' => $base64Content,
                    'message' => 'Contract generated for preview',
                    'fileType' => 'docx'
                ]);
            }

            // Convert Word to PDF
            $tempPdfPath = $tempDir . $tempFilename . '.pdf';
            
            try {
                $phpWord = IOFactory::load($tempWordPath);
                
                $pdfWriter = IOFactory::createWriter($phpWord, 'PDF');
                $pdfWriter->save($tempPdfPath);
                
                if (!file_exists($tempPdfPath)) {
                    throw new \Exception('PDF conversion failed');
                }
            } catch (\Exception $e) {
                Log::error('PDF conversion error: ' . $e->getMessage());
                throw new \Exception('Failed to convert document to PDF: ' . $e->getMessage());
            }

            // Move to final location
            $finalDir = public_path('documents/projects/' . $projectId . '/contracts/');
            if (!File::exists($finalDir)) {
                File::makeDirectory($finalDir, 0755, true, true);
            }
            
            $finalFilename = 'architect_contract_' . $projectId . '_' . time() . '.pdf';
            $finalPath = $finalDir . $finalFilename;
            rename($tempPdfPath, $finalPath);
            
            // Clean up temporary files
            unlink($tempWordPath);
            
            return response()->json([
                'contractUrl' => asset('documents/projects/' . $projectId . '/contracts/' . $finalFilename),
                'message' => 'PDF contract generated successfully'
            ]);
            
        } catch (\Exception $e) {
            // Clean up any temporary files that might exist
            if (isset($tempWordPath) && file_exists($tempWordPath)) {
                unlink($tempWordPath);
            }
            if (isset($tempPdfPath) && file_exists($tempPdfPath)) {
                unlink($tempPdfPath);
            }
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
    $templateProcessor->setValue('phase_suivi_total', number_format($totalCost, 2, ',', ' '));
    
    // Clear percentage-based table
    $this->clearPercentageBasedTable($templateProcessor);
}

// In the processPercentageBasedPhaseSuivi method:
private function processPercentageBasedPhaseSuivi($templateProcessor, $data)
{
    $rows = [];
    $totalCost = 0;
    $totalTaux = 0;

    foreach ($data as $index => $item) {
        $cost = floatval(str_replace(',', '.', $item['cout'] ?? '0'));
        $taux = floatval(str_replace(',', '.', $item['taux'] ?? '0'));
        $rows[] = [
            'suivi_numPercentage' => $index + 1,
            'suivi_labelPercentage' => $item['label'] ?? '',
            'suivi_tauxPercentage' => $item['taux'] ?? '',
            'suivi_coutPercentage' => number_format($cost, 2, ',', ' '),
        ];
        $totalCost += $cost;
        $totalTaux += $taux;
    }
    
    // Add total row
    $rows[] = [
        'suivi_numPercentage' => 'Total',
        'suivi_labelPercentage' => '',
        'suivi_tauxPercentage' => number_format($totalTaux),
        'suivi_coutPercentage' => number_format($totalCost, 2, ',', ' '),
    ];

    $templateProcessor->cloneRowAndSetValues('suivi_numPercentage', $rows);
    $templateProcessor->setValue('phase_suivi_total', number_format($totalCost, 2, ',', ' '));
    $templateProcessor->setValue('phase_suivi_total_taux', number_format($totalTaux));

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
        $templateProcessor->setValue('designation_total', '0,00');
        $templateProcessor->setValue('designation_total_taux', '0');
        return;
    }

    $rows = [];
    $totalCost = 0;
    $totalTaux = 0;

    foreach ($designations as $index => $item) {
        $cost = floatval(str_replace(',', '.', $item['cout'] ?? '0'));
        $taux = floatval(str_replace(',', '.', $item['taux'] ?? '0'));
        $rows[] = [
            'designation_num' => $index + 1,
            'designation_label' => $item['label'] ?? '',
            'designation_taux' => $item['taux'] ?? '',
            'designation_cout' => number_format($cost, 2, ',', ' '),
        ];
        $totalCost += $cost;
        $totalTaux += $taux;
    }

    // Add total row
    $rows[] = [
        'designation_num' => 'Total',
        'designation_label' => '',
        'designation_taux' => number_format($totalTaux),
        'designation_cout' => number_format($totalCost, 2, ',', ' '),
    ];

    $templateProcessor->cloneRowAndSetValues('designation_num', $rows);
    $templateProcessor->setValue('designation_total', number_format($totalCost, 2, ',', ' '));
    $templateProcessor->setValue('designation_total_taux', number_format($totalTaux));
}


// Helper method for Divers table
private function addDiversTable($templateProcessor, $divers)
{
    if (empty($divers)) {
        $templateProcessor->setValue('divers_total', '0,00');
        return;
    }

    $rows = [];
    $totalValue = 0;
    
    foreach ($divers as $index => $item) {
        $value = floatval(str_replace(',', '.', $item['valuediv'] ?? '0'));
        $rows[] = [
            'divers_num' => $index + 1,
            'divers_label' => $item['label'] ?? '',
            'divers_value' => number_format($value, 2, ',', ' '),
        ];
        $totalValue += $value;
    }
    
    // Add total row
    $rows[] = [
        'divers_num' => 'Total',
        'divers_label' => '',
        'divers_value' => number_format($totalValue, 2, ',', ' '),
    ];
    
    $templateProcessor->cloneRowAndSetValues('divers_num', $rows);
    $templateProcessor->setValue('divers_total', number_format($totalValue, 2, ',', ' '));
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
