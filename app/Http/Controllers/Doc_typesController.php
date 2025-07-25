<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Doc_typesServices;
use App\Models\docType;

class Doc_typesController extends Controller
{
    protected $service;

    public function __construct(Doc_typesServices $service)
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
            'docName' => 'string',
        ]);
  try {
        $docType = $this->service->create($request->all());
          return response()->json([
                'docType' => $docType
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create docType',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        return response()->json(['deleted' => $this->service->delete($id)]);
    }
}