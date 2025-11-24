<?php
namespace App\Services;

use App\Interfaces\ComptabiliteInterface;
use App\Models\Project;
 

class ComtabliteService implements ComptabiliteInterface
{
   public function getProjectDetails($projectId)
    {
        $project = Project::with([
            'offer.maitreOuvrageSections',
            'offer.designations',
            'offer.phaseSuivis',
            'offer.divers'  
        ])->findOrFail($projectId);

        return $this->formatProjectDetails($project);
    }

    private function formatProjectDetails($project)
    {
        $offer = $project->offer;
        
        return [
            'maitre_ouvrages' => $this->getMaitreOuvrages($offer),
            'numero_offre' => $offer->offer_id ?? null,
            'offre_id' => $offer->id ?? null,
            'TVA' => $offer->TVA ?? null,
            'totale_devis_ttc' => $offer->totaleDevisTTC ?? null,
            'taux_rabais' => $offer->taux_rabais ?? null,
            'total_rabais' => $offer->total_rabais ?? null,
            'numero_projet' => $project->project_id_format ?? null,
            'designations' => $this->getDesignations($offer),
            'phase_suivis' => $this->getPhaseSuivis($offer),
            'Divers' => $this->getDivers($offer)
        ];
    }

    private function getMaitreOuvrages($offer)
    {
        if (!$offer->maitreOuvrageSections || $offer->maitreOuvrageSections->isEmpty()) {
            return null;
        }

        return $offer->maitreOuvrageSections->map(function ($maitreOuvrage) {
            return [
              
                'maitre_ouvrage' => $maitreOuvrage->maitre_ouvrage,
                'cin' => $maitreOuvrage->cin,

                'denomination' => $maitreOuvrage->denomination,
                'nom' => $maitreOuvrage->nom,
                'prenom' => $maitreOuvrage->prenom,
            
            ];
        });
    }

    private function getDesignations($offer)
    {
        if (!$offer->designations || $offer->designations->isEmpty()) {
            return [];
        }

        return $offer->designations->map(function ($designation) {
            return [
                'label' => $designation->label,
                'taux' => $designation->taux,
                'cout' => $designation->cout
            ];
        });
    }
 private function getDivers($offer)
    {
        if (!$offer->divers || $offer->divers->isEmpty()) {
            return [];
        }

        return $offer->divers->map(function ($divers) {
            return [
                'label' => $divers->label,
                'valuediv' => $divers->valuediv,
                 
            ];
        });
    }

       
   
    private function getPhaseSuivis($offer)
    {
        if (!$offer->phaseSuivis || $offer->phaseSuivis->isEmpty()) {
            return [];
        }

        return $offer->phaseSuivis->map(function ($phaseSuivi) {
            return [
                'label' => $phaseSuivi->label,
                'sortie' => $phaseSuivi->sortie,
                'taux' => $phaseSuivi->taux,
                'cout' => $phaseSuivi->cout,
                'total' => $phaseSuivi->total
            ];
        });
    }

    private function getPhaseEtude($offer)
    {
        // Since designations represent the "phase étude", we return them here
        if (!$offer->designations || $offer->designations->isEmpty()) {
            return [];
        }

        return $offer->designations->map(function ($designation) {
            return [
                'label' => $designation->label,
                'taux' => $designation->taux,
                'cout' => $designation->cout
            ];
        });
    }
    
}