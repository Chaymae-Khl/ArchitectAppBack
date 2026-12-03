<?php

namespace App\Http\Controllers;
use App\Services\ProjectService;
use App\Services\OfficeService;
use Illuminate\Http\JsonResponse;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use NumberToWords\NumberToWords;
use Dompdf\Dompdf;
use App\Models\AdminDocs;
use App\Models\ProjectphaseEtudeSubphase;
use App\Models\Project;
use App\Models\MO_Meeting;
use App\Models\ProjectphaseEtude;
use App\Models\Commision;
use App\Models\Autorisation;
use App\Models\ResponsableChantier;
use App\Models\Chantier;
use App\Models\AssuranceChantier;
use App\Models\TimingChantier;
use App\Models\ArretChantier;
use App\Models\MotifArret;
use App\Models\VisiteChantier;
use App\Models\FichiersComplementaire_Chantier;
use App\Models\PhotosChantier;
use App\Models\Collaboration;
use App\Models\phaseEtudesubphaseSeance;
use App\Models\CollaborationComment;
use App\Models\Facture;
use App\Models\ProjectAgendaEventPresence;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;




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
            'agent_Resp' => 'nullable',
            'agentBatiment' => 'nullable',
            'agentChentiers' => 'nullable',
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
             'status' => 'nullable|string|in:En cours,Realisé,Annulé',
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

            /*
            |--------------------------------------------------------------------------
            | PROJECT
            |--------------------------------------------------------------------------
            */

            'offer_id' => 'nullable|exists:offers,id',

            'coordinates' => 'nullable',

            'surface_batie' => 'nullable|numeric',

            'surface_plancher' => 'nullable|numeric',

            'estimation_Project' => 'nullable|numeric',

            'cos' => 'nullable|numeric',

            'cus' => 'nullable|numeric',

            'agent_Resp' => 'nullable',

            'agentBatiment' => 'nullable',

            'agentChentiers' => 'nullable',

            'delai_estimatif_projet' => 'nullable',

            'Hauteur_Constru' => 'nullable',

            'surface_Utile' => 'nullable',

            'prix_Surface_Utile' => 'nullable',

            'Totale_Prix_Utile' => 'nullable',

            'Taux_Intere_moratoire' => 'nullable',

            'Taux_Indemnite' => 'nullable',

            'Taux_Indemnite_Resiliation' => 'nullable',

            'delai_phase_etude' => 'nullable',

            'Architectcontractfilepath' => 'nullable',

             'status' => 'nullable',

            /*
            |--------------------------------------------------------------------------
            | INTERVENANTS
            |--------------------------------------------------------------------------
            */

            'intervenants' => 'sometimes|array',

            'intervenants.*' =>
                'exists:_intervenants,id',


            /*
            |--------------------------------------------------------------------------
            | OFFER PUB EXTRA INFOS
            |--------------------------------------------------------------------------
            */

            'OfferPubExtraInfos' =>
                'nullable|array',

            'OfferPubExtraInfos.Honoraires' =>
                'nullable|numeric',

            'OfferPubExtraInfos.Montant_Honoraire_HT' =>
                'nullable|numeric',

            'OfferPubExtraInfos.TVA_Honoraire' =>
                'nullable|numeric',

            'OfferPubExtraInfos.Montant_Honoraire_TTC' =>
                'nullable|numeric',

            'OfferPubExtraInfos.Montant_Adjudication_marche_TTC' =>
                'nullable|numeric',

            'OfferPubExtraInfos.montant_Honoraires_Apres_AdjudicationTTC' =>
                'nullable|numeric',

            'OfferPubExtraInfos.Travaux_DP' =>
                'nullable|array',

        ]);


        $project = $this->service
            ->updateProject(
                $uuid,
                $validated
            );


        return response()->json([

            'status' => 'success',

            'message' =>
                'Project updated successfully',

            'data' => $project

        ], 200);


    } catch (\Exception $e) {

        return response()->json([

            'status' => 'error',

            'message' =>
                'Failed to update project',

            'error' =>
                $e->getMessage()

        ], 500);
    }
}
public function destroy($uuid): JsonResponse
{
    try {
        $this->service->deleteProject($uuid);
        return response()->json(['message' => 'Project deleted successfully'], 200);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage(),'message'=>'Impossible de supprimer ce projet : des factures sont associées à ses notes d’honoraires. Veuillez conserver ce projet pour préserver votre historique comptable.'], 500);
    }
}


