<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\FournisseurServiceInterface;

class FournisseurController extends Controller
{
     protected $service;

    public function __construct(FournisseurServiceInterface $service)
    {
        $this->service = $service;
    }

    public function getFournisseurTypes()
    {
       
         return response()->json($this->service->getTypeFournisseur()
    );
    
    }

    public function getAllFournisseursInfos()
    {
        return response()->json($this->service->getAllFournisseurs());
    }

    public function createFournisseurType(Request $request)
      {
       $validated = $request->validate([
            'TypeName' => 'nullable|string|max:255',
        ]);
  try {
        $Fournisseurtype = $this->service->createTypeFournisseur($request->all());
          return response()->json([
                'Fournisseur type' => $Fournisseurtype
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create Fournisseur type',
                'error' => $e->getMessage()
            ], 500);
        }
    }
public function getFournisseur()
    {
       
         return response()->json($this->service->getFournisseurs()
    );
    
    }
     

    public function createFournisseur(Request $request)
      {
       $validated = $request->validate([
             
             'Nomcomplet'=> 'nullable',
            'Adresse'=> 'nullable',
            'Email'=> 'nullable',
            'Tel'=> 'nullable',
            'Num_Enrgist_TVA'=> 'nullable',
            'Infos_Supp'=> 'nullable',
            'type_fournisseur_id'=> 'nullable',
             'ICE'=> 'nullable',
            'IF'=> 'nullable',
             'plan_comptable_id'=> 'nullable'
        ]);
  try {
        $Fournisseurtype = $this->service->createFournisseur($request->all());
          return response()->json([
                'Fournisseur type' => $Fournisseurtype
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create Fournisseur type',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
