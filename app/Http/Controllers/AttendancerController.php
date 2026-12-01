<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\attendances;
use App\Models\User;
use App\Interfaces\OfficeInterface;
use Carbon\Carbon;
use App\Models\Tasks;

class AttendancerController extends Controller
{



protected $officeInterface;

    public function __construct(OfficeInterface $officeInterface)
    {
        $this->officeInterface = $officeInterface;
    }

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
    $userId = auth()->id();
  // Heure réelle
    $checkIn = now();
    // ==========================================================
    // HORAIRES DU BUREAU
    // ==========================================================
   $officeWorkHours = $this->officeInterface->getOfficeHourWork(); if (!$officeWorkHours) { 
    return response()->json(
        [ 'message' => 'Les horaires du bureau ne sont pas configurés.' ], 422); } 
        // IMPORTANT : // Le retour est un array, donc on utilise ['...'] 
        $officeStart = $officeWorkHours['workstartTime']; 
        $officeEnd = $officeWorkHours['workendTime']; 
        if (!$officeStart || !$officeEnd) { 
            return response()->json([ 'message' => 'L\'heure de début ou de fin du bureau n\'est pas configurée.' ], 422);
             }

  

    // ==========================================================
    // VÉRIFIER SI DÉJÀ PRÉSENT AUJOURD'HUI
    // ==========================================================
    $attendance = attendances::where('user_id', $userId)
        ->whereDate('date', $checkIn->toDateString())
        ->first();

    if ($attendance) {

        $lateMinutes = (int) ($attendance->late_minutes ?? 0);

        return response()->json([
            'message' => 'Vous êtes déjà enregistré(e) aujourd\'hui.',
            'attendance' => $attendance,

            // Valeur enregistrée en minutes
            // Exemple : 15, 30, 60, 75
            'late_minutes' => $lateMinutes,

            // Valeur formatée
            // Exemple : 00:15, 00:30, 01:00, 01:15
            'late_time' => sprintf(
                '%02d:%02d',
                floor($lateMinutes / 60),
                $lateMinutes % 60
            ),
        ], 200);
    }

    // ==========================================================
    // HEURE DE DÉBUT DU BUREAU
    // ==========================================================
    $officeStartDateTime = $checkIn->copy()
        ->setTimeFromTimeString($officeStart);

    // ==========================================================
    // CALCUL DU RETARD
    // ==========================================================

        // heeeeere we removed the -60 to calculate th elate correctlyyyy

   $lateMinutes = 0;

if ($checkIn->greaterThan($officeStartDateTime)) {

    $lateSeconds = $officeStartDateTime->diffInSeconds($checkIn);

    // Convert to minutes, then remove 1 hour (60 minutes)
    $lateMinutes = (int) floor($lateSeconds / 60) - 60;

    // Avoid negative values
    $lateMinutes = max(0, $lateMinutes);
}
 $lateTime = sprintf(
        '%02d:%02d',
        floor($lateMinutes / 60),
        $lateMinutes % 60
    );
    // ==========================================================
    // CRÉATION DE LA PRÉSENCE
    // ==========================================================
    $attendance = attendances::create([

        'user_id' => $userId,

        'date' => $checkIn->toDateString(),

        'status' => 'present',

        'check_in_at' => $checkIn,

        // Retard stocké en MINUTES
        'late_minutes' => $lateMinutes,
        'late_hours'=> $lateTime,
        // Horaire prévu de sortie
        'scheduled_checkout' => $officeEnd,

        // Initialisation
        'extra_minutes' => 0,

        'status_checkout' => null,

        'heuresTravail' => null,
    ]);

    // ==========================================================
    // FORMATAGE DU RETARD POUR L'AFFICHAGE
    // ==========================================================
   