public function generateContract(Request $request, $projectId)
{
    try {
        // 1. Get project details
        $project = $this->service->getoneProjectById($projectId, [
            'offer.designations', 
            'offer.phaseSuivis', 
            'offer.divers',
            'offer.maitreOuvrageSections',
            'offer.foncierSections'
        ]);
        $project_UUID = $project['uuid'] ?? null;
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

        $maitreOuvrageDetails = $this->prepareMaitreOuvrageDetails($offer['maitreOuvrageSections'] ?? []);
        $foncierDetails = $this->prepareFoncierDetails($offer['foncierSections'] ?? []);
        $designations = $offer['designations'] ?? [];
        $phaseSuivis = $offer['phaseSuivis'] ?? [];
        $divers = $offer['divers'] ?? [];

        // Calculations
        $grandtotalTTC = $offer['totaleDevisTTC'] ?? 0;
        $estimationTTC = $offer['estimation_prov_TTC'] ?? 0;
        $tauxPrestationHT = $offer['taux_prestation'] ?? 0; 
        $CoutprestationArchoitecte = $offer['cout_prestation'] ?? 0;
        $TVA = $offer['estimation_TVA'] ?? 0;
        $estimation_WithTVA = $CoutprestationArchoitecte * $TVA/100;
        $totalCoutprestationTTc = $estimation_WithTVA + $CoutprestationArchoitecte;
$designationsTotal = collect($designations)->sum('CoutAfterRabais');
$phaseSuivisTotal = collect($phaseSuivis)->sum('CoutAfterRabais');
$diversTotal = collect($divers)->sum('CoutAfterRabais');

$totalCoutAfterRabais = $designationsTotal + $phaseSuivisTotal + $diversTotal;
        // Convert numbers to letters
        $numberToWords = new NumberToWords();
        $frenchTransformer = $numberToWords->getNumberTransformer('fr');
        $tauxPrestationHTLettre = $frenchTransformer->toWords($grandtotalTTC);
        $totalCoutprestationTTcLettre = $frenchTransformer->toWords($grandtotalTTC); 

        $data = [
            'project_id' => $project['project_id'] ?? 'N/A',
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
            'taux_rabais' => isset($offer['taux_rabais']) ? number_format($offer['taux_rabais'], 0, '', ' ') : 'N/A',

            'totalCoutprestationTTc' => isset($grandtotalTTC) ? number_format($grandtotalTTC, 2, ',', ' ') : 'N/A',
            'totalCoutprestationTTcLettre' => $totalCoutprestationTTcLettre ?? 'N/A',
        ];

        // 5. Process template
        $templateProcessor = new TemplateProcessor($templatePath);
        $templateProcessor->setValues($data);
        $this->addDesignationsTable($templateProcessor, $designations);
        $this->addPhaseSuivisTable($templateProcessor, $phaseSuivis);
        $this->addDiversTable($templateProcessor, $divers);

        // Create temp dir
        $tempDir = storage_path('temp/contracts/');
        if (!File::exists($tempDir)) {
            File::makeDirectory($tempDir, 0755, true, true);
        }

        $tempFilename = 'contract_' . $projectId . '_' . time();
        $tempWordPath = $tempDir . $tempFilename . '.docx';
        $tempPdfPath = $tempDir . $tempFilename . '.pdf';
        $templateProcessor->saveAs($tempWordPath);

        // Preview-only mode
        if ($request->input('preview_only')) {
            $fileContent = file_get_contents($tempWordPath);
            $base64Content = base64_encode($fileContent);
            unlink($tempWordPath);
            return response()->json([
                'preview' => $base64Content,
                'message' => 'Contract generated for preview',
                'fileType' => 'docx'
            ]);
        }

        // 6. Convert to PDF using LibreOffice
        $libreOfficePath = env('LIBREOFFICE_PATH');
        if (str_contains($libreOfficePath, ' ')) {
            $libreOfficePath = '"' . $libreOfficePath . '"';
        }

        $command = $libreOfficePath 
            . ' --headless --convert-to pdf --outdir '
            . escapeshellarg($tempDir) . ' '
            . escapeshellarg($tempWordPath);

        exec($command . ' 2>&1', $output, $returnVar);
        Log::info('LibreOffice command output', ['output' => $output, 'returnVar' => $returnVar]);

        if (!file_exists($tempPdfPath)) {
            Log::error('PDF conversion failed', ['command' => $command, 'output' => $output, 'returnVar' => $returnVar]);
            throw new \Exception('PDF conversion failed; see logs.');
        }

        // Move final PDF
        $finalDir = public_path("documents/projects/{$project_UUID}/contracts/");
        if (!File::exists($finalDir)) {
            File::makeDirectory($finalDir, 0755, true, true);
        }

        // Use consistent filename without timestamp for the final file
        $finalFilename = 'architect_contract_' . $projectId . '.pdf';
        $finalPath = $finalDir . $finalFilename;

        // Delete old contract if exists
        if (file_exists($finalPath)) {
            unlink($finalPath);
        }

        // Move the new file
        rename($tempPdfPath, $finalPath);

        // Clean temp Word file
        unlink($tempWordPath);

        $project->update([
            'Architectcontractfilepath' => $finalPath
        ]);

        return response()->json([
            'contractUrl' => asset("documents/projects/{$project_UUID}/contracts/{$finalFilename}"),
            'filePath' => $finalPath,
            'message' => 'PDF contract generated successfully'
        ]);

    } catch (\Exception $e) {
        // Clean temp files on error
        if (isset($tempWordPath) && file_exists($tempWordPath)) unlink($tempWordPath);
        if (isset($tempPdfPath) && file_exists($tempPdfPath)) unlink($tempPdfPath);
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
        $unitCost = $item['CoutAfterRabais'] ?? 0;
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
        $cost = floatval(str_replace(',', '.', $item['CoutAfterRabais'] ?? '0'));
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
        $cost = floatval(str_replace(',', '.', $item['CoutAfterRabais'] ?? '0'));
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
        $value = floatval(str_replace(',', '.', $item['CoutAfterRabais'] ?? '0'));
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
public function uploadDocs(Request $request)
{
    \Log::info('Upload request received', $request->all());

    $request->validate([
        'project_id' => 'required|exists:projects,id',
        'doc_type_id' => 'required|exists:doc_types,id',
        'doc' => 'required|file|max:5120' // 5MB max, make it required
    ]);

    // Check if file exists before proceeding
    if (!$request->hasFile('doc')) {
        \Log::error('No file found in request');
        return response()->json([
            'success' => false,
            'message' => 'No file uploaded'
        ], 400);
    }

    $file = $request->file('doc');
    if (!$file->isValid()) {
        \Log::error('Uploaded file is not valid');
        return response()->json([
            'success' => false,
            'message' => 'Uploaded file is not valid'
        ], 400);
    }

    $project = $this->service->getoneProjectByID_Not_UUID($request->project_id);
    
    if (!$project) {
        return response()->json([
            'success' => false,
            'message' => 'Project not found'
        ], 404);
    }

    try {
        \Log::info('Starting file upload');
        
        $projectId = $request->project_id;
        $project_UUID = $project['uuid'] ?? null;

        if (!$project_UUID) {
            return response()->json([
                'success' => false,
                'message' => 'Project UUID not found'
            ], 400);
        }

        // Create the target directory if it doesn't exist
        $targetDir = public_path("documents/projects/{$project_UUID}/AdminDocs/");
        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        // Generate a unique filename
        $filename = time() . '_' . $file->getClientOriginalName();
        
        // Move the file to the desired location
        $file->move($targetDir, $filename);
        
        // The path to store in database (relative to public directory)
        $relativePath = "documents/projects/{$project_UUID}/AdminDocs/{$filename}";

        \Log::info('File stored at: ' . $relativePath);

        $adminDoc = AdminDocs::create([
            'project_id' => $projectId,
            'doc_type_id' => $request->doc_type_id,
            'doc' => $relativePath
        ]);

        \Log::info('Document created successfully', $adminDoc->toArray());

        return response()->json([
            'success' => true,
            'data' => $adminDoc,
            'file_url' => asset($relativePath)
        ], 201);
        
    } catch (\Exception $e) {
        \Log::error('Upload failed: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to upload document: ' . $e->getMessage()
        ], 500);
    }
}
public function getProjectDocuments($projectId)
{
    try {
        $documents = AdminDocs::where('project_id', $projectId)
            ->with(['docType' => function($query) {
                $query->select('id', 'docName'); // Only select needed columns
            }])
            ->get(['id','project_id', 'doc_type_id', 'doc']); // Select specific columns

        return response()->json([
            'status' => 'success',
            'data' => $documents
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve documents',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function deleteDocument($projectId, $docId)
{
    try {
        // Find document by project_id and id
        $document = AdminDocs::where('project_id', $projectId)
                             ->where('id', $docId)
                             ->firstOrFail();

        // Build absolute file path
        $filePath = public_path($document->doc);

        // Delete physical file if it exists
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete DB record
        $document->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Document deleted successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete document',
            'error' => $e->getMessage()
        ], 500);
    }
}

//___________________________ PHASE ETUDE - MEETNGS - SUBPHASEETUDE (APS APD DCE PE)___________________________________________________________
//add the phase etuse to the project inculding the meetings 
public function storePhaseEtudeWithMeetings(Request $request, $projectId): JsonResponse
{
    // Validation HORS du try : une erreur de validation renvoie un 422 (et non un 500)
    $validated = $request->validate([
        'Agent_Projet'       => 'nullable|string',
        'Dessin_Tech'        => 'nullable|string',
        'Agent_Verification' => 'nullable|string',
        'Date_Debut_phase'   => 'nullable|date',
        'Date_Fin_phase'     => 'nullable|date',
        'Agents_externes'    => 'nullable',
        'evaluation'         => 'nullable',
        'commentaire'        => 'nullable',
        'Numero_Marche'      => 'nullable',
        'Montant_Marche'     => 'nullable',

        // Meetings
        'meetings'                => 'nullable|array',
        'meetings.*.id'           => 'nullable|integer',
        'meetings.*.Date_Reunion' => 'nullable|date',
        'meetings.*.Lieu_Reunion' => 'nullable|string',
        'meetings.*.Object'       => 'nullable|string',
        'meetings.*.presents'     => 'nullable',
        'meetings.*.Doc'          => 'nullable',
        'meetings.*.Doc_url'      => 'nullable|string',

        // Subphases
        'subphases'              => 'nullable|array',
        'subphases.*.id'         => 'nullable|integer',
        'subphases.*.name'       => 'required|in:APS,APD,DCE,PE',
        'subphases.*.date_debut' => 'nullable|date',
        'subphases.*.date_fin'   => 'nullable|date',
        'subphases.*.checkList'  => 'nullable',

        // Seances
        'subphases.*.seances'              => 'nullable|array',
        'subphases.*.seances.*.id'         => 'nullable|integer',
        'subphases.*.seances.*.objet'      => 'nullable|string',
        'subphases.*.seances.*.date_debut' => 'nullable|date',
        'subphases.*.seances.*.date_fin'   => 'nullable|date',
        'subphases.*.seances.*.duree'      => 'nullable',
        'subphases.*.seances.*.agents'     => 'nullable',
        'subphases.*.seances.*.documents'  => 'nullable',
    ]);

    $project = $this->service->getoneProjectById($projectId);
    if (!$project) {
        return response()->json(['error' => 'Project not found'], 404);
    }

    try {
        $phaseEtude = DB::transaction(function () use ($request, $validated, $project) {

            // =============================
            // 1. PHASE ÉTUDE
            // =============================
            $phaseEtude = ProjectphaseEtude::updateOrCreate(
                ['project_id' => $project->id],
                [
                    'Agent_Projet'       => $validated['Agent_Projet'] ?? null,
                    'Dessin_Tech'        => $validated['Dessin_Tech'] ?? null,
                    'Agent_Verification' => $validated['Agent_Verification'] ?? null,
                    'Date_Debut_phase'   => $validated['Date_Debut_phase'] ?? null,
                    'Date_Fin_phase'     => $validated['Date_Fin_phase'] ?? null,
                    'Numero_Marche'      => $validated['Numero_Marche'] ?? null,
                    'Montant_Marche'     => $validated['Montant_Marche'] ?? null,
                    'evaluation'         => $validated['evaluation'] ?? null,
                    'commentaire'        => $validated['commentaire'] ?? null,
                    'Agents_externes'    => isset($validated['Agents_externes'])
                        ? $this->decodeJsonField($validated['Agents_externes'])
                        : null,
                ]
            );

            // =============================
            // 2. RÉUNIONS
            // =============================
            $keptMeetingIds = [];

            foreach ($validated['meetings'] ?? [] as $meetingData) {
                $meetingData = (array) $meetingData;

                $meetingToSave = [
                    'Date_Reunion' => $meetingData['Date_Reunion'] ?? null,
                    'Lieu_Reunion' => $meetingData['Lieu_Reunion'] ?? null,
                    'Object'       => $meetingData['Object'] ?? null,
                    'presents'     => $meetingData['presents'] ?? null,
                ];

                if (($meetingData['Doc'] ?? null) instanceof UploadedFile) {
                    $meetingToSave['Doc'] = $this->storeMeetingDocument($meetingData['Doc'], $project->id);
                } elseif (!empty($meetingData['Doc_url'])) {
                    $meetingToSave['Doc'] = $meetingData['Doc_url'];
                }

                // Recherche limitée aux réunions de CETTE phase (empêche de modifier celles d'un autre projet)
                $meeting = !empty($meetingData['id'])
                    ? $phaseEtude->moMeetings()->find($meetingData['id'])
                    : null;

                if ($meeting) {
                    $meeting->update($meetingToSave);
                } else {
                    $meeting = $phaseEtude->moMeetings()->create($meetingToSave);
                }

                $keptMeetingIds[] = $meeting->id;
            }

            $phaseEtude->moMeetings()->whereNotIn('id', $keptMeetingIds)->delete();

            // =============================
            // 3. SOUS-PHASES + SÉANCES
            // =============================
            $processedNames = [];

            foreach ($validated['subphases'] ?? [] as $index => $subphaseData) {
                $subphaseData = (array) $subphaseData;
                $name = $subphaseData['name'];

                // Une seule sous-phase par nom (contrainte unique projectphase_etude_id + name)
                if (isset($processedNames[$name])) {
                    continue;
                }
                $processedNames[$name] = true;

                // Upsert sur la clé métier (phase + nom) : on ne dépend plus de l'id envoyé par le client
                $subphase = $phaseEtude->subphases()->updateOrCreate(
                    ['name' => $name],
                    [
                        'date_debut' => $subphaseData['date_debut'] ?? null,
                        'date_fin'   => $subphaseData['date_fin'] ?? null,
                        'checkList'  => $this->decodeJsonField($subphaseData['checkList'] ?? null),
                    ]
                );

                // ---------- Séances ----------
                $keptSeanceIds = [];

                foreach ($subphaseData['seances'] ?? [] as $sIndex => $seanceData) {
                    $seanceData = (array) $seanceData;

                    $seanceDocuments = $this->decodeJsonField($seanceData['documents'] ?? null);

                    $files = $request->file("subphases.$index.seances.$sIndex.new_documents") ?? [];
                    foreach ((array) $files as $file) {
                        if ($file instanceof UploadedFile && $file->isValid()) {
                            $seanceDocuments[] = [
                                'name' => $file->getClientOriginalName(),
                                'url'  => $this->storeSubphaseDocument($file, $project->id, $name),
                            ];
                        }
                    }

                    $seanceToSave = [
                        'objet'      => $seanceData['objet'] ?? null,
                        'date_debut' => $seanceData['date_debut'] ?? null,
                        'date_fin'   => $seanceData['date_fin'] ?? null,
                        'duree'      => $seanceData['duree'] ?? null,
                        'agents'     => $this->decodeJsonField($seanceData['agents'] ?? null),
                        'documents'  => $seanceDocuments,
                    ];

                    // Recherche limitée aux séances de CETTE sous-phase
                    $seance = !empty($seanceData['id'])
                        ? $subphase->seances()->find($seanceData['id'])
                        : null;

                    if ($seance) {
                        $seance->update($seanceToSave);
                    } else {
                        $seance = $subphase->seances()->create($seanceToSave);
                    }

                    $keptSeanceIds[] = $seance->id;
                }

                $subphase->seances()->whereNotIn('id', $keptSeanceIds)->delete();
            }

            return $phaseEtude;
        });

        $phaseEtude->load(['moMeetings', 'subphases.seances']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Saved successfully',
            'data'    => [
                'phase_etude' => $phaseEtude,
                'meetings'    => $phaseEtude->moMeetings,
                'subphases'   => $phaseEtude->subphases,
            ],
        ], 200);

    } catch (\Throwable $e) {
        Log::error('storePhaseEtudeWithMeetings failed', [
            'project_id' => $projectId,
            'message'    => $e->getMessage(),
            'trace'      => $e->getTraceAsString(),
        ]);

        return response()->json([
            'status'  => 'error',
            'message' => 'Failed to save',
            // Ne jamais exposer le SQL en production
            'error'   => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
}

/**
 * Accepte un tableau ou une chaîne JSON, renvoie toujours un tableau.
 */
private function decodeJsonField(mixed $value, array $default = []): array
{
    if (is_array($value)) {
        return $value;
    }
    if (!is_string($value) || $value === '') {
        return $default;
    }
    $decoded = json_decode($value, true);

    return is_array($decoded) ? $decoded : $default;
}

private function storeSubphaseDocument(UploadedFile $file, $projectId, $subphaseName): string
{
  $project = $this->service->getoneProjectByID_Not_UUID($projectId);
  $project_UUID = $project['uuid'] ?? null;

    $destination = public_path("documents/projects/{$project_UUID}/PhaseEtude/subphases/{$subphaseName}");

    // Create directory if it doesn't exist
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate unique filename
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    
    // Move the file
    $file->move($destination, $filename);

    return "documents/projects/{$project_UUID}/PhaseEtude/subphases/{$subphaseName}/{$filename}";
}

private function deleteMeetingDocument(string $filePath): bool
{
    $fullPath = public_path($filePath);
    if (File::exists($fullPath)) {
        return File::delete($fullPath);
    }
    return false;
}
/**
 * Store meeting document and return the path
 * 
 * @param UploadedFile $file
 * @param int $projectId
 * @return string
 */
private function storeMeetingDocument(UploadedFile $file, $projectId): string
{
      $project = $this->service->getoneProjectByID_Not_UUID($projectId);
  $project_UUID = $project['uuid'] ?? null;
    $destination = public_path("documents/projects/{$project_UUID}/PhaseEtude/meetings");
    if (!file_exists($destination)) {
        mkdir($destination, 0777, true);
    }

    $file->move($destination, $file->getClientOriginalName());

    return "documents/projects/{$project_UUID}/PhaseEtude/meetings/" . $file->getClientOriginalName();
}
public function deleteMeetingWithDocument($meetingId): JsonResponse
{
    try {
        $meeting = MO_Meeting::find($meetingId);
        
        if (!$meeting) {
            return response()->json([
                'status' => 'error',
                'message' => 'Meeting not found'
            ], 404);
        }

        // Delete the associated document file if it exists
        if ($meeting->Doc) {
            $this->deleteMeetingDocument($meeting->Doc);
        }

        // Delete the meeting record
        $meeting->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Meeting and associated document deleted successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete meeting',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function getPhaseEtudeDetails($projectId)
{
    try {
        // Find the project phase étude with its meetings
        $phaseEtude = ProjectphaseEtude::with('moMeetings','subphases.seances')
            ->where('project_id', $projectId)
            ->first();

        if (!$phaseEtude) {
            return response()->json([
                'status' => 'success',
                'data' => null,
                'message' => 'No phase étude details found for this project'
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'data' => $phaseEtude,
            'message' => 'Phase étude details retrieved successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve phase étude details',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function viewSubphaseDocument($projectId, $subphaseName, $filename)
{
      $project = $this->service->getoneProjectByID_Not_UUID($projectId);
  $project_UUID = $project['uuid'] ?? null;
    try {
        // Construct the full file path
        $filePath = public_path("documents/projects/{$project_UUID}/PhaseEtude/subphases/{$subphaseName}/{$filename}");

        // Check if file exists
        if (!file_exists($filePath)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Document not found'
            ], 404);
        }

        // Determine the MIME type
        $mimeType = mime_content_type($filePath);
        
        // Return the file as a response
        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve document',
            'error' => $e->getMessage()
        ], 500);
    }
}
//___________________________AUTORISATION - COMMISIONS___________________________________________________________
public function createAutorisationWithCommissions(Request $request, $projectId): JsonResponse
{
     
    try {  \Log::info('Project ID data:', ['projectId' => $projectId]);
        // Validate the request
        $validated = $request->validate([
              'Date_Depot_Autorisation' => 'nullable|date',
            'Date_Avis_Favorable' => 'nullable|date',
            'Date_Recuperation_Autorisation' => 'nullable|date',
            'Num_Autorisation' => 'nullable|string',
            'Doc_Autorisation' => 'nullable|file',
            'Doc_ODP' => 'nullable|file',
            'Docs_Depose' => 'nullable',
            'Docs_supplementaire' => 'nullable',
            'commissions' => 'nullable',
            'commissions.*.Date_Comision' => 'nullable|date',
            'commissions.*.Agents_Admin' => 'nullable',
            'commissions.*.PV' => 'nullable|file',
        ]);

        $project = $this->service->getoneProjectById($projectId);
        if (!$project) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        // Create or update the Autorisation
        $autorisationData = [
            'Date_Depot_Autorisation' => $validated['Date_Depot_Autorisation'] ?? null,
            'Date_Avis_Favorable' => $validated['Date_Avis_Favorable'] ?? null,
            'Date_Recuperation_Autorisation' => $validated['Date_Recuperation_Autorisation'] ?? null,
            'Num_Autorisation' => $validated['Num_Autorisation'] ?? null,
            'Docs_Depose' => isset($validated['Docs_Depose']) ? json_decode($validated['Docs_Depose'], true) : null,
            'Docs_supplementaire' => isset($validated['Docs_supplementaire']) ? json_decode($validated['Docs_supplementaire'], true) : null,
        ];

        // Handle file uploads for Autorisation
      if ($request->hasFile('Doc_Autorisation')) {
    // Get the existing autorisation if it exists
    $autorisation = Autorisation::where('project_id', $project->id)->first();
    $oldPath = $autorisation->Doc_Autorisation ?? null;
    $path = $this->storeAutorisationDocument($request->file('Doc_Autorisation'), $projectId, $oldPath);
    $autorisationData['Doc_Autorisation'] = $path;
}
if ($request->hasFile('Doc_ODP')) {
    $autorisation = Autorisation::where('project_id', $project->id)->first();
    $oldPath = $autorisation->Doc_ODP ?? null;
    $path = $this->storeAutorisationDocument($request->file('Doc_ODP'), $projectId, $oldPath);
    $autorisationData['Doc_ODP'] = $path;
}

        $autorisation = Autorisation::updateOrCreate(
            ['project_id' => $project->id],
            $autorisationData
        );

        // Handle commissions
        $existingCommissionIds = [];
        $createdCommissions = [];

        foreach ($validated['commissions'] ?? [] as $commissionData) {
            $commissionData = (array) $commissionData;
            
            $commissionDataToSave = [
                'Date_Comision' => $commissionData['Date_Comision'] ?? null,
                'Agents_Admin' => $commissionData['Agents_Admin'] ?? null,
            ];


            // Handle PV file upload
           if (isset($commissionData['PV']) && $commissionData['PV'] instanceof UploadedFile) {
    // Get the old file path if this is an update
    $oldPath = null;
    if (isset($commissionData['id'])) {
        $existingCommission = Commision::find($commissionData['id']);
        $oldPath = $existingCommission->PV ?? null;
    }
    
    $path = $this->storeCommissionDocument($commissionData['PV'], $projectId, $oldPath);
    $commissionDataToSave['PV'] = $path;
} elseif (isset($commissionData['PV_url'])) {
    // If no new file but existing path, keep the existing path
    $commissionDataToSave['PV'] = $commissionData['PV_url'];
}

            if (isset($commissionData['id'])) {
                $commission = Commision::find($commissionData['id']);
                if ($commission) {
                    $commission->update($commissionDataToSave);
                    $existingCommissionIds[] = $commission->id;
                    $createdCommissions[] = $commission;
                }
            } else {
                $commission = $autorisation->Commision()->create($commissionDataToSave);
                $createdCommissions[] = $commission;
                $existingCommissionIds[] = $commission->id;
            }
        }

        // Delete removed commissions
        Commision::where('autorisation_id', $autorisation->id)
            ->whereNotIn('id', $existingCommissionIds)
            ->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Autorisation with commissions created/updated successfully',
            'data' => [
                'autorisation' => $autorisation,
                'commissions' => $createdCommissions
            ]
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to create/update autorisation with commissions',
            'error' => $e->getMessage()
        ], 500);
    }
}

private function storeAutorisationDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
 
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/autorisations");

    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/autorisations/{$filename}";
}
private function storeCommissionDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{  
     

    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/autorisations/commissions");

    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/autorisations/commissions/{$filename}";
}


public function deleteCommission($commissionId): JsonResponse
{
    try {
        $commission = Commision::find($commissionId);
        
        if (!$commission) {
            return response()->json([
                'status' => 'error',
                'message' => 'Commission not found'
            ], 404);
        }

        // Delete the associated PV file if it exists
        if ($commission->PV) {
            $this->deleteCommissionDocument($commission->PV);
        }

        // Delete the commission record
        $commission->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Commission and associated document deleted successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete commission',
            'error' => $e->getMessage()
        ], 500);
    }
}
private function deleteCommissionDocument(string $filePath): bool
{
    $fullPath = public_path($filePath);
    if (File::exists($fullPath)) {
        return File::delete($fullPath);
    }
    return false;
}
public function viewAutorisationDocument($projectId, $filename)
{
    $project = $this->service->getoneProjectByID_Not_UUID($projectId);
    $project_UUID = $project['uuid'] ?? null;

    try {
        $filePath = public_path("documents/projects/{$project_UUID}/autorisations/{$filename}");

        if (!file_exists($filePath)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Document not found'
            ], 404);
        }

        return response()->file($filePath);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve document',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function viewCommissionPV($projectId, $filename)
{
    $project = $this->service->getoneProjectByID_Not_UUID($projectId);
    $project_UUID = $project['uuid'] ?? null;

    try {
        $filePath = public_path("documents/projects/{$project_UUID}/autorisations/commissions/{$filename}");

        if (!file_exists($filePath)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Document not found'
            ], 404);
        }

        return response()->file($filePath);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve document',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function getAutorisationDetails($projectId)
{
    try {
        // Find the autorisation with its commissions
        $autorisation = Autorisation::with('Commision')
            ->where('project_id', $projectId)
            ->first();

        if (!$autorisation) {
            return response()->json([
                'status' => 'success',
                'data' => null,
                'message' => 'No autorisation details found for this project'
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'data' => $autorisation,
            'message' => 'Autorisation details retrieved successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve autorisation details',
            'error' => $e->getMessage()
        ], 500);
    }
}

/**
 * Delete a document if it exists
 */
private function deleteDocumentIfExists(?string $filePath): bool
{
    if ($filePath && File::exists(public_path($filePath))) {
        return File::delete(public_path($filePath));
    }
    return false;
}



//ProjectIntervenants 
 //CreateOrUpdateIntervenants FOR PROJECT
public function updateProjectIntervenants(Request $request, $uuid): JsonResponse
{
    try {
        // Manually validate the request data
        $validator = Validator::make($request->all(), [
            'intervenant_details' => 'required|array',
            'intervenant_details.*.intervenant_id' => 'nullable|exists:_intervenants,id',
            'intervenant_details.*.intervenantName' => 'required_without:intervenant_details.*.intervenant_id|string',
            'intervenant_details.*.intervenantType' => 'required_without:intervenant_details.*.intervenant_id|string',
            'intervenant_details.*.Denomination' => 'nullable|string',
            'intervenant_details.*.RC' => 'nullable|string',
            'intervenant_details.*.CIN' => 'nullable|string',
            'intervenant_details.*.Contact' => 'nullable|string',
            'intervenant_details.*.LettreAffectation' => 'nullable|string',
            'intervenant_details.*.Agrement' => 'nullable|string',
            'intervenant_details.*.Convention_Mo' => 'nullable|string',
            'intervenant_details.*.DebutAssurance' => 'nullable|date',
            'intervenant_details.*.FinAssurance' => 'nullable|date',
            'intervenant_details.*.NumPolice' => 'nullable|string',
            'intervenant_details.*.Assurance' => 'nullable|string',
            'intervenant_details.*.TypePersone' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();
        $project = $this->service->getoneProjectById($uuid);

        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        // Rest of your method remains the same...
        $intervenantIds = [];

        foreach ($validated['intervenant_details'] ?? [] as $detail) {
            $intervenantId = $detail['intervenant_id'] ?? null;

            // Case 1: Create a new intervenant if no id is provided.
            if (!$intervenantId) {
                // Check if an intervenant with the same name and type already exists.
                $existingIntervenant = \App\Models\Intervenant::where('intervenantName', $detail['intervenantName'])
                    ->where('intervenantType', $detail['intervenantType'])
                    ->first();

                if ($existingIntervenant) {
                    $intervenantId = $existingIntervenant->id;
                } else {
                    $newIntervenant = \App\Models\Intervenant::create([
                        'intervenantName' => $detail['intervenantName'],
                        'intervenantType' => $detail['intervenantType'],
                    ]);
                    $intervenantId = $newIntervenant->id;
                }
            }

            $intervenantIds[] = $intervenantId;

            // Prepare pivot data.
            $pivotData = collect($detail)->only([
                'TypePersone', 'Denomination', 'RC', 'CIN', 'Contact',
                'LettreAffectation','Agrement','Convention_Mo', 'DebutAssurance', 'FinAssurance',
                'NumPolice', 'Assurance'
            ])->filter()->toArray();

            // Update or create pivot record
            if ($project->intervenants()->where('intervenant_id', $intervenantId)->exists()) {
                // Only update if there is data in the pivotData array
                if (!empty($pivotData)) {
                    $project->intervenants()->updateExistingPivot($intervenantId, $pivotData);
                }
            } else {
                // Attach the new intervenant with pivot data
                $project->intervenants()->attach($intervenantId, $pivotData);
            }
        }

        // Remove intervenants not included in the current request.
        $project->intervenants()->sync($intervenantIds);

        $project->load('intervenants');

        return response()->json([
            'status' => 'success',
            'message' => 'Project intervenants updated successfully',
            'data' => $project
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in updateProjectIntervenants: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to update project intervenants',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function uploadIntervenantFiles(Request $request, $projectUuid, $intervenantId)
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }
        
        $pivotData = [];
        
        // Get existing pivot record to retrieve old file paths
        $existingPivot = DB::table('intervenant_project')
            ->where('project_id', $project->id)
            ->where('intervenant_id', $intervenantId)
            ->first();
        
        // Handle LettreAffectation file upload
        if ($request->hasFile('LettreAffectation')) {
            $file = $request->file('LettreAffectation');
            $oldFilePath = $existingPivot->LettreAffectation ?? null;
            $pivotData['LettreAffectation'] = $this->storeLetterAffectation_OF_IntervenantsDocument($file, $projectUuid, $oldFilePath);
        }

        // Handle Assurance file upload
        if ($request->hasFile('Assurance')) {
            $file = $request->file('Assurance');
            $oldFilePath = $existingPivot->Assurance ?? null;
            $pivotData['Assurance'] = $this->storeAssuranceDocument($file, $projectUuid, $oldFilePath);
        }
          // Handle Agrement file upload
        if ($request->hasFile('Agrement')) {
            $file = $request->file('Agrement');
            $oldFilePath = $existingPivot->Agrement ?? null;
            $pivotData['Agrement'] = $this->storeAgrementDocument($file, $projectUuid, $oldFilePath);
        }
           // Handle Convention_Mo file upload
        if ($request->hasFile('Convention_Mo')) {
            $file = $request->file('Convention_Mo');
            $oldFilePath = $existingPivot->Convention_Mo ?? null;
            $pivotData['Convention_Mo'] = $this->storeConvention_MoDocument($file, $projectUuid, $oldFilePath);
        }
        if (!empty($pivotData)) {
            $project->intervenants()->updateExistingPivot($intervenantId, $pivotData);
        }
        
        return response()->json([
            'status' => 'success',
            'message' => 'Files uploaded successfully'
        ], 200);
        
    } catch (\Exception $e) {
        Log::error('Error in uploadIntervenantFiles: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to upload files',
            'error' => $e->getMessage()
        ], 500);
    }
}


private function storeAssuranceDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/Chantiers/Intervenants/assurances");
    
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/Intervenants/assurances/{$filename}";
}
private function storeAgrementDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/Chantiers/Intervenants/Agrements");
    
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/Intervenants/Agrements/{$filename}";
}
private function storeConvention_MoDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/Chantiers/Intervenants/Conventions_Mo");
    
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/Intervenants/Conventions_Mo/{$filename}";
}

private function storeLetterAffectation_OF_IntervenantsDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/Chantiers/Intervenants/lettresAffectation");

    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/Intervenants/lettresAffectation/{$filename}";
}

// Get project intervenants
public function getProjectIntervenants($uuid): JsonResponse
{
    try {
        $project = $this->service->getoneProjectById($uuid);
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        // Load intervenants with pivot data
        $intervenants = $project->intervenants()->withPivot([
            'TypePersone',
            'Denomination',
            'RC',
            'CIN',
            'Contact',
            'LettreAffectation',
            'Agrement',
            'Convention_Mo',
            'DebutAssurance',
            'FinAssurance',
            'NumPolice',
            'Assurance'
        ])->get();

        return response()->json([
            'status' => 'success',
            'data' => $intervenants
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve project intervenants',
            'error' => $e->getMessage()
        ], 500);
    }
}

//phase chantier with project

 //create or update phase chantier responsables with project 
public function createOrUpdateChantierWithResponsables(Request $request, $projectUuid): JsonResponse
{
    try {
        // Validate the request
        $validated = $request->validate([
            // ResponsableChantier fields
            'responsables' => 'nullable|array',
            'responsables.*.id' => 'nullable|exists:responsable_chantiers,id',
            'responsables.*.TypePersone' => 'required|in:Personne physique,Personne morale',
            'responsables.*.Representant' => 'nullable|string',
            'responsables.*.Denomination' => 'nullable|string', //this field is used for the nom&prenom and denomination beacause we have a condition someytime we display denomination and sometimes we display nom&prenom
            'responsables.*.RC' => 'nullable|string',
            'responsables.*.CIN' => 'nullable|string',
            'responsables.*.Contact' => 'nullable|string',
            'responsables.*.LettreAffectation' => 'nullable|string',
            'responsables.*.DebutAssurance' => 'nullable|date',
            'responsables.*.FinAssurance' => 'nullable|date',
            'responsables.*.NumPolice' => 'nullable|string',
            'responsables.*.Assurance' => 'nullable|string',
        ]);

        // Find the project
        $project = $this->service->getoneProjectById($projectUuid);
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        // Create or update Chantier
        $chantierData = $validated['chantier_data'] ?? [];
        
        $chantier = null;
        if ($project->chantier_id) {
            // Update existing chantier
            $chantier = Chantier::find($project->chantier_id);
            if ($chantier && !empty($chantierData)) {
                $chantier->update($chantierData);
            }
        } else {
            // Create new chantier if data provided
            if (!empty($chantierData)) {
                $chantier = Chantier::create($chantierData);
                // Update project with chantier_id
                $project->update(['chantier_id' => $chantier->id]);
            }
        }

        // If no chantier exists and no data provided, create empty chantier
        if (!$chantier) {
            $chantier = Chantier::create([]);
            $project->update(['chantier_id' => $chantier->id]);
        }

        // Handle ResponsableChantier records
        $existingResponsableIds = [];
        $createdResponsables = [];

        foreach ($validated['responsables'] ?? [] as $responsableData) {
            $responsableData = (array) $responsableData;

            $responsableDataToSave = [
                'chantier_id' => $chantier->id,
                'TypePersone' => $responsableData['TypePersone'],
                'Denomination' => $responsableData['Denomination'] ?? null,
                'Representant' => $responsableData['Representant'] ?? null,
                'RC' => $responsableData['RC'] ?? null,
                'CIN' => $responsableData['CIN'] ?? null,
                'Contact' => $responsableData['Contact'] ?? null,
                'LettreAffectation' => $responsableData['LettreAffectation'] ?? null,
                'DebutAssurance' => $responsableData['DebutAssurance'] ?? null,
                'FinAssurance' => $responsableData['FinAssurance'] ?? null,
                'NumPolice' => $responsableData['NumPolice'] ?? null,
                'Assurance' => $responsableData['Assurance'] ?? null,
            ];

            if (isset($responsableData['id']) && $responsableData['id']) {
                // Update existing responsable
                $responsable = ResponsableChantier::find($responsableData['id']);
                if ($responsable && $responsable->chantier_id == $chantier->id) {
                    $responsable->update($responsableDataToSave);
                    $existingResponsableIds[] = $responsable->id;
                    $createdResponsables[] = $responsable;
                }
            } else {
                // Create new responsable
                $responsable = ResponsableChantier::create($responsableDataToSave);
                $createdResponsables[] = $responsable;
                $existingResponsableIds[] = $responsable->id;
            }
        }

        // Delete responsables that were removed (not in the current request)
        if (!empty($existingResponsableIds)) {
            ResponsableChantier::where('chantier_id', $chantier->id)
                ->whereNotIn('id', $existingResponsableIds)
                ->delete();
        } else {
            // If no responsables provided, delete all existing ones
            ResponsableChantier::where('chantier_id', $chantier->id)->delete();
        }

        // Load the chantier with its responsables for response
        $chantier->load('ResponsableChantier');

        return response()->json([
            'status' => 'success',
            'message' => 'Chantier with responsables created/updated successfully',
            'data' => [
                'chantier' => $chantier,
                'responsables' => $createdResponsables,
                'project' => $project->fresh()
            ]
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error in createOrUpdateChantierWithResponsables: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to create/update chantier with responsables',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function updateEvaluation(Request $request, $id)
{
    // Validate input
    $validated = $request->validate([
        'evaluation' => 'required|numeric',
        'commentaire' => 'nullable|string'
    ]);

    // Find chantier
    $chantier = Chantier::find($id);

    if (!$chantier) {
        return response()->json([
            'message' => 'Chantier not found'
        ], 404);
    }

    // Update fields
    $chantier->evaluation = $validated['evaluation'];
    $chantier->commentaire = $validated['commentaire'] ?? null;

    $chantier->save();

    return response()->json([
        'message' => 'Evaluation updated successfully',
        'data' => $chantier
    ], 200);
}
public function uploadResponsableChantierFiles(Request $request, $projectUuid, $responsableId)
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        if (!$project->chantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project chantier not found'
            ], 404);
        }
        
        // Find the responsable chantier
        $responsable = ResponsableChantier::where('id', $responsableId)
            ->where('chantier_id', $project->chantier->id)
            ->first();
            
        if (!$responsable) {
            return response()->json([
                'status' => 'error',
                'message' => 'Responsable chantier not found'
            ], 404);
        }
        
        $updateData = [];
        
        // Handle LettreAffectation file upload
        if ($request->hasFile('LettreAffectation')) {
            $file = $request->file('LettreAffectation');
            $oldFilePath = $responsable->LettreAffectation;
            $updateData['LettreAffectation'] = $this->storeLetterAffectation_OF_ResponsableChantierDocument($file, $projectUuid, $oldFilePath);
        }

        // Handle Assurance file upload
        if ($request->hasFile('Assurance')) {
            $file = $request->file('Assurance');
            $oldFilePath = $responsable->Assurance;
            $updateData['Assurance'] = $this->storeAssuranceResponsableChantierDocument($file, $projectUuid, $oldFilePath);
        }
        
        if (!empty($updateData)) {
            $responsable->update($updateData);
        }
        
        return response()->json([
            'status' => 'success',
            'message' => 'Files uploaded successfully',
            'data' => $responsable->fresh()
        ], 200);
        
    } catch (\Exception $e) {
        Log::error('Error in uploadResponsableChantierFiles: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to upload files',
            'error' => $e->getMessage()
        ], 500);
    }
}


private function storeAssuranceResponsableChantierDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/Chantiers/ResponsablesChantier/assurances");
    
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/ResponsablesChantier/assurances/{$filename}";
}

