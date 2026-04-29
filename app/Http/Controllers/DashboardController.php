<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\DashboardInterface;
 

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $DashboardService;

    public function __construct(DashboardInterface $DashboardService)
    {
        $this->DashboardService = $DashboardService;
    }

    public function index()
    {
        $indicators = $this->DashboardService->getDashboardModulesIndicators();
        return response()->json($indicators);
    }

 }