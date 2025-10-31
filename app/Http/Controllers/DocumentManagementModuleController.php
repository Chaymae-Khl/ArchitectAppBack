<?php

namespace App\Http\Controllers;
use App\Models\Project;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
}