private function storeLetterAffectation_OF_ResponsableChantierDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/Chantiers/ResponsablesChantier/lettresAffectation");

    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/ResponsablesChantier/lettresAffectation/{$filename}";
}














/**
 * Get chantier details with responsables for a project
 */
public function getChantierDetails($projectUuid): JsonResponse
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        $chantier = null;
        if ($project->chantier_id) {
            $chantier = Chantier::with('ResponsableChantier')->find($project->chantier_id);
        }

        return response()->json([
            'status' => 'success',
            'data' => $chantier,
            'message' => $chantier ? 'Chantier details retrieved successfully' : 'No chantier found for this project'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve chantier details',
            'error' => $e->getMessage()
        ], 500);
    }
    }

//Assurance chantier with chantier
   //Create Or Update Assurance Chantier with Project

public function createOrUpdateAssurancesChantier(Request $request, $projectUuid): JsonResponse
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);

        if (!$project || !$project->chantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project or its chantier not found'
            ], 404);
        }

        $data = $request->validate([
            'assurances' => 'required|array',
            'assurances.*.id' => 'sometimes|integer|exists:assurance_chantiers,id',
            'assurances.*.Assurance' => 'nullable|string|max:255',
            'assurances.*.NumPolice' => 'nullable|string|max:255',
            'assurances.*.DebutAssurance' => 'nullable|date',
            'assurances.*.FinAssurance' => 'nullable|date',
        ]);

        $chantier = $project->chantier;
        $assurancesProcessed = [];
        $keptIds = [];

        foreach ($data['assurances'] as $assuranceData) {
            if (isset($assuranceData['id'])) {
                // Update existing
                $assurance = $chantier->AssuranceChantier()->findOrFail($assuranceData['id']);
                $assurance->update($assuranceData);
                $keptIds[] = $assurance->id;
            } else {
                // Create new
                $assurance = $chantier->AssuranceChantier()->create($assuranceData);
                $keptIds[] = $assurance->id;
            }
            $assurancesProcessed[] = $assurance;
        }

        if (!empty($keptIds)) {
            $chantier->AssuranceChantier()
                ->whereNotIn('id', $keptIds)
                ->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Assurances Chantier processed successfully',
            'data' => $assurancesProcessed
        ], 200);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'One or more assurances not found',
            'error' => $e->getMessage()
        ], 404);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to process Assurances Chantier',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function uploadAssurancesChantierFiles(Request $request, $projectUuid, $AssuranceChantierId)
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);

        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        if (!$project->chantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project chantier not found'
            ], 404);
        }

        // Find assurance chantier
        $AssuranceChantier = AssuranceChantier::where('id', $AssuranceChantierId)
            ->where('chantier_id', $project->chantier->id)
            ->first();

        if (!$AssuranceChantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Assurance chantier not found'
            ], 404);
        }

        $updateData = [];

        // Handle Assurance file upload
        if ($request->hasFile('Assurance')) {
            $file = $request->file('Assurance');
            $oldFilePath = $AssuranceChantier->Assurance;
            $updateData['Assurance'] = $this->storeAssurance_AssuranceChantierDocument(
                $file,
                $projectUuid,
                $oldFilePath
            );
        }

        if (!empty($updateData)) {
            $AssuranceChantier->update($updateData);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Files uploaded successfully',
            'data'    => $AssuranceChantier->fresh() 
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error in uploadAssurancesChantierFiles: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to upload files', 
            'error' => $e->getMessage()
        ], 500);
    }
}


