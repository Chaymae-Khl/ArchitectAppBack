<?php

namespace App\Services;
use App\Models\Fournisseur;
use App\Models\TypeFournisseur;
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
        return TypeFournisseur::create($data);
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
        return Fournisseur::all();
    }
    public function createFournisseur(array $data)
    {
        return Fournisseur::create($data);
    }
}
