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

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;




class ProjectPublicController extends Controller
{
  protected $service;
 
    public function __construct(ProjectService $service )
    {
        $this->service = $service;
      }


  public function store(Request $request)
    {
        try {
            $validated = $request->validate([
            'OfferPubExtraInfos_id' => 'nullable',
            'offerPub_id' => 'nullable',
            'coordinates' => 'nullable',
            'surface_batie' => 'nullable',
            'surface_plancher' => 'nullable',
            'estimation_Project' => 'nullable',
            'cos' => 'nullable',
            'cus' => 'nullable',
            'agent_Resp' => 'nullable',
            'agentBatiment' => 'nullable',
            'agentChentiers' => 'nullable',
            'intervenants' => 'sometimes|array',
            'intervenants.*' => 'exists:_intervenants,id',
            'OfferPubExtraInfos' => 'sometimes|array',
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



}