<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlanComptable;
use App\Models\Taxe;
use App\Models\Tiers;

class PlanComptableSeeder extends Seeder
{
    public function run(): void
    {
        PlanComptable::firstOrCreate(['numero' => '44110000','intitule'=> 'fournisseur']);
        PlanComptable::firstOrCreate(['numero' => '51610000','intitule'=> 'caisses']);
        PlanComptable::firstOrCreate(['numero' => '34210000','intitule'=> 'client']);
        PlanComptable::firstOrCreate(['numero' => '51410000','intitule'=> 'Banque']);

        // TVA RECUPERABLE
        $tvaRecuperable = PlanComptable::firstOrCreate([
            'numero' => '34550000',
            'intitule'=> 'Etat - TVA recuperable'
        ]);

        $taxRates = [20,16,10,7];

        foreach ($taxRates as $rate) {

            $taxe = Taxe::firstOrCreate([
                'taux' => $rate
            ]);

            Tiers::firstOrCreate([
                'plan_comptable_id' => $tvaRecuperable->id,
                'tierable_id' => $taxe->id,
                'tierable_type' => Taxe::class,
                'name' => 'TVA '.$rate.'%'
            ]);
        }

        // TVA FACTUREE
        $tvaFacturee = PlanComptable::firstOrCreate([
            'numero' => '44550000',
            'intitule'=> 'Etat, TVA facturee'
        ]);

        $taxe20 = Taxe::firstOrCreate([
            'taux' => 20
        ]);

        Tiers::firstOrCreate([
            'plan_comptable_id' => $tvaFacturee->id,
            'tierable_id' => $taxe20->id,
            'tierable_type' => Taxe::class,
            'name' => 'TVA 20%'
        ]);

        PlanComptable::firstOrCreate(['numero' => '61254000','intitule'=> 'Achats de fournitures de bureau']);
        PlanComptable::firstOrCreate(['numero' => '61292000','intitule'=> 'achats de matieres et fournitures consommables']);
        PlanComptable::firstOrCreate(['numero' => '51611000','intitule'=> 'Caisse Centrale']);
        PlanComptable::firstOrCreate(['numero' => '71240000','intitule'=> 'Ventes de services produits au Maroc']);
        PlanComptable::firstOrCreate(['numero' => '23110000','intitule'=> 'Terrains nus']);
            PlanComptable::firstOrCreate(['numero' => '11110000 ','intitule'=> 'Capital Social']);
}
}
