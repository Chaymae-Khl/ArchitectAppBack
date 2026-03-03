<?php

namespace App\Services;
use App\Models\Fournisseur;
use App\Models\TypeFournisseur;
use App\Models\Tiers;
use Illuminate\Support\Collection;
use App\Interfaces\FournisseurServiceInterface;

class FournisseurService implements FournisseurServiceInterface
{
    
    public function getTypeFournisseur()
    {
        return TypeFournisseur::all('id','TypeName');
    }
 
    public function createTypeFournisseur(array $data)
    {
         TypeFournisseur::create($data);
    }
    
    public function getFournisseurs()
    {
    return Fournisseur::select('id', 'Nomcomplet', 'type_fournisseur_id')
        ->with(['typeFournisseur' => function ($query) {
            $query->select('id', 'TypeName');
        }])
        ->get();
    }
     public function getAllFournisseurs()
    {
        return Fournisseur::with('typeFournisseur')->get();
    }
    public function createFournisseur(array $data)
    {
        $fournisseur = Fournisseur::create($data);
          if (!empty($fournisseur['plan_comptable_id'])) {
            $this->attachTierToAccount($fournisseur['plan_comptable_id'], $fournisseur);
        }
        return $fournisseur;
    }
  private function attachTierToAccount($planComptableId, $entity)
{
    Tiers::create([
        'plan_comptable_id' => $planComptableId,
        'tierable_id' => $entity->id,
        'tierable_type' => get_class($entity), // MaitreOuvrageSection or Fournisseur
    ]);
}
}
