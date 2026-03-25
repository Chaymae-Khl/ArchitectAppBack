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
    ->with([
        'typeFournisseur:id,TypeName',
        'tierable'
    ])
    ->get();
    }
     public function getAllFournisseurs()
    {
        return Fournisseur::with('typeFournisseur','tierable')->get();
    }
    public function createFournisseur(array $data)
    {
        $fournisseur = Fournisseur::create($data);
          if (!empty($fournisseur['plan_comptable_id'])) {
            $this->attachTierToAccount($fournisseur['plan_comptable_id'], $fournisseur,$fournisseur['Nomcomplet']);
        }
        return $fournisseur;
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

public function supprimerFournisseur($id)
{
    $fournisseur = Fournisseur::findOrFail($id);
    $fournisseur->delete();
    return true;
}
public function updateFournisseur($id, array $data)
{
    $fournisseur = Fournisseur::findOrFail($id);

    $fournisseur->update($data);

    // Update or create tier if plan comptable exists
    if (!empty($data['plan_comptable_id'])) {

        Tiers::updateOrCreate(
            [
                'tierable_id' => $fournisseur->id,
                'tierable_type' => Fournisseur::class
            ],
            [
                'plan_comptable_id' => $data['plan_comptable_id']
            ]
        );
    }

    return $fournisseur->load('typeFournisseur');
}
}
