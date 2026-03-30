<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\phaseEtudeChecklistInterface;
 
use App\Models\phaseEtudeChecklist;

class phaseEtudeChecklistController extends Controller
{
    protected $service;

    public function __construct(phaseEtudeChecklistInterface $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAll());
  
    }
     

  public function create(Request $request)
{
    // Validate that 'elements' is an array of strings
  $validated = $request->validate([
    'elements' => 'required|array|min:1',
    'elements.*.element' => 'required|string|max:255',
]);

    try {
        // Prepare data for bulk insert
       $data = array_map(fn($item) => [
    'element' => $item['element'],
    'created_at' => now(),
    'updated_at' => now()
], $validated['elements']);

        // Use insert for bulk creation
        phaseEtudeChecklist::insert($data);

        return response()->json([
            'message' => 'Elements created successfully',
            'elements' => $validated['elements']
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to create elements',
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
        'element' => 'required|string|max:255',
     ]);

    try {
        $element = $this->service->update($id, $request->all());
        
        return response()->json([
            'element' => $element,
            'message' => 'element updated successfully'
        ], 200);
        
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to update element',
            'error' => $e->getMessage()
        ], 500);
    }
}
}