private function storeAssurance_AssuranceChantierDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/Chantiers/AssuranceChantier/assurances");
    
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/AssuranceChantier/assurances/{$filename}";
}






//get Assurances Chantiers
public function getAssurancesChantiers($projectUuid): JsonResponse
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        $chantier = null;
        if ($project->chantier_id) {
            $chantier = AssuranceChantier::where('chantier_id', $project->chantier_id)->get();
        }

        return response()->json([
            'status' => 'success',
            'data' => $chantier,
            'message' => $chantier ? 'Assurances Chantier details retrieved successfully' : 'No Assurances Chantier found for this project'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve chantier details',
            'error' => $e->getMessage()
        ], 500);
    }
    }

//Timing chantier with chantier

  // Create or update TimingChantier
public function createOrUpdateTimingChantier(Request $request, $projectUuid): JsonResponse
{
    \Log::info('Request data: ', $request->all());

    try {
        // Validate the request data
        $validatedData = $request->validate([
            'DateOuverture' => 'nullable|date',
            'DateFinTravaux' => 'nullable|date',
            'Date_Recuperation_provisoire' => 'nullable|date',
            'PV_provisoire' => 'nullable|string',
            'Date_Recuperation_definitive' => 'nullable|date',
            'PV_definitive' => 'nullable|string',
            'arrets' => 'nullable|array',
            'arrets.*.DateArret' => 'nullable|date',
            'arrets.*.DateReprise' => 'nullable|date',
            'arrets.*.Motif' => 'nullable|string',
            'arrets.*.Nbr_jours_arret' => 'nullable',
            'arrets.*.PV' => 'nullable|string',
            'arrets.*.id' => 'nullable|integer|exists:arret_chantiers,id',
        ]);

        // Find the project by UUID
        $project = $this->service->getoneProjectById($projectUuid);
        $chantier = $project->chantier;

        DB::beginTransaction();

        // Create or update the TimingChantier
        $timingChantier = TimingChantier::updateOrCreate(
            ['chantier_id' => $chantier->id],
            [
                'DateOuverture' => $validatedData['DateOuverture'] ?? null,
                'DateFinTravaux' => $validatedData['DateFinTravaux'] ?? null,
                'Date_Recuperation_provisoire' => $validatedData['Date_Recuperation_provisoire'] ?? null,
                'PV_provisoire' => $validatedData['PV_provisoire'] ?? null,
                'Date_Recuperation_definitive' => $validatedData['Date_Recuperation_definitive'] ?? null,
                'PV_definitive' => $validatedData['PV_definitive'] ?? null,
            ]
        );

        // Handle ArretChantier records if provided
        if (isset($validatedData['arrets']) && is_array($validatedData['arrets'])) {
            $arretIds = [];
            
            // Get existing arrets before modification
            $existingArrets = ArretChantier::where('timing_chantier_id', $timingChantier->id)->get();
            $arretsToDelete = $existingArrets->pluck('id')->toArray();
            
            foreach ($validatedData['arrets'] as $index => $arretData) {
                // Skip if DateArret is not provided
                if (empty($arretData['DateArret'])) {
                    continue;
                }

                if (!empty($arretData['id'])) {
                    $arretChantier = ArretChantier::where('timing_chantier_id', $timingChantier->id)
                        ->where('id', $arretData['id'])
                        ->first();

                    if ($arretChantier) {
                        // Remove from delete list since it's being kept
                        $arretsToDelete = array_diff($arretsToDelete, [$arretData['id']]);
                        
                        // Check if PV is being removed (set to null or empty)
                        if (($arretData['PV'] === null || $arretData['PV'] === '') && $arretChantier->PV) {
                            // Delete the old file
                            $this->deleteDocumentIfExists($arretChantier->PV);
                        }
                        
                        $arretChantier->update([
                            'DateArret' => $arretData['DateArret'],
                            'DateReprise' => $arretData['DateReprise'] ?? null,
                            'Motif' => $arretData['Motif'] ?? null,
                            'Nbr_jours_arret' => $arretData['Nbr_jours_arret'] ?? 0,
                            'PV' => $arretData['PV'] ?? null,
                        ]);
                    }
                } else {
                    $arretChantier = ArretChantier::create([
                        'timing_chantier_id' => $timingChantier->id,
                        'DateArret' => $arretData['DateArret'],
                        'DateReprise' => $arretData['DateReprise'] ?? null,
                        'Motif' => $arretData['Motif'] ?? null,
                        'Nbr_jours_arret' => $arretData['Nbr_jours_arret'] ?? 0,
                        'PV' => $arretData['PV'] ?? null,
                    ]);
                }
                $arretIds[] = $arretChantier->id;
            }

            // Delete any arrets that weren't included in the request
            if (!empty($arretsToDelete)) {
                // First, get the arrets to be deleted to access their file paths
                $arretsToDeleteWithFiles = ArretChantier::whereIn('id', $arretsToDelete)->get();
                
                // Delete the associated files
                foreach ($arretsToDeleteWithFiles as $arretToDelete) {
                    if ($arretToDelete->PV) {
                        $this->deleteDocumentIfExists($arretToDelete->PV);
                    }
                }
                
                // Then delete the database records
                ArretChantier::whereIn('id', $arretsToDelete)->delete();
            }
        } else {
            // If no arrets provided, delete all existing ones
            $existingArrets = ArretChantier::where('timing_chantier_id', $timingChantier->id)->get();
            
            foreach ($existingArrets as $existingArret) {
                if ($existingArret->PV) {
                    $this->deleteDocumentIfExists($existingArret->PV);
                }
            }
            
            ArretChantier::where('timing_chantier_id', $timingChantier->id)->delete();
        }

        DB::commit();

        // Load the relationship with arrets for the response
        $timingChantier->load('ArretChantier');
        
        return response()->json([
            'success' => true,
            'message' => 'TimingChantier and associated arrets saved successfully',
            'data' => $timingChantier,
            'arrets' => $timingChantier->ArretChantier
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error creating/updating TimingChantier: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while saving the timing chantier',
            'error' => env('APP_DEBUG') ? $e->getMessage() : 'Internal server error'
        ], 500);
    }
}
public function removeArretChantierPV(Request $request, $projectUuid, $arretChantierId)
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);

        if (!$project || !$project->chantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project or chantier not found'
            ], 404);
        }

        // Find arret chantier
        $arretChantier = ArretChantier::where('id', $arretChantierId)
            ->whereHas('timingChantier.chantier', function($query) use ($project) {
                $query->where('id', $project->chantier->id);
            })
            ->first();

        if (!$arretChantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Arret chantier not found'
            ], 404);
        }

        // Delete the file if it exists
        if ($arretChantier->PV) {
            $this->deleteDocumentIfExists($arretChantier->PV);
        }

        // Update the record to remove the PV path
        $arretChantier->update(['PV' => null]);

        return response()->json([
            'status'  => 'success',
            'message' => 'PV file removed successfully',
            'data'    => $arretChantier->fresh()
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error in removeArretChantierPV: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to remove PV file',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function uploadArretChantierPV(Request $request, $projectUuid, $arretChantierId)
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);

        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        if (!$project->chantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project chantier not found'
            ], 404);
        }

        // Find arret chantier
        $arretChantier = ArretChantier::where('id', $arretChantierId)
            ->whereHas('timingChantier.chantier', function($query) use ($project) {
                $query->where('id', $project->chantier->id);
            })
            ->first();

        if (!$arretChantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Arret chantier not found'
            ], 404);
        }

        // Validate file upload
        $request->validate([
            'PV' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        $updateData = [];

        // Handle PV file upload
        if ($request->hasFile('PV')) {
            $file = $request->file('PV');
            $oldFilePath = $arretChantier->PV;
            $updateData['PV'] = $this->storeArretChantierPVDocument(
                $file,
                $projectUuid,
                $oldFilePath
            );
        }

        if (!empty($updateData)) {
            $arretChantier->update($updateData);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'PV file uploaded successfully',
            'data'    => $arretChantier->fresh() 
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error in uploadArretChantierPV: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to upload PV file', 
            'error' => $e->getMessage()
        ], 500);
    }
}

