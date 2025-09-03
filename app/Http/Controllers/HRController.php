<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\HRServiceInterface;

class HRController extends Controller
{ 
  protected $hrService;

    public function __construct(HRServiceInterface $hrService)
    {
        $this->hrService = $hrService;
    }
    
    public function index()
    {
        $users = $this->hrService->getAllUsers();
        return response()->json([
            'users' => $users
        ]);
    }
}
