<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\SalarieePaieInterface;
use App\Models\MasseSalariale;
use App\Models\IrSalaire;
use App\Models\SalariePaie;
use App\Models\PrimeSalaire;

   use Carbon\Carbon;

class SalarieePaieService implements SalarieePaieInterface
{
    public function createMasseSalariale(array $data)
    {
        return MasseSalariale::create($data);
    }

public function getAll()
{
  

    return MasseSalariale::All();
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
     
    return MasseSalariale:: select('id', 'Rubrique','Salaire')->get();
                         
} 



public function createSalariePaie(array $data)
{
    
        $data['month'] = Carbon::now()->month;
        $data['year'] = Carbon::now()->year;
    // 🔹 8. Vérifier si la paie existe déjà (important)
    $exists = SalariePaie::where('employe_id', $data['employe_id'])
        ->where('month', $data['month'])
        ->where('year', $data['year'])
        ->exists();

    if ($exists) {
        throw new \Exception("La paie de cet employé existe déjà pour ce mois.");
    }

    // 🔹 9. Enregistrer la paie
    return SalariePaie::create([
        'employe_id' => $data['employe_id'],
        'month' => $data['month'],
        'year' => $data['year'],

        'salaire_base' =>  $data['salaire_base'],
        'avantages' =>  $data['avantages'],
        'primes' =>  $data['primes'],
        'heures_sup' =>  $data['heures_sup'],
        'montant_heures_sup' =>  $data['montant_heures_sup'],
        'total_montant_heures_sup' => $data['total_montant_heures_sup'],

        'absences' =>  $data['absences'],
        'montant_par_absence' => $data['montant_par_absence'],
        'total_montant_absences' =>  $data['total_montant_absences'],

        'salaire_brut' => $data['salaire_brut'],
        'charges_sociales' => $data['charges_sociales'],
        'taux_ir' => $data['taux_ir'],
        'ir' => $data['ir'],
        'taux_prime' => $data['taux_prime'],
        'TypePrime' => $data['TypePrime'],
        'fiche_paie' => $data['fiche_paie'],
        'AMO' => $data['AMO'],
        'CNSS' => $data['CNSS'],

        'salaire_net' => $data['salaire_net'],
    ]);
}
    public function getAllSalariePaiements($year, $month){
        return SalariePaie::where('year', $year)
            ->where('month', $month)
            ->with('employe.user') // Charger les données de l'employé
            ->get();
    }


// ir salaire methods 
public function createIrSalaire(array $data)
{
    return IrSalaire::create($data);

}
public function getAllIrSalaires()
{
    return IrSalaire::all();
}




//SalaiarePrime
public function getAllSalairePrimes()
{
    return PrimeSalaire::All();
}
 public function getPrimejustNature()
{
    return PrimeSalaire::select('id', 'Type_prime')->get();
}
public function createNewPrime(array $data)
{
    return PrimeSalaire::create($data);
}
public function deletePrime($Id)
{
    $prime = PrimeSalaire::findOrFail($Id);
    $prime->delete();
    return true;
}
public function updatePrime($id, array $data)
{
    $prime = PrimeSalaire::findOrFail($id);

    // Update fields
    $prime->update($data);

    return $prime;
}
}

