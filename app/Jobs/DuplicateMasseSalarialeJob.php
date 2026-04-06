<?php

namespace App\Jobs;

use Illuminate\Foundation\Queue\Queueable;
use Carbon\Carbon;
use App\Models\MasseSalariale;
class DuplicateMasseSalarialeJob 
{
    use Queueable;
    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }
    /**
     * Execute the job.
     */
    public function handle(): void
    {
         $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;

    $exists = MasseSalariale::where('month', $currentMonth)
        ->where('year', $currentYear)
        ->exists();

    if ($exists) return;

    $lastMonth = Carbon::now()->subMonth();

    $data = MasseSalariale::where('month', $lastMonth->month)
        ->where('year', $lastMonth->year)
        ->get();

    foreach ($data as $item) {
        MasseSalariale::create([
            'Rubrique' => $item->Rubrique,
            'Salaire' => $item->Salaire,
            'Avantage' => $item->Avantage,
            'ChargeSociale' => $item->ChargeSociale,
            'Total' => $item->Total,
            'month' => $currentMonth,
            'year' => $currentYear,
        ]);
    }
    }
}
