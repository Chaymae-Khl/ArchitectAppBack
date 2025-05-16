<?php


namespace App\Repositories;

use App\Interfaces\OfferServiceInterface;
use App\Models\Offer;
use App\Interfaces\StatutJuridiqueRepositoryInterface;
use App\Models\StatutJuri;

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
}