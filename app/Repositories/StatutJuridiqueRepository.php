<?php


namespace App\Repositories;

use App\Interfaces\OfferServiceInterface;
use App\Models\Offer;
use App\Interfaces\StatutJuridiqueRepositoryInterface;
use App\Models\StatutJuri;
use App\Models\MaitreOuvrage;

class StatutJuridiqueRepository implements StatutJuridiqueRepositoryInterface 
{
     public function createWithMaitresOuvrages(array $data)
    {
        $statut = StatutJuri::create([
            'StatusJuriName' => $data['StatusJuriName']
        ]);

        if (!empty($data['maitres_ouvrages']) && is_array($data['maitres_ouvrages'])) {
            foreach ($data['maitres_ouvrages'] as $mo) {
                $statut->maitresOuvrages()->create([
                    'MaitreOuvrageName' => $mo['MaitreOuvrageName'],
                    'statutjuridique_id' => $statut->id
                ]);
            }
        }

        return $statut->load('maitresOuvrages');
    }
    public function getAll()
    {
        return StatutJuri::with('maitresOuvrages')->get();
    }
    public function deleteWithMaitresOuvrages($id)
    {
        $statut = StatutJuri::with('maitresOuvrages')->findOrFail($id);

        // Delete related maitre d'ouvrages
        $statut->maitresOuvrages()->delete();

        // Delete the statut juridique
        $statut->delete();

        return true;
    }
    public function deleteMaitreOuvrageById($maitreOuvrageId)
    {
        $maitreOuvrage = MaitreOuvrage::findOrFail($maitreOuvrageId);
        $maitreOuvrage->delete();
        return true;
    }
    public function updateWithMaitresOuvrages($id, array $data)
    {
        $statut = StatutJuri::with('maitresOuvrages')->findOrFail($id);

        // Update StatutJuri fields
        $statut->update([
            'StatusJuriName' => $data['StatusJuriName']
        ]);

        // Optionally update maitre d'ouvrages
        if (isset($data['maitres_ouvrages']) && is_array($data['maitres_ouvrages'])) {
            // Delete existing maitre d'ouvrages
            $statut->maitresOuvrages()->delete();

            // Re-create maitre d'ouvrages
            foreach ($data['maitres_ouvrages'] as $mo) {
                $statut->maitresOuvrages()->create([
                    'MaitreOuvrageName' => $mo['MaitreOuvrageName'],
                    'statutjuridique_id' => $statut->id
                ]);
            }
        }

        return $statut->load('maitresOuvrages');
    }
}