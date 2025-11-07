<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentManagementModuleController extends Controller
{
     
    
    //Phase etude docs
    public function getProjectDocuments($projectId)
    {
        $project = Project::with([
            'phaseEtude.subphases',
            'phaseEtude.moMeetings'
        ])->find($projectId);

        if (!$project) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        $documents = [
            'phase_etude_documents' => [],
            'subphase_documents' => [],
            'mo_meeting_documents' => []
        ];

        // Get documents from phase étude
        if ($project->phaseEtude) {
            $phaseEtude = $project->phaseEtude;
            
            // If phase étude has documents field (add this to fillable if needed)
            if (isset($phaseEtude->documents) && is_array($phaseEtude->documents)) {
                $documents['phase_etude_documents'] = $phaseEtude->documents;
            }
        }

        // Get documents from subphases
        if ($project->phaseEtude && $project->phaseEtude->subphases) {
            foreach ($project->phaseEtude->subphases as $subphase) {
                if (isset($subphase->documents) && is_array($subphase->documents) && !empty($subphase->documents)) {
                    $documents['subphase_documents'][] = [
                        'subphase_id' => $subphase->id,
                        'subphase_name' => $subphase->name,
                        'documents' => $subphase->documents
                    ];
                }
            }
        }

        // Get documents from MO meetings
        if ($project->phaseEtude && $project->phaseEtude->moMeetings) {
            foreach ($project->phaseEtude->moMeetings as $meeting) {
                if (isset($meeting->Doc) && !empty($meeting->Doc)) {
                    $documents['mo_meeting_documents'][] = [
                        'meeting_id' => $meeting->id,
                        'date_reunion' => $meeting->Date_Reunion,
                        'documents' => $meeting->Doc
                    ];
                }
            }
        }

        return response()->json([
            
            'documents' => $documents,
           
        ]);
    }


    //Autorisation docs
public function getProjectAutorisationDocuments($projectId)
{
    $project = Project::with([
        'Autorisation',
        'Autorisation.Commision',
    ])->find($projectId);

    if (!$project) {
        return response()->json(['error' => 'Project not found'], 404);
    }

    $documents = [
        'autorisation_documents' => [
            'Doc_ODP' => [],
            'Doc_Autorisation' => [],
            
        ],
        'commisions_documents' => [],
    ];

    if ($project->Autorisation) {
        $autorisation = $project->Autorisation;
        
        $documentFields = ['Doc_ODP', 'Doc_Autorisation'];
        
        foreach ($documentFields as $field) {
            $value = $autorisation->$field;
            
            if (!empty($value)) {
                // Handle JSON strings
                if (is_string($value)) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $documents['autorisation_documents'][$field] = $decoded;
                    } else {
                        $documents['autorisation_documents'][$field] = [$value];
                    }
                } elseif (is_array($value)) {
                    $documents['autorisation_documents'][$field] = $value;
                }
            }
        }
    }

    // Process Commission documents
    if ($project->Autorisation && $project->Autorisation->Commision) {
        foreach ($project->Autorisation->Commision as $commission) {
            $pv = $commission->PV;
            
            if (!empty($pv)) {
                // Handle JSON strings
                if (is_string($pv)) {
                    $decoded = json_decode($pv, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $documents['commisions_documents'] = array_merge($documents['commisions_documents'], $decoded);
                    } else {
                        $documents['commisions_documents'][] = $pv;
                    }
                } elseif (is_array($pv)) {
                    $documents['commisions_documents'] = array_merge($documents['commisions_documents'], $pv);
                }
            }
        }
    }

    return response()->json([
        'documents' => $documents,
    ]);
}


