<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use proj4php\Proj4php;
use proj4php\Proj;
use proj4php\Point;
use App\Models\Office;
class testController extends Controller
{
    // Moroccan UTM Zone (30N for most of Morocco, 29N for far west)
    private $utmZone = 'EPSG:32630'; // 30N covers most of Morocco (e.g., Casablanca, Rabat)
    // private $utmZone = 'EPSG:32629'; // Use 29N for far west (e.g., Tangier)

    public function calculateDistance(Request $request)
    {
        $request->validate([
            'X' => 'required|numeric|min:0', // UTM Easting (e.g., 500,000+)
            'Y' => 'required|numeric|min:0'  // UTM Northing (e.g., 3,500,000+)
        ]);

        // Office coordinates (UTM 30N, e.g., Rabat approx. 500000, 3950000)
        $office = Office::first();

if (!$office) {
    return response()->json([
        'message' => 'Office not found.'
    ], 404);
}

$officeX = $office->x;
$officeY = $office->y;

        // For distances < 50 km (same city/region), use Euclidean
        $distance = $this->euclideanDistance($officeX, $officeY, $request->X, $request->Y);

        // For larger distances, switch to Haversine
        if ($distance > 50000) { // If > 50 km, use Haversine
            $distance = $this->haversineWithUtm($officeX, $officeY, $request->X, $request->Y);
        }

        return response()->json([
            'distance' => round($distance / 1000, 2), // Convert to km
            'unit' => 'Kilometers',
            'method' => $distance > 50000 ? 'Haversine (UTM converted)' : 'Euclidean'
        ]);
    }

    // Euclidean distance (for small distances)
    private function euclideanDistance($x1, $y1, $x2, $y2)
    {
        return sqrt(pow($x2 - $x1, 2) + pow($y2 - $y1, 2));
    }

    // Convert UTM to Lat/Long, then Haversine
    private function haversineWithUtm($x1, $y1, $x2, $y2)
    {
        $proj4 = new Proj4php();
        $utm = new Proj($this->utmZone, $proj4);
        $wgs84 = new Proj('EPSG:4326', $proj4); // Lat/Long

        // Convert points to lat/long
        $point1 = new Point($x1, $y1);
        $point2 = new Point($x2, $y2);
        $latLong1 = $proj4->transform($utm, $wgs84, $point1);
        $latLong2 = $proj4->transform($utm, $wgs84, $point2);

        // Haversine formula
        return $this->haversineDistance(
            $latLong1->y, $latLong1->x, // Lat, Long
            $latLong2->y, $latLong2->x
        );
    }

    // Standard Haversine formula
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Earth's radius in meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }
}