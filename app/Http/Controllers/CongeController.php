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
}