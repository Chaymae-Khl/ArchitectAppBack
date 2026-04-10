<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PrimeSalaire;

class IPrimeSalaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime d’ancienneté','Nature' => 'Salaire','Formule_calcul' => '% × salaire de base (5% → 25%)','quand' => 'Chaque mois','obligation' => 'Oui']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de fonction','Nature' => 'Salaire','Formule_calcul' => 'Montant fixe ou % du salaire','quand' => 'Chaque mois','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de responsabilité','Nature' => 'Salaire','Formule_calcul' => 'Montant fixe','quand' => 'Chaque mois','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime d’assiduité','Nature' => 'Performance','Formule_calcul' => 'Montant fixe (si absence = 0)','quand' => 'Mensuelle si conditions respectées','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de rendement','Nature' => 'Performance','Formule_calcul' => 'Basée sur objectifs','quand' => 'Variable (mensuelle/trimestrielle)','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime d’objectif','Nature' => 'Performance','Formule_calcul' => 'montant selon objectifs atteints','quand' => 'Variable','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de risque','Nature' => 'Conditions de travail','Formule_calcul' => 'Montant fixe ou %','quand' => 'Chaque mois','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de nuit','Nature' => 'Conditions de travail','Formule_calcul' => '% majoration du salaire horaire','quand' => 'Selon heures de travail','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de nuit','Nature' => 'Conditions de travail','Formule_calcul' => '% majoration du salaire horaire','quand' => 'Selon heures de travail','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de salissure','Nature' => 'Indemnité','Formule_calcul' => 'Montant fixe','quand' => 'Chaque mois','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de panier','Nature' => 'Indemnité','Formule_calcul' => 'Montant fixe/jour travaillé','quand' => 'Chaque mois','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de transport','Nature' => 'Indemnité','Formule_calcul' => 'Montant fixe','quand' => 'Chaque mois','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de logement','Nature' => 'Indemnité','Formule_calcul' => 'Montant fixe ou valeur avantage','quand' => 'Chaque mois','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime de fin d’année (13e mois)','Nature' => 'Exceptionnelle','Formule_calcul' => 'Souvent = 1 mois de salaire','quand' => '1 fois/an','obligation' => 'Non']);
        PrimeSalaire::firstOrCreate(['Type_prime' => 'Prime exceptionnelle','Nature' => 'Exceptionnelle','Formule_calcul' => 'Montant libre','quand' => 'Occasionnelle','obligation' => 'Non']);

    }
}
