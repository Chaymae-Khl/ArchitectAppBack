<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use  App\Services\PrestationService;
class PrestationController extends Controller
{
      protected $service;

    public function __construct(PrestationService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAll());
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'prestationname' => 'required|string'
       
        ]);
        return response()->json($this->service->create($validated), 201);
    }

 

    public function destroy($id)
    {
        return response()->json(['deleted' => $this->service->delete($id)]);
    }
}