private function storeArretChantierPVDocument(UploadedFile $file, $projectUuid, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectUuid}/Chantiers/TimingChantier/ArretChantier/PV");
    
    if (!file_exists($destination)) {
        mkdir($destination, 0755, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectUuid}/Chantiers/TimingChantier/ArretChantier/PV/{$filename}";
}


// GetTimingChantierOfProject
public function getTimingChantierOfProject($projectUuid)
{
    $project = $this->service->getoneProjectById($projectUuid);

    if (!$project) {
        return response()->json([
            'success' => false,
            'message' => 'Project not found'
        ], 404);
    }

    $timingChantier = TimingChantier::with(['ArretChantier' => function($query) {
        $query->orderByDesc('created_at');
    }])->where('chantier_id', $project->chantier->id)->first();

    if (!$timingChantier) {
        return response()->json([
            'success' => false,
            'message' => 'TimingChantier not found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $timingChantier
    ], 200);
}

//Visite chantier with chantier

  // Create or update VisiteChantier
public function createOrUpdateVisitesChantier(Request $request, $projectUuid): JsonResponse
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);

        if (!$project || !$project->chantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project or its chantier not found'
            ], 404);
        }

        $data = $request->validate([
            'visites' => 'nullable|array',
            'visites.*.id' => 'nullable',
            'visites.*.Visite_Type' => 'nullable',
            'visites.*.DateVisite' => 'nullable|date',
            'visites.*.FullName_Missionnaire' => 'nullable|string|max:255',
            'visites.*.Objet_Visite' => 'nullable|string|max:500',
            'visites.*.Avancement_Travaux' => 'nullable|string',
            'visites.*.Remarques' => 'nullable|string',
            'visites.*.Presents' => 'nullable|json', // Validate as JSON
        ]);

        $chantier = $project->chantier;
        $visitesProcessed = [];
        $existingVisiteIds = [];

        foreach ($data['visites'] as $visiteData) {
            // Ensure Presents is valid JSON
            if (isset($visiteData['Presents']) && !empty($visiteData['Presents'])) {
                // Validate that it's proper JSON
                json_decode($visiteData['Presents']);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    // If it's not valid JSON, try to encode it
                    $visiteData['Presents'] = json_encode($visiteData['Presents']);
                }
            } else {
                $visiteData['Presents'] = '[]'; // Default to empty array
            }

            if (isset($visiteData['id'])) {
                // Update existing record
                $visite = $chantier->VisiteChantier()->findOrFail($visiteData['id']);
                $visite->update($visiteData);
                $existingVisiteIds[] = $visiteData['id'];
            } else {
                // Create new record
                $visite = $chantier->VisiteChantier()->create($visiteData);
                $existingVisiteIds[] = $visite->id;
            }
            $visitesProcessed[] = $visite;
        }

        // Delete visites that were not included in the request
        $chantier->VisiteChantier()
            ->whereNotIn('id', $existingVisiteIds)
            ->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Visites Chantier processed successfully',
            'data' => $visitesProcessed
        ], 200);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'One or more visites not found',
            'error' => $e->getMessage()
        ], 404);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to process Visites Chantier',
            'error' => $e->getMessage()
        ], 500);
    }
}

