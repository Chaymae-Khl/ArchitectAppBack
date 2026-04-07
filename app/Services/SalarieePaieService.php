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
    // 🔹 1. Récupérer l'employé avec son poste
    $employe = Employe::with('MasseSalariale')->findOrFail($data['employe_id']);

    $poste = $employe->MasseSalariale;

    // 🔹 2. Données de base (depuis poste)
    $salaire_base = $poste->salaire_base;
    $avantages = $poste->avantages ?? 0;

    // 🔹 3. Données variables (depuis input)
    $primes = $data['primes'] ?? 0;
    $heures_sup = $data['heures_sup'] ?? 0;
    $absences = $data['absences'] ?? 0;

    // 🔹 4. Calcul salaire brut
    $salaire_brut = $salaire_base + $avantages + $primes + $heures_sup - $absences;

    // 🔹 5. Calcul charges sociales (ex: 20%)
    $taux_charges = $poste->charges_sociales ?? 0.2;
    $charges = $salaire_brut * $taux_charges;

    // 🔹 6. Calcul IR (simplifié)
    $ir = $salaire_brut * 0.1;

    // 🔹 7. Calcul salaire net
    $salaire_net = $salaire_brut - $charges - $ir;

    // 🔹 8. Vérifier si la paie existe déjà (important)
    $exists = Paie::where('employe_id', $employe->id)
        ->where('month', $data['month'])
        ->where('year', $data['year'])
        ->exists();

    if ($exists) {
        throw new \Exception("La paie de cet employé existe déjà pour ce mois.");
    }

    // 🔹 9. Enregistrer la paie
    return Paie::create([
        'employe_id' => $employe->id,
        'month' => $data['month'],
        'year' => $data['year'],

        'salaire_base' => $salaire_base,
        'avantages' => $avantages,
        'primes' => $primes,
        'heures_sup' => $heures_sup,
        'absences' => $absences,

        'salaire_brut' => $salaire_brut,
        'charges_sociales' => $charges,
        'ir' => $ir,

        'salaire_net' => $salaire_net,
    ]);
}
}

