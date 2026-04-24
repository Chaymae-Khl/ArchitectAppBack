<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\attendances;
use App\Models\User;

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
 public function ListeOfPresentsAndAbsenceForEmployee(Request $request)
{
    $date = $request->date  ;

    $users = User::with(['attendances' => function ($q) use ($date) {
        $q->where('date', $date);
    }])->get();

    $result = $users->map(function ($user) use ($date) {
        $attendance = $user->attendances->first();

        return [
            'user_id' => $user->id,
            'name' => $user->name,
            'date' => $date,
            'status' => $attendance ? 'present' : 'absent',
            'check_in_at' => $attendance->check_in_at ?? null,
        ];
    });

    return response()->json($result);
}
}