// New method to handle file uploads for VisiteChantier
public function uploadVisiteChantierFiles(Request $request, $projectUuid, $visiteId)
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);

        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        if (!$project->chantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project chantier not found'
            ], 404);
        }

        // Find visite chantier
        $visiteChantier = VisiteChantier::where('id', $visiteId)
            ->where('chantier_id', $project->chantier->id)
            ->first();

        if (!$visiteChantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Visite chantier not found'
            ], 404);
        }

        $updateData = [];

        // Handle PV files upload - FIXED: Replace old files
        $pvTypes = ['PV_Manuscrit', 'PV_Reception_Provisoire', 'PV_Reception_Definitive'];
        
        foreach ($pvTypes as $pvType) {
            if ($request->hasFile($pvType)) {
                $file = $request->file($pvType);
                $oldFilePath = $visiteChantier->$pvType;
                
                // Delete old file if it exists
                if ($oldFilePath && file_exists(public_path($oldFilePath))) {
                    unlink(public_path($oldFilePath));
                }
                
                $updateData[$pvType] = $this->storeVisiteChantierDocument(
                    $file,
                    $projectUuid,
                    $visiteId,
                    $pvType
                );
            }
        }

        // Handle photos upload - FIXED: No replacement, always add new photos
        if ($request->hasFile('photos')) {
            $photos = $request->file('photos');
            
            if (is_array($photos)) {
                foreach ($photos as $photo) {
                    if ($photo->isValid()) {
                        $photoPath = $this->storeVisiteChantierPhoto(
                            $photo,
                            $projectUuid,
                            $visiteId
                        );
                        
                        // Create photo record in database
                        PhotosChantier::create([
                            'visite_chantier_id' => $visiteId,
                            'urlPhoto' => $photoPath,
                            'datePhoto' => now()
                        ]);
                    }
                }
            } else {
                if ($photos->isValid()) {
                    $photoPath = $this->storeVisiteChantierPhoto(
                        $photos,
                        $projectUuid,
                        $visiteId
                    );
                    
                    PhotosChantier::create([
                        'visite_chantier_id' => $visiteId,
                        'urlPhoto' => $photoPath,
                        'datePhoto' => now()
                    ]);
                }
            }
        }

        // Handle complementary files upload - FIXED: Proper file replacement
        if ($request->hasFile('complementary_files')) {
            $files = $request->file('complementary_files');
            $titles = $request->input('complementary_titles', []);
            $ids = $request->input('complementary_ids', []);

            // Convert to arrays if they are JSON strings
            if (is_string($titles)) {
                $titles = json_decode($titles, true) ?? [];
            }
            if (is_string($ids)) {
                $ids = json_decode($ids, true) ?? [];
            }

            // Ensure we have arrays
            if (!is_array($files)) {
                $files = [$files];
            }
            if (!is_array($titles)) {
                $titles = [$titles];
            }
            if (!is_array($ids)) {
                $ids = [$ids];
            }

            foreach ($files as $index => $file) {
                if ($file && $file->isValid()) {
                    $title = $titles[$index] ?? $file->getClientOriginalName();
                    $id = $ids[$index] ?? null;

                    if ($id) {
                        // Update existing file - Delete old file first
                        $record = FichiersComplementaire_Chantier::where('id', $id)
                            ->where('visite_chantier_id', $visiteId)
                            ->first();
                        
                        if ($record) {
                            // Delete old file from filesystem
                            if ($record->urlFichier && file_exists(public_path($record->urlFichier))) {
                                unlink(public_path($record->urlFichier));
                            }
                            
                            $filePath = $this->storeVisiteChantierComplementaryFile(
                                $file,
                                $projectUuid,
                                $visiteId
                            );

                            $record->update([
                                'TitreFichier' => $title,
                                'urlFichier' => $filePath
                            ]);
                        }
                    } else {
                        // Create new file record
                        $filePath = $this->storeVisiteChantierComplementaryFile(
                            $file,
                            $projectUuid,
                            $visiteId
                        );

                        FichiersComplementaire_Chantier::create([
                            'visite_chantier_id' => $visiteId,
                            'TitreFichier' => $title,
                            'urlFichier' => $filePath
                        ]);
                    }
                }
            }
        }

        // Handle title updates for existing complementary files (without file upload)
        if ($request->has('complementary_titles')) {
            $titles = $request->input('complementary_titles', []);
            $ids = $request->input('complementary_ids', []);

            // Convert to arrays if they are JSON strings
            if (is_string($titles)) {
                $titles = json_decode($titles, true) ?? [];
            }
            if (is_string($ids)) {
                $ids = json_decode($ids, true) ?? [];
            }

            // Update titles for existing files
            foreach ($ids as $index => $id) {
                if ($id && isset($titles[$index])) {
                    $record = FichiersComplementaire_Chantier::where('id', $id)
                        ->where('visite_chantier_id', $visiteId)
                        ->first();
                    
                    if ($record) {
                        $record->update([
                            'TitreFichier' => $titles[$index]
                        ]);
                    }
                }
            }
        }

        if (!empty($updateData)) {
            $visiteChantier->update($updateData);
        }

        // Load relationships for response
        $visiteChantier->load(['PhotosChantier', 'FichiersComplementaire_Chantier']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Files uploaded successfully',
            'data'    => $visiteChantier
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error in uploadVisiteChantierFiles: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to upload files',
            'error' => $e->getMessage()
        ], 500);
    }
}

private function storeVisiteChantierDocument(UploadedFile $file, $projectId, $visiteId, $documentType): string
{
    $destination = public_path("documents/projects/{$projectId}/Chantiers/Visites/{$visiteId}/{$documentType}");
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/Visites/{$visiteId}/{$documentType}/{$filename}";
}


private function storeVisiteChantierPhoto(UploadedFile $file, $projectId, $visiteId): string
{
    $destination = public_path("documents/projects/{$projectId}/Chantiers/Visites/{$visiteId}/Photos");
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/Visites/{$visiteId}/Photos/{$filename}";
}
private function storeVisiteChantierComplementaryFile(UploadedFile $file, $projectId, $visiteId): string
{
    $destination = public_path("documents/projects/{$projectId}/Chantiers/Visites/{$visiteId}/FichiersComplementaires");
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/Visites/{$visiteId}/FichiersComplementaires/{$filename}";
}
public function deleteVisiteChantierPhoto($projectUuid, $visiteId, $photoId)
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);

        if (!$project || !$project->chantier) {
            return response()->json(['status' => 'error', 'message' => 'Project or chantier not found'], 404);
        }

        $photo = PhotosChantier::where('id', $photoId)
            ->where('visite_chantier_id', $visiteId)
            ->first();

        if (!$photo) {
            return response()->json(['status' => 'error', 'message' => 'Photo not found'], 404);
        }

        // Delete file from storage
        if ($photo->urlPhoto && file_exists(public_path($photo->urlPhoto))) {
            unlink(public_path($photo->urlPhoto));
        }

        $photo->delete();

        return response()->json(['status' => 'success', 'message' => 'Photo deleted successfully'], 200);

    } catch (\Exception $e) {
        Log::error('Error deleting photo: ' . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Failed to delete photo'], 500);
    }
}

// Delete complementary file
public function deleteVisiteChantierComplementaryFile($projectUuid, $visiteId, $fileId)
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);

        if (!$project || !$project->chantier) {
            return response()->json(['status' => 'error', 'message' => 'Project or chantier not found'], 404);
        }

        $file = FichiersComplementaire_Chantier::where('id', $fileId)
            ->where('visite_chantier_id', $visiteId)
            ->first();

        if (!$file) {
            return response()->json(['status' => 'error', 'message' => 'Complementary file not found'], 404);
        }

        if ($file->urlFichier && file_exists(public_path($file->urlFichier))) {
            unlink(public_path($file->urlFichier));
        }

        $file->delete();

        return response()->json(['status' => 'success', 'message' => 'File deleted successfully'], 200);

    } catch (\Exception $e) {
        Log::error('Error deleting complementary file: ' . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Failed to delete file'], 500);
    }
}








//get Visites Chantiers
public function getVisistesChantiers($projectUuid): JsonResponse
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        $chantier = null;
        if ($project->chantier_id) {
            // Get all VisiteChantier with their complementary files and photos
            $chantier = VisiteChantier::where('chantier_id', $project->chantier_id)
            ->with(['FichiersComplementaire_Chantier', 'PhotosChantier'])
            ->get();
        }

        return response()->json([
            'status' => 'success',
            'data' => $chantier,
            'message' => $chantier ? 'Assurances Chantier details retrieved successfully' : 'No Assurances Chantier found for this project'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve chantier details',
            'error' => $e->getMessage()
        ], 500);
    }
    }

public function uploadPageGardePhoto(Request $request, $projectUuid)
{
    try {
        $request->validate([
            'Photo_Page_Garde' => 'required|file|mimes:jpg,jpeg,png|max:5120', // 5MB max, image files only
        ]);

        $project = $this->service->getoneProjectById($projectUuid);
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        if (!$project->chantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project chantier not found'
            ], 404);
        }

        $chantier = $project->chantier;
        $file = $request->file('Photo_Page_Garde');
        
        // Delete old file if it exists
        if ($chantier->Photo_Page_Garde) {
            $this->deleteDocumentIfExists($chantier->Photo_Page_Garde);
        }

        // Store new file
        $photoPath = $this->storePageGardePhoto($file, $projectUuid);
        
        // Update chantier record
        $chantier->update(['Photo_Page_Garde' => $photoPath]);

        return response()->json([
            'status' => 'success',
            'message' => 'Photo page de garde uploaded successfully',
            'data' => [
                'photo_url' => asset($photoPath),
                'file_path' => $photoPath
            ]
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error uploading page de garde photo: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to upload photo page de garde',
            'error' => $e->getMessage()
        ], 500);
    }
}

