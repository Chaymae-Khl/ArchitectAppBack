<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class testController extends Controller
{
   public function calculateDistance(Request $request)
    {
        $request->validate([
            'X' => 'required|numeric',
            'Y' => 'required|numeric'
        ]);
        
        // Your office coordinates (replace with your actual office location) 
        $officeLat = 35.77077075709555; 
        $officeLon =  -5.811986918615166;
        $userLat = $request->X;
        $userLon = $request->Y;
        
        $distance = $this->haversineDistance($officeLat, $officeLon, $userLat, $userLon);
        
        return response()->json([
            'distance' => round($distance, 2),
            'unit' => 'Meters'
        ]);
    }
    
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Earth's radius in metres
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }
}
