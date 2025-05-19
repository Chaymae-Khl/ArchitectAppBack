<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function calculateDistance(Request $request)
    {
        $request->validate([
            'X' => 'required|numeric',
            'Y' => 'required|numeric'
        ]);
        
        // Your office coordinates in your coordinate system
        $officeX = 462442.97; 
        $officeY = 574460.20; 
        $userX = $request->X;
        $userY = $request->Y;
        
        $distance = $this->euclideanDistance($officeX, $officeY, $userX, $userY);
        
        return response()->json([
            'distance' => round($distance, 2),
            'unit' => 'Meters' // or whatever unit your coordinates are in
        ]);
    }
    //Euclidean distance formula
    private function euclideanDistance($x1, $y1, $x2, $y2)
    {
        $dx = $x2 - $x1;
        $dy = $y2 - $y1;
        
        return sqrt($dx * $dx + $dy * $dy);
    }
}