private function storePageGardePhoto(UploadedFile $file, $projectId): string
{
    $destination = public_path("documents/projects/{$projectId}/Chantiers/PageGarde");
    
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = 'page_garde_' . uniqid() . '.' . $file->getClientOriginalExtension();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/Chantiers/PageGarde/{$filename}";
}

// Also add this method to delete the page de garde photo if needed
public function deletePageGardePhoto($projectUuid)
{
    try {
        $project = $this->service->getoneProjectById($projectUuid);
        
        if (!$project || !$project->chantier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project or chantier not found'
            ], 404);
        }

        $chantier = $project->chantier;
        
        if (!$chantier->Photo_Page_Garde) {
            return response()->json([
                'status' => 'error',
                'message' => 'No page de garde photo found'
            ], 404);
        }

        // Delete the file
        if ($this->deleteDocumentIfExists($chantier->Photo_Page_Garde)) {
            // Update chantier record
            $chantier->update(['Photo_Page_Garde' => null]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Photo page de garde deleted successfully'
            ], 200);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete photo file'
            ], 500);
        }

    } catch (\Exception $e) {
        Log::error('Error deleting page de garde photo: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete photo page de garde',
            'error' => $e->getMessage()
        ], 500);
    }
}

//Collaboration Methods 
public function updateOrCreateCollaboration($projectId, Request $request)
{
    

    $project = Project::findOrFail($projectId);

    $data = [
        'project_id' => $projectId,
        'Collaboration_link' => $request['Collaboration_link'] ?? null,
        'Collaboration_Docs' => $request['Collaboration_Docs'] ?? null,
    ];
    // Update existing or create new collaboration
    $collaboration = Collaboration::updateOrCreate(
        ['project_id' => $projectId],
        $data
    );

    return $collaboration;
}


 /**
     * Get collaboration for a project
     */
    public function getProjectCollaboration($projectId): JsonResponse
    {
               $project = $this->service->getoneProjectById($projectId);

        
        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }
        
        return response()->json([
            'data' => $project->collaboration->load('comments.user') // Load comments with the collaboration
        ]);
    }

//Collaboration Comments methods

public function addCollaborationComment($collaborationId, Request $request): JsonResponse
{
    $comment = new CollaborationComment();
    $comment->collaboration_id = $collaborationId;
    $comment->user_id = auth()->id(); // Assuming you have authentication set up
    $comment->Comment = $request->input('Comment');
    $comment->save();

    return response()->json([
        'message' => 'Comment added successfully',
        'data' => $comment
    ], 201);
}
  
public function uploadContratSigne(Request $request, $projectUuid)
{
    try {
        $project = Project::where('uuid', $projectUuid)->first();
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found',
            ], 404);
        }

        // Validate file
        $validator = Validator::make($request->all(), [
            'contratSigne' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480', // 20MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $file = $request->file('contratSigne');

        // Store file using the dedicated method
        $path = $this->storeContratSigneDocument(
            $file, 
            $project->uuid, // Using the actual project ID instead of UUID
            $project->contratSigne // Pass old file path for cleanup
        );

        // Update project
        $project->update([
            'contratSigne' => $path,
            'IsContractSigned' => true,
            'dateSignatureContrat' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Contract uploaded successfully',
            'data' => [
                'file_path' => asset($path), // Using asset() for public path
                'file_name' => $file->getClientOriginalName(),
                'is_contract_signed' => true,
                'signature_date' => $project->dateSignatureContrat,
            ],
        ]);

    } catch (\Exception $e) {
        Log::error('Error uploading contract: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Upload failed: ' . $e->getMessage(),
        ], 500);
    }
}

private function storeContratSigneDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/contracts/signes");
    
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = 'contrat_signe_' . uniqid() . '.' . $file->getClientOriginalExtension();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/contracts/signes/{$filename}";
}

// upload AttestaionEnregistremantActeConvetion
 

public function uploadAttestaionEnregistremantActeConvetion(Request $request, $projectUuid)
{
    try {
        $project = Project::where('uuid', $projectUuid)->first();
        
        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found',
            ], 404);
        }

        // Validate file
        $validator = Validator::make($request->all(), [
            'AttestaionEnregistremantActeConvetion' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480', // 20MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $file = $request->file('AttestaionEnregistremantActeConvetion');

        // Store file using the dedicated method
        $path = $this->storeAttestaionEnregistremantActeConvetionDocument(
            $file, 
            $project->uuid, // Using the actual project ID instead of UUID
            $project->AttestaionEnregistremantActeConvetion // Pass old file path for cleanup
        );

        // Update project
        $project->update([
            'AttestaionEnregistremantActeConvetion' => $path, 
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'AttestaionEnregistremantActeConvetion uploaded successfully',
            'data' => [
                'file_path' => asset($path), // Using asset() for public path
                'file_name' => $file->getClientOriginalName(), 
            ],
        ]);

    } catch (\Exception $e) {
        Log::error('Error uploading AttestaionEnregistremantActeConvetion: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Upload failed: ' . $e->getMessage(),
        ], 500);
    }
}

private function storeAttestaionEnregistremantActeConvetionDocument(UploadedFile $file, $projectId, ?string $oldFilePath = null): string
{
    // Delete old file if it exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/projects/{$projectId}/AttestaionEnregistremantActeConvetion");
    
    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    // Generate a unique filename to prevent conflicts
    $filename = 'contrat_signe_' . uniqid() . '.' . $file->getClientOriginalExtension();
    $file->move($destination, $filename);

    return "documents/projects/{$projectId}/AttestaionEnregistremantActeConvetion/{$filename}";
}





//MotifArretManagement
public function CreateMotifArret(Request $request)
{
    $validated = $request->validate([
        'MotifArretName' => 'required|string|max:255',
    ]);

    $motifArret = MotifArret::updateOrCreate(
        ['id' => $request->input('id')],
        $validated
    );

    return response()->json([
        'success' => true,
        'data' => $motifArret
    ], 200);
}

public function GetMotifArret(Request $request)
{
    $motifArret = MotifArret::all();

    return response()->json([
        'success' => true,
        'data' => $motifArret
    ], 200);
}



//get the infos for the advancement bar 
public function getProjectTimelineInfo($projectUuid): JsonResponse
{
    try {
        $project = $this->service->getoneProjectById($projectUuid, [
            'offer',
            'phaseEtude.subphases',
            'Autorisation.Commision',
            'chantier.timingChantier.ArretChantier'
        ]);

        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        $timelineInfo = [
            'offer_info' => [
                'dateImportationOffreLegalise' => $project->offer->dateImportationOffreLegalise ?? null,
                'IsOffreLegaliseImported' => $project->offer->IsOffreLegaliseImported ?? false,
            ],
            'project_info' => [
                'dateSignatureContrat' => $project->dateSignatureContrat ?? null,
                'IsContractSigned' => $project->IsContractSigned ?? false,
            ],
            'phase_etude_subphases' => [],
            'autorisation_info' => [
                'Date_Depot_Autorisation' => $project->Autorisation->Date_Depot_Autorisation ?? null,
                'Date_Recuperation_Autorisation' => $project->Autorisation->Date_Recuperation_Autorisation ?? null,
            ],
            'timing_chantier_info' => [
                'DateOuverture' => $project->chantier->timingChantier->DateOuverture ?? null,
                'DateFinTravaux' => $project->chantier->timingChantier->DateFinTravaux ?? null,
            ]
        ];

        // Get APS, APD subphase dates
        if ($project->phaseEtude && $project->phaseEtude->subphases) {
            foreach ($project->phaseEtude->subphases as $subphase) {
                if (in_array($subphase->name, ['APS', 'APD'])) {
                    $timelineInfo['phase_etude_subphases'][$subphase->name] = [
                        'date_debut' => $subphase->date_debut,
                        'date_fin' => $subphase->date_fin
                    ];
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $timelineInfo,
            'message' => 'Project timeline information retrieved successfully'
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error retrieving project timeline info: ' . $e->getMessage());
        
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve project timeline information',
            'error' => $e->getMessage()
        ], 500);
    }
}


//get all the projet for the timeline 
public function getProjectsTimelineInfo(): JsonResponse
{
    try {
        $projects = $this->service->getAllProjects([
            'offer',
            'phaseEtude.subphases',
            'Autorisation.Commision',
            'chantier.timingChantier.ArretChantier'
        ]);

        if (!$projects || $projects->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No projects found'
            ], 404);
        }

        $timelineData = [];

        foreach ($projects as $project) {
            $timelineInfo = [
                'project_id' => $project->id, 
                'project_id_Format'=>$project->project_id_Format, 
                'project_uuid' => $project->project_id, 
                'project_name' => $project->offer->project_title_prov ?? 'Unnamed Project',
                'offerPub_id' => $project->offerPub_id, 
                'uuid'=>$project->uuid, 
                'offer_info' => [
                    'dateImportationOffreLegalise' => $project->offer->dateImportationOffreLegalise ?? null,
                    'IsOffreLegaliseImported' => $project->offer->IsOffreLegaliseImported ?? false,
                ],
                'project_info' => [
                    'dateSignatureContrat' => $project->dateSignatureContrat ?? null,
                    'IsContractSigned' => $project->IsContractSigned ?? false,
                ],
                'phase_etude_subphases' => [],
                'autorisation_info' => [
                    'Date_Depot_Autorisation' => $project->Autorisation->Date_Depot_Autorisation ?? null,
                    'Date_Recuperation_Autorisation' => $project->Autorisation->Date_Recuperation_Autorisation ?? null,
                ],
                'timing_chantier_info' => [
                    'DateOuverture' => $project->chantier->timingChantier->DateOuverture ?? null,
                    'DateFinTravaux' => $project->chantier->timingChantier->DateFinTravaux ?? null,
                ]
            ];

            // Get APS, APD subphase dates
            if ($project->phaseEtude && $project->phaseEtude->subphases) {
                foreach ($project->phaseEtude->subphases as $subphase) {
                    if (in_array($subphase->name, ['APS', 'APD'])) {
                        $timelineInfo['phase_etude_subphases'][$subphase->name] = [
                            'date_debut' => $subphase->date_debut,
                            'date_fin' => $subphase->date_fin
                        ];
                    }
                }
            }

            $timelineData[] = $timelineInfo;
        }

        return response()->json([
            'status' => 'success',
            'data' => $timelineData,
            'message' => 'Projects timeline information retrieved successfully',
            'count' => count($timelineData)
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error retrieving projects timeline info: ' . $e->getMessage());
        
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve projects timeline information',
            'error' => $e->getMessage()
        ], 500);
    }
}
//get just the id and the projectTitle 
 public function getAllProjectsinfoForSelect()
    {
        // Get all projects with their titles and IDs
        $projects = Project::with('offer') // Eager load the offer relationship
            ->get()
            ->map(function ($project) {
                return [
                    'id' => $project->id,
                    'project_id' => $project->project_id, // Formatted as "0001/2024"
                    'project_id_format' => $project->project_id_format, // Formatted as "PR-01-2024-0001"
                    'project_title' => $project->offer->project_title_prov ?? 'No Title',
                   
                ];
            });

        return response()->json($projects);
    }


  public function getProjectsWithoutEndDate()
    {
        $projects = Project::with([
                'chantier.TimingChantier','offer.maitreOuvrageSections','phaseEtude'
            ])
            ->whereHas('chantier.TimingChantier', function ($query) {
                $query->whereNull('DateFinTravaux');
            })
            ->get() ;

        return response()->json([
            'success' => true,
            'message' => 'Projects retrieved successfully',
            'data' => $projects
        ], 200);
    }

