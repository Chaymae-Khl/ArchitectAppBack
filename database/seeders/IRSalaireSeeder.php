<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\IrSalaire;

class IRSalaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          IrSalaire::firstOrCreate(['Tranche_Revenu_mensuel_Net' => '0 – 2500','debut_tranche' => '0','fin_tranche' => '2500','Taux' => '0','Somme_deduire' => '0']);
          IrSalaire::firstOrCreate(['Tranche_Revenu_mensuel_Net' => '2501 – 4166','debut_tranche' => '2501','fin_tranche' => '4166','Taux' => '10','Somme_deduire' => '250']);
          IrSalaire::firstOrCreate(['Tranche_Revenu_mensuel_Net' => '4167 – 5,000','debut_tranche' => '4167','fin_tranche' => '5000','Taux' => '20','Somme_deduire' => '666.67']);
          IrSalaire::firstOrCreate(['Tranche_Revenu_mensuel_Net' => '5001 – 6666','debut_tranche' => '5001','fin_tranche' => '6666','Taux' => '30','Somme_deduire' => '1166.67']);
          IrSalaire::firstOrCreate(['Tranche_Revenu_mensuel_Net' => '6667 – 15000','debut_tranche' => '6667','fin_tranche' => '15000','Taux' => '34','Somme_deduire' => '1433.33']);
          IrSalaire::firstOrCreate(['Tranche_Revenu_mensuel_Net' => 'Over 15000','debut_tranche' => '15001','fin_tranche' => '999999','Taux' => '38','Somme_deduire' => '2033.33']);

    }
}
     
 
