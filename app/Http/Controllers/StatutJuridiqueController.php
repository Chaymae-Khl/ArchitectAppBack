<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreStatutJuridiqueRequest;
use App\Services\StatutJuridiqueService;
class StatutJuridiqueController extends Controller
{
     protected $service;

    public function __construct(StatutJuridiqueService $service)
    {
        $this->service = $service;
    }

    public function store(StoreStatutJuridiqueRequest $request)
    {
        $statut = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Statut Juridique created successfully',
            'data' => $statut
        ], 201);
    }
    public function index()
    {
        $statuts = $this->service->getAll();

        return response()->json($statuts);
    }
    public function destroy($id)
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Statut Juridique deleted successfully'
        ], 200);
    }
    public function deleteMaitreOuvrageById($maitreOuvrageId)
    {
        $this->service->deleteMaitreOuvrageById($maitreOuvrageId);

        return response()->json([
            'message' => 'Maitre Ouvrage deleted successfully'
        ], 200);
    }
    public function update($id, StoreStatutJuridiqueRequest $request)
    {
        $statut = $this->service->update($id, $request->validated());

        return response()->json([
            'message' => 'Statut Juridique updated successfully',
            'data' => $statut
        ], 200);
    }

}
