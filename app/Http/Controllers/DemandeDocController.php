<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\DemandeDocInterface;

use Illuminate\Support\Facades\Auth;

class DemandeDocController extends Controller
{
    protected $DemandeDocService;

    public function __construct(DemandeDocInterface $DemandeDocService)
    {
        $this->DemandeDocService = $DemandeDocService;
    }

    
    public function addNewDemandeDoc(Request $request)
    {
       $validated = $request->validate([
            'type' => 'nullable|string|max:255',
            'autre_type' => 'nullable|string|max:255',
            'raison' => 'nullable|string',    
    ]);
        $result = $this->DemandeDocService->addNewDemandeDoc($validated);
        return response()->json($result);
    }

    public function getAllDemandeDocs()
    {
        $result = $this->DemandeDocService->getAllDemandeDocs();
        return response()->json($result);
    }
      public function GetAllDemandeDocsForAuthUser()
    {
        $result = $this->DemandeDocService->getAllDemandeDocsForAuthUser();
        return response()->json($result);
    }
}