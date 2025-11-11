<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\IntervenantInterface;
use App\Models\IntervenantType;
use App\Models\Intervenant;

class IntervenantController extends Controller
{
    protected $service;

    public function __construct(IntervenantInterface $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAll()
    );
    }
     

    public function create(Request $request)
      {
       $validated = $request->validate([
            'intervenantName' => 'required|string|max:255',
            'intervenantType' => 'required|string|max:255',
            

        ]);
  try {
        $intervenant = $this->service->create($request->all());
          return response()->json([
                'intervenant' => $intervenant
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create intervenant',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        return response()->json(['deleted' => $this->service->delete($id)]);
    }
    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'intervenantName' => 'sometimes|required|string|max:255',
        'intervenantType' => 'sometimes|required|string|max:255',
    ]);

    try {
        $intervenant = $this->service->update($id, $request->all());
        
        return response()->json([
            'intervenant' => $intervenant,
            'message' => 'Intervenant updated successfully'
        ], 200);
        
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to update intervenant',
            'error' => $e->getMessage()
        ], 500);
    }
}
}