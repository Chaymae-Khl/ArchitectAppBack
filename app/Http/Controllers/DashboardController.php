<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\DashboardInterface;
use App\Models\ProjectphaseEtudeSubphase;
use Carbon\Carbon;
 use Illuminate\Support\Facades\DB;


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
public function phasesDuration()
{
    $data = DB::table('phase_etudesubphase_seances as s')
        ->join('projectphase_etude_subphases as sp', 's.subphaseid', '=', 'sp.id')
        ->join('projectphase_etudes as pe', 'sp.projectphase_etude_id', '=', 'pe.id')
        ->join('projects as p', 'pe.project_id', '=', 'p.id')
        ->join('offers as o', 'p.offer_id', '=', 'o.id')
        ->select(
            'o.prestation_type',
            'sp.name as phase',
            DB::raw('SUM(s.duree) as total_hours')
        )
        ->groupBy('o.prestation_type', 'sp.name')
        ->get();

    $result = [];

    foreach ($data as $row) {
        $type = $row->prestation_type;
        $phase = strtoupper($row->phase);

        // ensure only valid phases
        if (!in_array($phase, ['APS', 'APD', 'DCE', 'PE'])) {
            continue;
        }

        if (!isset($result[$type])) {
            $result[$type] = [
                'APS' => 0,
                'APD' => 0,
                'DCE' => 0,
                'PE'  => 0,
            ];
        }

        $result[$type][$phase] = (float) $row->total_hours;
    }

    // format for chart
    return response()->json([
        'labels' => array_keys($result),
        'datasets' => [
            [
                'label' => 'APS',
                'data' => array_values(array_map(fn($r) => $r['APS'], $result))
            ],
            [
                'label' => 'APD',
                'data' => array_values(array_map(fn($r) => $r['APD'], $result))
            ],
            [
                'label' => 'DCE',
                'data' => array_values(array_map(fn($r) => $r['DCE'], $result))
            ],
            [
                'label' => 'PE',
                'data' => array_values(array_map(fn($r) => $r['PE'], $result))
            ],
        ]
    ]);
}
 }