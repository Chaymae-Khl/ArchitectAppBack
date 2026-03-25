<?php

namespace App\Services;

use App\Interfaces\StatutJuridiqueServiceInterface;
use App\Models\StatutJuri;
use App\Models\MaitreOuvrage;
use App\Models\MaitreOuvrageSection;
use App\Models\Tiers;

class StatutJuridiqueService implements StatutJuridiqueServiceInterface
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
   public function getAllMaitresOuvrages()
{
    return MaitreOuvrageSection::with('tierable')->select([
        'id',
       'statut_juridique',
        'maitre_ouvrage',
        'denomination',
        'nom',
        'prenom',
        'cin',
        'nationalite',
        'tel',
        'Watsp',
        'addresse',
        'email',
        'rc',
        'ice',
        'plan_comptable_id'
    ])->orderBy('created_at', 'desc')->get();
}


    /**
     * Create a new Maitre Ouvrage
     */
    public function createMaitreOuvrage(array $data)
    {
        $mo_data = MaitreOuvrageSection::create($data);
          if (!empty($data['plan_comptable_id'])) {
        $this->attachTierToAccount($data['plan_comptable_id'], $mo_data,$data['nom']);
    }
        return $mo_data;
    }

    // delete a Maitre Ouvrage by ID
public function deleteMaitreOuvrageSection($id)
{
    $maitreOuvrage = MaitreOuvrageSection::with('offer')->findOrFail($id);
    
    // Check if it's linked to any offers
    if ($maitreOuvrage->offer) {
        throw new \Exception('Impossible de supprimer ce maître d\'ouvrage car il est lié à une offre.');
    }
    
    $maitreOuvrage->delete();
    return true;
}
public function updateMaitreOuvrage($id, array $data)
{
    $maitreOuvrage = MaitreOuvrageSection::findOrFail($id);

    $maitreOuvrage->update($data);
        if (!empty($data['plan_comptable_id'])) {
            $this->attachTierToAccount($data['plan_comptable_id'], $maitreOuvrage,$data['nom']);
        }

    return $maitreOuvrage;
}
private function attachTierToAccount($planComptableId, $entity,$nom)
{
    Tiers::create([
        'plan_comptable_id' => $planComptableId,
        'tierable_id' => $entity->id,
        'tierable_type' => get_class($entity), // MaitreOuvrageSection or Fournisseur
        'name'=>$nom
    ]);
}
}