    // ==========================================================
    // RÉPONSE API
    // ==========================================================
    return response()->json([

        'message' => 'Présence enregistrée avec succès.',

        'attendance' => $attendance,

        'check_in_at' => $attendance->check_in_at,

        'check_in_hour' => $checkIn->format('H:i:s'),

        'office_start' => $officeStart,

        'scheduled_checkout' => $officeEnd,

        // Valeur numérique enregistrée en base
        // Exemple : 15
        'late_minutes' => $lateMinutes,

        // Valeur formatée pour l'affichage
        // Exemple : "00:15"
        'late_time' => $lateTime,

        'status' => 'present',

    ], 201);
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
            'late_hours' => $attendance->late_hours?? null ,
            'late_minutes' => $attendance->late_minutes?? null ,
            'extra_minutes' => $attendance->extra_minutes?? null ,
            'extra_hours' => $attendance->extra_hours ?? null,
        ];
    });

    return response()->json($result);
}
public function getTodayCheckInTime(Request $request)
{
    $attendance = attendances::where('user_id', auth()->id())
        ->whereDate('date', now()->toDateString())
        ->first();

    if (!$attendance) {

        return response()->json([
            'message' => 'Aucun check-in pour aujourd\'hui',

            'check_in_time' => null,
            'check_in_hour' => null,

            'check_out_at' => null,

            'heuresTravail' => '00:00:00',

            'extra_minutes' => 0,

            'late_minutes' => 0,

            'late_time' => '00:00',

            'status_checkout' => null,

            'date' => now()->toDateString(),

            'hasCheckedIn' => false
        ], 200);
    }

    $lateMinutes = $attendance->late_minutes ?? 0;
    $extraMinutes = $attendance->extra_minutes ?? 0;

    return response()->json([

        'message' => 'Check-in time retrieved successfully',

        'hasCheckedIn' => true,

        'check_in_time' => $attendance->check_in_at,

        'check_in_hour' => $attendance->check_in_at
            ? $attendance->check_in_at->format('H:i:s')
            : null,

        'check_out_at' => $attendance->check_out_at,

        'heuresTravail' =>
            $attendance->heuresTravail ?? '00:00:00',

        'extra_minutes' => $extraMinutes,

        'overtime_time' => sprintf(
            '%02d:%02d',
            floor($extraMinutes / 60),
            $extraMinutes % 60
        ),

        'late_minutes'=> sprintf(
            '%02d:%02d',
            floor($lateMinutes / 60),
            $lateMinutes % 60
        ),
 
        'status_checkout' =>
            $attendance->status_checkout,

        'scheduled_checkout' =>
            $attendance->scheduled_checkout,

        'date' => $attendance->date
    ], 200);
}
public function checkout(Request $request)
{
    // ==========================================================
    // RECHERCHER LE CHECK-IN DU JOUR
    // ==========================================================
    $attendance = attendances::where('user_id', auth()->id())
        ->whereDate('date', now()->toDateString())
        ->whereNull('check_out_at')
        ->first();

    if (!$attendance) {
        return response()->json([
            'message' => 'Aucun check-in actif trouvé pour aujourd\'hui.'
        ], 404);
    }

    // ==========================================================
    // HEURE ACTUELLE
    // ==========================================================
    $checkOut = now();

    // ==========================================================
    // ENREGISTRER LE CHECKOUT
    // ==========================================================
    $attendance->check_out_at = $checkOut;


    // ==========================================================
    // CALCUL DES HEURES SUPPLÉMENTAIRES
    // ==========================================================

    $extraMinutes = 0;

    if ($attendance->scheduled_checkout) {

        /*
        |--------------------------------------------------------------------------
        | scheduled_checkout peut être :
        |  - DATETIME : 2026-09-30 17:00:00
        |  - TIME     : 17:00:00
        |--------------------------------------------------------------------------
        */

        $scheduledCheckoutValue = $attendance->scheduled_checkout;

        if (strlen($scheduledCheckoutValue) <= 8) {

            // Si la DB contient seulement "17:00:00"
            $scheduledCheckout = \Carbon\Carbon::createFromFormat(
                'Y-m-d H:i:s',
                $attendance->date . ' ' . $scheduledCheckoutValue
            );

        } else {

            // Si la DB contient un DATETIME complet
            $scheduledCheckout = \Carbon\Carbon::parse(
                $scheduledCheckoutValue
            );
        }

        // ======================================================
        // SI CHECKOUT APRÈS L'HEURE PRÉVUE
        // ======================================================
        if ($checkOut->greaterThan($scheduledCheckout)) {

            $extraSeconds = $scheduledCheckout->diffInSeconds($checkOut);

            // Même logique que pour le retard :
            // conversion secondes -> minutes
            $extraMinutes = (int) floor($extraSeconds / 60)-60;

            // Évite toute valeur négative
            $extraMinutes = max(0, $extraMinutes);
        }
    }


    // ==========================================================
    // FORMATAGE DES HEURES SUPPLÉMENTAIRES
    // ==========================================================

    $extraHours = sprintf(
        '%02d:%02d',
        floor($extraMinutes / 60),
        $extraMinutes % 60
    );


    // ==========================================================
    // ENREGISTRER LES HEURES SUPPLÉMENTAIRES
    // ==========================================================

    $attendance->extra_minutes = $extraMinutes;

    // IMPORTANT :
    // si ta colonne extra_hours existe dans la table
    $attendance->extra_hours = $extraHours;


    // ==========================================================
    // STATUS CHECKOUT
    // ==========================================================

    $attendance->status_checkout =
        $extraMinutes > 0
            ? 'overtime'
            : 'normal';


    // ==========================================================
    // CALCUL DU TEMPS TOTAL TRAVAILLÉ
    // ==========================================================

    $checkIn = \Carbon\Carbon::parse(
        $attendance->check_in_at
    );

    $workedSeconds = $checkIn->diffInSeconds($checkOut);

    $workedHours = floor($workedSeconds / 3600);

    $workedMinutes = floor(
        ($workedSeconds % 3600) / 60
    );

    $workedRemainingSeconds = $workedSeconds % 60;

    $attendance->heuresTravail = sprintf(
        '%02d:%02d:%02d',
        $workedHours,
        $workedMinutes,
        $workedRemainingSeconds
    );


    // ==========================================================
    // SAUVEGARDE
    // ==========================================================

    $attendance->save();


    // ==========================================================
    // RÉPONSE API
    // ==========================================================

    return response()->json([

        'message' => 'Checkout effectué avec succès',

        'attendance' => $attendance,

        'check_in_at' =>
            $attendance->check_in_at,

        'check_out_at' =>
            $attendance->check_out_at,

        'scheduled_checkout' =>
            $attendance->scheduled_checkout,

        // Temps total travaillé
        'heuresTravail' =>
            $attendance->heuresTravail,

        // Valeur numérique
        // Exemple : 75
        'extra_minutes' =>
            $extraMinutes,

        // Valeur formatée
        // Exemple : "01:15"
        'extra_hours' =>
            $extraHours,

        // Pour Angular
        'overtime_time' =>
            $extraHours,

        'status_checkout' =>
            $attendance->status_checkout

    ], 200);
}

