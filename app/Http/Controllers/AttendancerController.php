<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\attendances;

class AttendancerController extends Controller
{
   public function today(Request $request)
{
    $attendance = attendances::where('user_id', auth()->id())
        ->whereDate('date', now())
        ->first();

    return response()->json([
        'hasCheckedIn' => $attendance !== null,
        'attendance' => $attendance
    ]);
}
public function checkIn(Request $request)
{
    $attendance = attendances::create([
        'user_id' => auth()->id(),
        'date' => now()->toDateString(),
        'status' => 'present',
        'check_in_at' => now(),
    ]);

    return response()->json([
        'message' => 'Attendance marked as present',
        'attendance' => $attendance
    ]);
}

}
