<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\SalarieePaieInterface;
use App\Models\MasseSalariale;
   use Carbon\Carbon;

class SalarieePaieService implements SalarieePaieInterface
{
    public function createMasseSalariale(array $data)
    {
        return MasseSalariale::create($data);
    }

public function getAll()
{
    $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;

    return MasseSalariale::where('month', $currentMonth)
                         ->where('year', $currentYear)
                         ->get();
}
    public function deleteMasseSalarialeById($id)
    {
        $masse = MasseSalariale::findOrFail($id);
        $masse->delete();
        return true;    }
       
   public function GetMasseByMonth($request)
{
    $month = $request['month'];
    $year = $request['year'];

    return response()->json(
        MasseSalariale::where('month', $month)   
            ->where('year', $year)
            ->get()
    );
}

public function updateMasseSalarialeById($id, array $data)
{
    $masse = MasseSalariale::findOrFail($id);

    // Update fields
    $masse->update($data);

    return $masse;
}
public function getMasseSalarialeForSelect()
{
     $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;
    return MasseSalariale::where('month', $currentMonth)
                         ->where('year', $currentYear)->select('id', 'Rubrique','Salaire')->get();
                         
} 
}

