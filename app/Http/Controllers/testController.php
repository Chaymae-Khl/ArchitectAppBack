<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class testController extends Controller
{
   public function calculateDistance(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);
        
        // Your office coordinates (replace with your actual office location)
        $officeLat = 35.77079687200449; 
        $officeLon =  -5.811965460943849;
        $userLat = $request->latitude;
        $userLon = $request->longitude;
        
        $distance = $this->haversineDistance($officeLat, $officeLon, $userLat, $userLon);
        
        return response()->json([
            'distance' => $distance,
            'unit' => 'kilometers'
        ]);
    }
    
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }
}
