<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\CongeInterface;

use Illuminate\Support\Facades\Auth;

class CongeController extends Controller
{
    protected $CongeService;

    public function __construct(CongeInterface $CongeService)
    {
        $this->CongeService = $CongeService;
    }

     public function addConge(Request $request)
    {
        $request->validate([
            'type_conge' => 'nullable',
            'date_debut' => 'nullable',
            'date_fin' => 'nullable',
            'nombre_jours' => 'nullable',
             'Description' => 'nullable',
             'JustifMaladie', 'nullable|file',
        ]);

        $result = $this->CongeService->addNewConge($request->all());

        return response()->json($result, $result['success'] ? 201 : 500);
    }
       public function index()
    {
        return response()->json($this->CongeService->getAllConges()
    );
    }
     public function GetMyConges()
    {
        return response()->json($this->CongeService->getMyConges()
    );
    }
  public function GetCongesforPlanning()
    {
        return response()->json($this->CongeService->getCongesForPlanning()
    );
    }
     public function GetCongesforUser($userId)
    {
        return response()->json($this->CongeService->getCongesForUser($userId)
    );
    }
    public function uploadSignedCongeDocument(Request $request, $congeId)
    {
        $request->validate([
            'CongeDocument' => 'required|file',
        ]);

        $file = $request->file('CongeDocument');
        $userId = Auth::id();

        $result = $this->CongeService->uploadSignedCongeDocument($file, $userId, $congeId);

        return response()->json($result, $result['success'] ? 201 : 500);
    }
       public function deleteConge($id)
    {
        $this->CongeService->deleteConge($id);
        return response()->json([
            'message' => 'Conge deleted successfully'
        ]);
    }
        public function validateCongeRequest(Request $request,$id)
    {
         $validated = $request->validate([
            'status' => 'required|string|max:255',
        ]);
        $this->CongeService->validateConge($id,$validated['status']);
        return response()->json([
            'message' => 'Conge Validated successfully'
        ]);
    }
     public function AnnulerCongeRequest($id)
    {
        $this->CongeService->AnnulerConge($id);
        return response()->json([
            'message' => 'Conge Cancelled successfully'
        ]);
    }
}