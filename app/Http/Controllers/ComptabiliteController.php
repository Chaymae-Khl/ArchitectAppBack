<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\ComptabiliteInterface;

class ComptabiliteController extends Controller
{
 
    private $comptabiliteService;

    public function __construct(ComptabiliteInterface $comptabiliteService)
    {
        $this->comptabiliteService = $comptabiliteService;
    }

    public function getProjectDetails($projectId)
    {
        $projectDetails = $this->comptabiliteService->getProjectDetails($projectId);

        return response()->json([
            'data' => $projectDetails
        ]);
    }

    
}