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
            'check_out_at' => $attendance->check_out_at ?? null,
            'extra_minutes' => $attendance->extra_minutes ?? null,
            'heuresTravail' => $attendance->heuresTravail ?? null,
        ];
    });

    return response()->json($result);
}
public function getTodayCheckInTime(Request $request)
{
    $attendance = attendances::where('user_id', auth()->id())
        ->whereDate('date', now())
        ->first();

    if (!$attendance || !$attendance->check_in_at) {
        return response()->json([
            'message' => 'No check-in found for today',
            'check_in_time' => null,
            'check_out_at' => null,
            'heuresTravail' => null,
            'extra_minutes' => 0,
            'date' => now()->toDateString()
        ], 404);
    }

    return response()->json([
        'message' => 'Check-in time retrieved successfully',

        'check_in_time' => $attendance->check_in_at,

        'check_in_hour' => date(
            'H:i:s',
            strtotime($attendance->check_in_at)
        ),

        'check_out_at' => $attendance->check_out_at,

        // IMPORTANT
        'heuresTravail' => $attendance->heuresTravail,

        'extra_minutes' => $attendance->extra_minutes ?? 0,

        'status_checkout' => $attendance->status_checkout,

        'date' => $attendance->date
    ]);
}

public function checkout(Request $request)
{
    $attendance = attendances::where('user_id', auth()->id())
        ->whereDate('date', now()->toDateString())
        ->whereNull('check_out_at')
        ->first();

    if (!$attendance) {
        return response()->json([
            'message' => 'Aucun check-in actif trouvé pour aujourd\'hui.'
        ], 404);
    }

    // Heure actuelle = heure de checkout
    $checkOut = now();

    // Enregistrer l'heure de checkout
    $attendance->check_out_at = $checkOut;

    /*
    |--------------------------------------------------------------------------
    | Heure de sortie prévue
    |--------------------------------------------------------------------------
    |
    | Exemple :
    | scheduled_checkout = 17:00:00
    |
    | Si l'employé sort à 18:15:00
    | extra_minutes = 75
    |
    */

    $extraMinutes = 0;

    if ($attendance->scheduled_checkout) {

        $scheduledCheckout = \Carbon\Carbon::parse(
            $attendance->date . ' ' . $attendance->scheduled_checkout
        );

        if ($checkOut->greaterThan($scheduledCheckout)) {

            $extraMinutes = $scheduledCheckout->diffInMinutes($checkOut);

        }
    }

    $attendance->extra_minutes = $extraMinutes;

    /*
    |--------------------------------------------------------------------------
    | Status checkout
    |--------------------------------------------------------------------------
    */

    if ($extraMinutes > 0) {
        $attendance->status_checkout = 'overtime';
    } else {
        $attendance->status_checkout = 'normal';
    }

    $attendance->save();

    /*
    |--------------------------------------------------------------------------
    | Temps travaillé
    |--------------------------------------------------------------------------
    */

$checkIn = \Carbon\Carbon::parse($attendance->check_in_at);

$workedSeconds = $checkIn->diffInSeconds($checkOut);

$workedHours = floor($workedSeconds / 3600);

$workedMinutes = floor(
    ($workedSeconds % 3600) / 60
);

$workedRemainingSeconds = $workedSeconds % 60;


// Save worked time in database
$attendance->heuresTravail = sprintf(
    '%02d:%02d:%02d',
    $workedHours,
    $workedMinutes,
    $workedRemainingSeconds
);

$attendance->save();

    /*
    |--------------------------------------------------------------------------
    | Format overtime
    |--------------------------------------------------------------------------
    */

    $overtimeHours = floor($extraMinutes / 60);

    $overtimeRemainingMinutes = $extraMinutes % 60;

 return response()->json([

    'message' => 'Checkout effectué avec succès',

    'attendance' => $attendance,

    'check_in_at' => $attendance->check_in_at,

    'check_out_at' => $attendance->check_out_at,

    'heuresTravail' => $attendance->heuresTravail,

    'extra_minutes' => $extraMinutes,

    'overtime_time' => sprintf(
        '%02d:%02d',
        $overtimeHours,
        $overtimeRemainingMinutes
    ),

    'status_checkout' => $attendance->status_checkout

]);
}
}