public function getProjectStatistics(): JsonResponse
{
    try {
        // Total projects privee 
        $totalProjects = Project::whereNull('offerPub_id')->count() ;
         // Total projects public 
        $totalProjectspublic = Project::whereNotNull('offerPub_id')->count() ;
        //All projects count
        $allProjectsCount = Project::count();

        //the repartition by type of project
        $privateProjectsPercentage = $allProjectsCount > 0
            ? round(($totalProjects / $allProjectsCount) * 100, 2)
            : 0;
        $publicProjectsPercentage = $allProjectsCount > 0
            ? round(($totalProjectspublic / $allProjectsCount) * 100, 2)
            : 0;
        
        // Completed projects (DateFinTravaux is not null)
        $completedProjects = Project::whereHas('chantier.TimingChantier', function ($query) {
            $query->whereNotNull('DateFinTravaux');
        })->count();
        
        // Projects in progress (DateFinTravaux is null)
        $inProgressProjects = Project::whereHas('chantier.TimingChantier', function ($query) {
            $query->whereNull('DateFinTravaux');
        })->count();


        //Project Encours
        $onGoingProjects = Project::where('status', 'En cours')->count();

        //Project Completed
        $completedProjects = Project::where('status', 'Terminé')->count();

        //project Annule
        $cancelledProjects = Project::where('status', 'Annulé')->count();
        
        // Alternative calculation for in progress (total - completed)
        // $inProgressProjects = $totalProjects - $completedProjects;
        
        return response()->json([
            'status' => 'success',
            'data' => [
                'total_projects' => $totalProjects,
                'total_projects_public' => $totalProjectspublic,
                'total_projects_all' => $allProjectsCount,
                'private_projects_percentage' => $privateProjectsPercentage,
                'public_projects_percentage' => $publicProjectsPercentage,
                'topProjectTypeMessage'=>'Les projets publics représentent '
      .$publicProjectsPercentage.'%'.
      ' du portefeuille de projets, tandis que les projets privés représentent '
      .$privateProjectsPercentage.'%'.
      ' du portefeuille de projets.',
                'in_progress_projects' => $inProgressProjects,
                'completed_projects' => $completedProjects,
                'completion_rate' => $totalProjects > 0 
                    ? round(($completedProjects / $totalProjects) * 100, 2) 
                    : 0,
                'on_going_projects' => $onGoingProjects,
                'completed_projects_status' => $completedProjects,
                'cancelled_projects' => $cancelledProjects
            ]
        ], 200);
        
    } catch (\Exception $e) {
        Log::error('Error getting project statistics: ' . $e->getMessage());
        
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve project statistics',
            'error' => $e->getMessage()
        ], 500);
    }
}

 public function getProjectInvoicingStats(): JsonResponse
    {
        // Projects that have at least one paid invoice
        $projectsFactures = Project::whereHas('offer.factures', function ($query) {
            $query->where('statut', 'Payée');
        })->count();

        // Projects that have not yet been invoiced
        $projectsAFacturer = Project::whereDoesntHave('offer.factures')
            ->count();

        return response()->json([
            'projects_factures' => $projectsFactures,
            'projects_a_facturer' => $projectsAFacturer,
            'total_projects' => Project::count(),
        ]);
    }




    public function getFinancialPerformance(): JsonResponse
    {
        $year = now()->year;

        // Initialize all months to zero
        $caProjets = array_fill(1, 12, 0);
        $facture = array_fill(1, 12, 0);

        /*
         * CA projets:
         * Sum of estimated TTC amounts for projects
         * created during each month.
         */
        $projects = Project::with([
            'offer:id,estimation_prov_TTC'
        ])
            ->whereYear('created_at', $year)
            ->get();

        foreach ($projects as $project) {
            $month = (int) $project->created_at->format('n');

            $caProjets[$month] += (float) (
                $project->offer?->estimation_prov_TTC ?? 0
            );
        }

        /*
         * Facturé:
         * Sum of invoice TTC amounts grouped by
         * invoice date.
         */
        $invoices = Facture::whereYear('date_facturation', $year)
            ->get(['date_facturation', 'montant_ttc']);

        foreach ($invoices as $invoice) {
            if (!$invoice->date_facturation) {
                continue;
            }

            $month = (int) $invoice->date_facturation->format('n');

            $facture[$month] += (float) $invoice->montant_ttc;
        }

        return response()->json([
            'year' => $year,
            'labels' => [
                'Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin',
                'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'
            ],
            'datasets' => [
                [
                    'label' => 'CA projets',
                    'data' => array_values($caProjets),
                ],
                [
                    'label' => 'Facturé',
                    'data' => array_values($facture),
                ],
            ],
        ]);
    }


    public function getProjectStatisticsByid($projectId): JsonResponse
    {
        $project = Project::where('uuid', $projectId)->with([
            'chantier.VisiteChantier',
            'chantier.TimingChantier.ArretChantier',
            'phaseEtude.moMeetings',
            'phaseEtude.subphases.seances',
            'offer',
            'offerPublic'
        ])->firstOrFail();

        // Statistics for the construction site
        $chantier = $project->chantier;

        $nombreVisites = $chantier
            ? $chantier->VisiteChantier->count()
            : 0;

        $nombreArrets = $chantier
            ? ($chantier->TimingChantier?->ArretChantier->count() ?? 0)
            : 0;

        // Statistics for meetings with the project owner (MO)
        $phaseEtude = $project->phaseEtude;

        $nombreReunions = $phaseEtude
            ? $phaseEtude->moMeetings->count()
            : 0;

        // Initialize the four study phases
        $phases = [
            'APS' => [
                'nombre_seances' => 0,
                'heures_passees' => 0,
            ],
            'APD' => [
                'nombre_seances' => 0,
                'heures_passees' => 0,
            ],
            'DCE' => [
                'nombre_seances' => 0,
                'heures_passees' => 0,
            ],
            'PE' => [
                'nombre_seances' => 0,
                'heures_passees' => 0,
            ],
        ];

        $totalHeures = 0;

        if ($phaseEtude) {
            foreach ($phaseEtude->subphases as $subphase) {
                $type = strtoupper(trim($subphase->name));

                // Ignore subphases other than APS, APD, DCE and PE
                if (!array_key_exists($type, $phases)) {
                    continue;
                }

                $seances = $subphase->seances;

                $nombreSeances = $seances->count();

                // Assumes duree is stored as a numeric number of hours
                $heures = $seances->sum(
                    fn ($seance) => (float) ($seance->duree ?? 0)
                );

                $phases[$type]['nombre_seances'] += $nombreSeances;

                $phases[$type]['heures_passees'] += $heures;

                $totalHeures += $heures;
            }
        }

        // Format the values for the API response
        foreach ($phases as &$phase) {
            $phase['heures_passees'] = round(
                $phase['heures_passees'],
                2
            );
        }
        unset($phase);
$resume = "Ce projet compte {$nombreVisites} visite(s) de chantier, "
    . "{$nombreReunions} réunion(s) avec le maître d’ouvrage et "
    . "{$nombreArrets} arrêt(s) de chantier. "
    . "Concernant les phases d’étude, "
    . "l’APS totalise {$phases['APS']['nombre_seances']} séance(s) "
    . "pour {$phases['APS']['heures_passees']} heure(s), "
    . "l’APD {$phases['APD']['nombre_seances']} séance(s) "
    . "pour {$phases['APD']['heures_passees']} heure(s), "
    . "le DCE {$phases['DCE']['nombre_seances']} séance(s) "
    . "pour {$phases['DCE']['heures_passees']} heure(s) et "
    . "la phase PE {$phases['PE']['nombre_seances']} séance(s) "
    . "pour {$phases['PE']['heures_passees']} heure(s). "
    . "Au total, {$totalHeures} heure(s) ont été consacrées aux phases d’étude.";
        return response()->json([
            'success' => true,
            'project_id' =>  $project->project_id_Format,
            'title' => $project->offer?->project_title_prov ?? $project->offerPublic?->project_title_prov,
            'chantier' => [
                'nombre_visites' => $nombreVisites,
                'nombre_arrets' => $nombreArrets,
            ],

            'reunions' => [
                'nombre_reunions_mo' => $nombreReunions,
            ],

            'phases_etude' => $phases,

            'total_heures_passees' => round($totalHeures, 2),
            'resume' => $resume,

        ]);
          
    }

public function getProjectAgenda($uuid)
{
    $project = $this->service->getoneProjectById($uuid);

    if (!$project) {
        return response()->json([
            'status' => 'error',
            'message' => 'Project not found'
        ], 404);
    }

    $userId = auth()->id();

    $events = $project->agendaEvents()
        ->with('presences')
        ->orderBy('event_date')
        ->orderBy('start_time')
        ->get();

    $events->each(function ($event) use ($userId) {
        $event->my_presence = $userId
            ? $event->presences->firstWhere('user_id', $userId)?->status
            : null;
    });

    return response()->json([
        'status' => 'success',
        'data' => $events
    ]);
}
public function createProjectAgendaEvent(Request $request, $uuid)
{
    $project = $this->service->getoneProjectById($uuid);

    if (!$project) {
        return response()->json([
            'status' => 'error',
            'message' => 'Project not found'
        ], 404);
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string|max:5000',
        'event_date' => 'required|date',
        'start_time' => 'required',
        'end_time' => 'nullable|after:start_time',
    ]);

    $event = $project->agendaEvents()->create($validated);

    return response()->json([
        'status' => 'success',
        'message' => 'Event created successfully',
        'data' => $event
    ], 201);
}

public function updateProjectAgendaEvent(
    Request $request,
    $uuid,
    $eventId
) {
    $project = $this->service->getoneProjectById($uuid);

    if (!$project) {
        return response()->json([
            'message' => 'Project not found'
        ], 404);
    }

    $event = $project->agendaEvents()->find($eventId);

    if (!$event) {
        return response()->json([
            'message' => 'Event not found'
        ], 404);
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string|max:5000',
        'event_date' => 'required|date',
        'start_time' => 'required',
        'end_time' => 'nullable|after:start_time',
    ]);

    $event->update($validated);

    return response()->json([
        'status' => 'success',
        'message' => 'Event updated successfully',
        'data' => $event->fresh()
    ]);
}

public function deleteProjectAgendaEvent($uuid, $eventId)
{
    $project = $this->service->getoneProjectById($uuid);

    if (!$project) {
        return response()->json([
            'message' => 'Project not found'
        ], 404);
    }

    $event = $project->agendaEvents()->find($eventId);

    if (!$event) {
        return response()->json([
            'message' => 'Event not found'
        ], 404);
    }

    $event->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'Event deleted successfully'
    ]);
}
public function setProjectAgendaEventPresence(Request $request, $uuid, $eventId): JsonResponse
{
    $user = auth()->user();
    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Authentication required'
        ], 401);
    }

    $project = $this->service->getoneProjectById($uuid);
    if (!$project) {
        return response()->json([
            'status' => 'error',
            'message' => 'Project not found'
        ], 404);
    }

    $event = $project->agendaEvents()->find($eventId);
    if (!$event) {
        return response()->json([
            'status' => 'error',
            'message' => 'Event not found'
        ], 404);
    }

    $validated = $request->validate([
        'status' => 'required|in:oui,non',
    ]);

    $presence = ProjectAgendaEventPresence::updateOrCreate(
        [
            'agenda_event_id' => $event->id,
            'user_id'         => $user->id,
        ],
        [
            'user_name'    => $user->name,
            'status'       => $validated['status'],
            'responded_at' => now(),
        ]
    );

    return response()->json([
        'status'  => 'success',
        'message' => 'Presence saved',
        'data'    => $presence,
    ], 200);
}
}
