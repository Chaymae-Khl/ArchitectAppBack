<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreStatutJuridiqueRequest;
use App\Interfaces\StatutJuridiqueServiceInterface;

class StatutJuridiqueController extends Controller
{
    protected $service;

    public function __construct(StatutJuridiqueServiceInterface $service)
    {
        $this->service = $service;
    }

    public function store(StoreStatutJuridiqueRequest $request)
    {
        try {
            $statut = $this->service->createWithMaitresOuvrages($request->validated());

            return response()->json([
                'message' => 'Statut Juridique created successfully',
                'data' => $statut
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create Statut Juridique',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        try {
            $statuts = $this->service->getAll();
            return response()->json($statuts);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve Statut Juridique',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->service->deleteWithMaitresOuvrages($id);

            return response()->json([
                'message' => 'Statut Juridique deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete Statut Juridique',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteMaitreOuvrageById($maitreOuvrageId)
    {
        try {
            $this->service->deleteMaitreOuvrageById($maitreOuvrageId);

            return response()->json([
                'message' => 'Maitre Ouvrage deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete Maitre Ouvrage',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update($id, StoreStatutJuridiqueRequest $request)
    {
        try {
            $statut = $this->service->updateWithMaitresOuvrages($id, $request->validated());

            return response()->json([
                'message' => 'Statut Juridique updated successfully',
                'data' => $statut
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update Statut Juridique',
                'error' => $e->getMessage()
            ], 500);
        }
    }

  public function getAllMaitresOuvrages()
    {
        try {
            $maitresOuvrages = $this->service->getAllMaitresOuvrages();
            return response()->json($maitresOuvrages);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve Maitres Ouvrages',
                'error' => $e->getMessage()
            ], 500);
        }
    }
public function AddNewMaitreOuvrageSection(Request $request)
{
    $validated = $request->validate([
         
         'denomination'    => 'nullable|string',
        'nom'             => 'nullable|string',
        'prenom'          => 'nullable|string',
        'cin'             => 'nullable|string',
        'nationalite'     => 'nullable|string',
        'tel'             => 'nullable|string',
        'Watsp'           => 'nullable|string',
        'addresse'        => 'nullable|string',
        'email'           => 'nullable|email',
        'rc'              => 'nullable|string',
        'ice'             => 'nullable|string',
    ]);

    $maitreOuvrage =$this->service->createMaitreOuvrage($validated); 
    return response()->json([
        'message' => 'Maitre d’ouvrage created successfully',
        'data'    => $maitreOuvrage
    ], 201);
}
}