public function getPhaseChantierFiles($projectId): JsonResponse
{
    try {
        $project = Project::with([
            'intervenants',
            'chantier.ResponsableChantier',
            'chantier.AssuranceChantier',
            'chantier.VisiteChantier.PhotosChantier',
            'chantier.VisiteChantier.FichiersComplementaire_Chantier',
            'chantier.TimingChantier.ArretChantier',
        ])->find($projectId);

        if (!$project) {
            return response()->json([
                'status' => 'error',
                'message' => 'Project not found'
            ], 404);
        }

        $files = [
            'intervenants_files' => [],
            'responsable_chantier_files' => [],
            'assurance_files' => [],
            'arret_chantier_files' => [],
            'visite_chantier_files' => []
        ];

        // 1. Intervenants files (LettreAffectation from pivot table)
        if ($project->intervenants) {
            $existingPivot = DB::table('intervenant_project')
                ->where('project_id', $project->id)->get();   
            
            foreach ($existingPivot as $intervenantPivot) {
                // Find the corresponding intervenant from the loaded relationship
                $intervenant = $project->intervenants->firstWhere('id', $intervenantPivot->intervenant_id);
                
                $files['intervenants_files'][] = [
                    'intervenant_id' => $intervenantPivot->intervenant_id,
                    'intervenant_name' => $intervenant->intervenantName ,
                    'Denomination' => $intervenantPivot->Denomination  ,
                    'intervenant_type' => $intervenant->intervenantType ,
                    'LettreAffectation' => 'LettreAffectation',
                    'LettreAffectation_file_path' => $intervenantPivot->LettreAffectation ?? null,
                    'Assurance' => 'Assurance',
                    'Assurance_file_path' => $intervenantPivot->Assurance ?? null,
                    'RC' => $intervenantPivot->RC ?? null,
                    'CIN' => $intervenantPivot->CIN ?? null,
                    'Contact' => $intervenantPivot->Contact ?? null,
                    'Agrement' => $intervenantPivot->Agrement ?? null,
                    'Convention_Mo' => $intervenantPivot->Convention_Mo ?? null,
                    'DebutAssurance' => $intervenantPivot->DebutAssurance ?? null,
                    'FinAssurance' => $intervenantPivot->FinAssurance ?? null,
                    'NumPolice' => $intervenantPivot->NumPolice ?? null,
                ];
            }
        }

        // 2. Responsable Chantier files (if they have any document fields)
        if ($project->chantier && $project->chantier->ResponsableChantier) {
            $responsables = $project->chantier->ResponsableChantier;
            foreach ($responsables as $responsable) {
                $files['responsable_chantier_files'][] = [
                    'LettreAffectation' => 'LettreAffectation',
                    'Responsable_Name' => $responsable->Denomination,
                    'LettreAffectation_file_path' => $responsable->LettreAffectation ?? null,
                    'Assurance' => 'Assurance',
                    'Assurance_file_path' => $responsable->Assurance ?? null,
                ];
            }
        }

        // 3. Assurance Chantier files
        if ($project->chantier->AssuranceChantier) {
            foreach ($project->chantier->AssuranceChantier as $assur) {
                $files['assurance_files'][] = [
                    'assurance_id' => $assur->id,
                    'file_type' => 'Assurance',
                    'file_path' => $assur->Assurance,
                ];
            }
        }

        // 4. Arret Chantier files (PV)
        if ($project->chantier->TimingChantier->ArretChantier) {
            \Log::info('Request data:', ['arreeet=========',$project->chantier->TimingChantier->ArretChantier]);
            foreach ($project->chantier->TimingChantier->ArretChantier as $arret) {
                $files['arret_chantier_files'][] = [
                    'file_type' => 'PV_Arret_Chantier',
                    'file_path' => $arret->PV,
                    'date_arret' => $arret->DateArret,
                    'date_reprise' => $arret->DateReprise,
                ];
            }
        }

        // 5. Visite Chantier files
        if ($project->chantier && $project->chantier->VisiteChantier) {
            \Log::info('________________________________________________________________________');

            foreach ($project->chantier->VisiteChantier as $visite) {
                $visiteFiles = [];
                \Log::info('Request data:', ['viusittt=========',$visite->PhotosChantier ]);

                // PV Manuscrit
                if (!empty($visite->PV_Manuscrit)) {
                    $visiteFiles[] = [
                        'file_type' => 'PV Manuscrit',
                        'file_path' => $visite->PV_Manuscrit,
                        'file_url' => url($visite->PV_Manuscrit)
                    ];
                }

                // PV Reception Provisoire
                if (!empty($visite->PV_Reception_Provisoire)) {
                    $visiteFiles[] = [
                        'file_type' => 'PV Reception Provisoire',
                        'file_path' => $visite->PV_Reception_Provisoire,
                        'file_url' => url($visite->PV_Reception_Provisoire)
                    ];
                }

                // PV Reception Definitive
                if (!empty($visite->PV_Reception_Definitive)) {
                    $visiteFiles[] = [
                        'file_type' => 'PV Reception Definitive',
                        'file_path' => $visite->PV_Reception_Definitive,
                        'file_url' => url($visite->PV_Reception_Definitive)
                    ];
                }

                // Rapport
                if (!empty($visite->Rapport)) {
                    $visiteFiles[] = [
                        'file_type' => 'Rapport',
                        'file_path' => $visite->Rapport,
                        'file_url' => url($visite->Rapport)
                    ];
                }

                // Photos Chantier
                if ($visite->PhotosChantier) {
                    foreach ($visite->PhotosChantier as $photo) {
                        $filePath = $photo->urlPhoto ?? $photo->urlPhoto ?? null;
                        if ($filePath) {
                            $visiteFiles[] = [
                                'file_type' => 'Photo Chantier',
                                'file_path' => $filePath,
                                'file_url' => url($filePath),
                                'photo_id' => $photo->id
                            ];
                        }
                    }
                }

                // Fichiers Complementaires
                if ($visite->FichiersComplementaire_Chantier) {
                    foreach ($visite->FichiersComplementaire_Chantier as $fichier) {
                        $filePath = $fichier->file_path ?? $fichier->fichier_path ?? null;
                        if ($filePath) {
                            $visiteFiles[] = [
                                'file_type' => 'Fichier Complementaire',
                                'file_path' => $filePath,
                                'file_url' => url($filePath),
                                'fichier_id' => $fichier->id
                            ];
                        }
                    }
                }

                if (!empty($visiteFiles)) {
                    $files['visite_chantier_files'][] = [
                        'visite_id' => $visite->id,
                        'visite_type' => $visite->Visite_Type,
                        'date_visite' => $visite->DateVisite,
                        'files' => $visiteFiles
                    ];
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'project_id' => $project->id,
            'project_uuid' => $project->uuid,
            'files' => $files
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in getPhaseChantierFiles: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response::json([
            'status' => 'error',
            'message' => 'Failed to retrieve phase chantier files',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