public function getMyAsiduite(Request $request)
{
    $userId = $request->id;

    // ==========================================================
    // MOIS
    // Format attendu : 2026-10
    // Si aucun mois n'est envoyé -> mois actuel
    // ==========================================================

    $month = $request->month
        ? \Carbon\Carbon::createFromFormat('Y-m', $request->month)
        : now();

    $startDate = $month->copy()->startOfMonth();
    $endDate   = $month->copy()->endOfMonth();


    // ==========================================================
    // JOURS OUVRÉS DU MOIS
    // Lundi -> Vendredi
    // ==========================================================

    $expectedWorkingDays = 0;

    $currentDate = $startDate->copy();

    while ($currentDate->lte($endDate)) {

        if ($currentDate->dayOfWeekIso <= 5) {
            $expectedWorkingDays++;
        }

        $currentDate->addDay();
    }


    // ==========================================================
    // RÉCUPÉRER LES PRÉSENCES DU MOIS
    // ==========================================================

    $attendances = attendances::where('user_id', $userId)
        ->whereBetween('date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])
        ->get();


    // ==========================================================
    // JOURS PRÉSENTS
    // ==========================================================

    $presentDays = $attendances
        ->where('status', 'present')
        ->count();


    // ==========================================================
    // JOURS ABSENTS
    // ==========================================================

    $absentDays = max(
        0,
        $expectedWorkingDays - $presentDays
    );


    // ==========================================================
    // RETARDS
    // ==========================================================

    $lateDays = $attendances
        ->filter(function ($attendance) {

            return $attendance->status === 'present'
                && (int) ($attendance->late_minutes ?? 0) > 0;
        })
        ->count();


    // ==========================================================
    // JOURS À L'HEURE
    // ==========================================================

    $onTimeDays = $attendances
        ->filter(function ($attendance) {

            return $attendance->status === 'present'
                && (int) ($attendance->late_minutes ?? 0) <= 0;
        })
        ->count();


    // ==========================================================
    // TOTAL RETARD
    // ==========================================================

    $totalLateMinutes = $attendances->sum(function ($attendance) {

        return max(
            0,
            (int) ($attendance->late_minutes ?? 0)
        );
    });


    // ==========================================================
    // TOTAL HEURES SUPPLÉMENTAIRES
    //
    // On utilise extra_minutes comme valeur fiable.
    // ==========================================================

    $totalExtraMinutes = $attendances->sum(function ($attendance) {

        return max(
            0,
            (int) ($attendance->extra_minutes ?? 0)
        );
    });


    // ==========================================================
    // FORMAT RETARD
    // Exemple : 125 minutes -> 02:05
    // ==========================================================

    $lateHours = floor($totalLateMinutes / 60);

    $lateMinutes = $totalLateMinutes % 60;

    $totalLateTime = sprintf(
        '%02d:%02d',
        $lateHours,
        $lateMinutes
    );


    // ==========================================================
    // FORMAT HEURES SUPPLÉMENTAIRES
    // Exemple : 180 minutes -> 03:00
    // ==========================================================

    $extraHours = floor($totalExtraMinutes / 60);

    $extraMinutes = $totalExtraMinutes % 60;

    $totalExtraTime = sprintf(
        '%02d:%02d',
        $extraHours,
        $extraMinutes
    );


    // ==========================================================
    // TAUX DE PRÉSENCE
    // ==========================================================

    $presenceRate = $expectedWorkingDays > 0
        ? ($presentDays / $expectedWorkingDays) * 100
        : 0;


    // ==========================================================
    // TAUX DE PONCTUALITÉ
    // ==========================================================

    $punctualityRate = $presentDays > 0
        ? ($onTimeDays / $presentDays) * 100
        : 0;


    // ==========================================================
    // TAUX DE RETARD
    // ==========================================================

    $lateRate = $presentDays > 0
        ? ($lateDays / $presentDays) * 100
        : 0;


    // ==========================================================
    // NOTE D'ASSIDUITÉ
    //
    // Présence       = 60%
    // Ponctualité    = 40%
    //
    // Les heures supplémentaires ne donnent PAS de bonus
    // à la note d'assiduité.
    //
    // Elles sont affichées séparément.
    // ==========================================================

    $asiduiteScore =
        ($presenceRate * 0.60)
        +
        ($punctualityRate * 0.40);


    // Sécurité : entre 0 et 100

    $asiduiteScore = min(
        100,
        max(0, $asiduiteScore)
    );


    // ==========================================================
    // ÉVALUATION
    // ==========================================================

    if ($asiduiteScore >= 95) {

        $level = 'Excellent';

    } elseif ($asiduiteScore >= 85) {

        $level = 'Très bonne';

    } elseif ($asiduiteScore >= 75) {

        $level = 'Bonne';

    } elseif ($asiduiteScore >= 60) {

        $level = 'Moyenne';

    } else {

        $level = 'À améliorer';
    }


    // ==========================================================
    // RETOUR API
    // ==========================================================

    return response()->json([

        'success' => true,

        'data' => [

            // --------------------------------------------------
            // EMPLOYÉ
            // --------------------------------------------------

            'user_id' => $userId,

            // --------------------------------------------------
            // MOIS
            // --------------------------------------------------

            'month' => $month->format('Y-m'),

            'month_label' => $month->translatedFormat('F Y'),

            // --------------------------------------------------
            // JOURS
            // --------------------------------------------------

            'expected_working_days' =>
                $expectedWorkingDays,

            'present_days' =>
                $presentDays,

            'absent_days' =>
                $absentDays,

            // --------------------------------------------------
            // PONCTUALITÉ
            // --------------------------------------------------

            'on_time_days' =>
                $onTimeDays,

            'late_days' =>
                $lateDays,

            'late_rate' =>
                round($lateRate, 2),

            // --------------------------------------------------
            // RETARD
            // --------------------------------------------------

            'total_late_minutes' =>
                $totalLateMinutes,

            'total_late_hours' =>
                $totalLateMinutes / 60,

            'total_late_time' =>
                $totalLateTime,

            // --------------------------------------------------
            // HEURES SUPPLÉMENTAIRES
            // --------------------------------------------------

            'total_extra_minutes' =>
                $totalExtraMinutes,

            'total_extra_hours' =>
                round($totalExtraMinutes / 60, 2),

            'total_extra_time' =>
                $totalExtraTime,

            // --------------------------------------------------
            // TAUX
            // --------------------------------------------------

            'presence_rate' =>
                round($presenceRate, 2),

            'punctuality_rate' =>
                round($punctualityRate, 2),

            // --------------------------------------------------
            // ÉVALUATION
            // --------------------------------------------------

            'asiduite_score' =>
                round($asiduiteScore, 2),

            'asiduite_note' =>
                round($asiduiteScore),

            'asiduite_level' =>
                $level
        ]

    ], 200);
}

//this is the generale emplyee evaluation that take 50% attendence and 50% task evaluation
public function getAllEmployeesEvaluation(Request $request)
{
    try {

        $month = $request->month ?? now()->format('Y-m');

        $monthDate = Carbon::createFromFormat('Y-m', $month);

        $startDate = $monthDate->copy()->startOfMonth();
        $endDate   = $monthDate->copy()->endOfMonth();


        // ==========================================================
        // EXPECTED WORKING DAYS
        // ==========================================================

        $expectedWorkingDays = 0;

        $date = $startDate->copy();

        while ($date->lte($endDate)) {

            if ($date->dayOfWeekIso <= 5) {
                $expectedWorkingDays++;
            }

            $date->addDay();
        }


        // ==========================================================
        // EMPLOYEES
        // ==========================================================

        $users = User::orderBy('name')->get();


        // ==========================================================
        // ATTENDANCES
        // ==========================================================

        $allAttendances = attendances::whereBetween('date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])
        ->get()
        ->groupBy('user_id');


        // ==========================================================
        // TASKS
        // ==========================================================

        $allTasks = Tasks::whereNotNull('end_date')
            ->get()
            ->groupBy('userTask');


        // ==========================================================
        // EVALUATION
        // ==========================================================

        $employees = $users->map(function ($user) use (
            $allAttendances,
            $allTasks,
            $expectedWorkingDays
        ) {

            /*
             * ASSIDUITÉ
             */

            $attendances = $allAttendances->get(
                $user->id,
                collect()
            );

            $presentDays = $attendances
                ->where('status', 'present')
                ->count();

            $onTimeDays = $attendances
                ->where('status', 'present')
                ->filter(function ($attendance) {
                    return (int) $attendance->late_minutes <= 0;
                })
                ->count();

            $presenceRate = $expectedWorkingDays > 0
                ? ($presentDays / $expectedWorkingDays) * 100
                : 0;

            $punctualityRate = $presentDays > 0
                ? ($onTimeDays / $presentDays) * 100
                : 0;

            $assiduiteNote = round(
                ($presenceRate * 0.60) +
                ($punctualityRate * 0.40),
                2
            );


            /*
             * TASK EVALUATION
             */

            $tasks = $allTasks->get(
                $user->id,
                collect()
            );

            $onTimeTasks = 0;
            $lateTasks   = 0;

            foreach ($tasks as $task) {

                $endDate = Carbon::parse($task->end_date);

                $status = mb_strtolower(
                    trim((string) $task->status)
                );

                $completed = in_array($status, [
                    'Terminée',
                   
                    'done'
                ]);

                if ($completed && $task->completed_at) {

                    $completedAt = Carbon::parse(
                        $task->completed_at
                    );

                    if (
                        $completedAt->lte(
                            $endDate->copy()->addMinutes(5)
                        )
                    ) {
                        $onTimeTasks++;
                    } else {
                        $lateTasks++;
                    }

                } elseif (!$completed) {

                    if (now()->gt($endDate->copy()->addDay())) {
                        $lateTasks++;
                    }
                }
            }

            $evaluatedTasks = $onTimeTasks + $lateTasks;

            $taskNote = $evaluatedTasks > 0
                ? round(
                    ($onTimeTasks / $evaluatedTasks) * 100,
                    2
                )
                : 0;


            /*
             * GENERAL NOTE
             */

            $generalNote = round(
                ($assiduiteNote * 0.50) +
                ($taskNote * 0.50),
                2
            );


            return [

                'user_id' => $user->id,

                'employee_name' => $user->name,

                'assiduite_note' => $assiduiteNote,

                'task_note' => $taskNote,

                'general_note' => $generalNote,

            ];
        });


        return response()->json([
            'success' => true,
            'month' => $month,
            'employees' => $employees->values()
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
}