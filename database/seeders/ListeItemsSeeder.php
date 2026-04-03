<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ListeItemsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('_liste_items')->insert([
        // Price Bordereau items
        ['item' => 'Signature du contrat', 'type' => 'price_bordereau'],
        ['item' => 'Etude préliminaire', 'type' => 'price_bordereau'],
        
        // Frais Divers items
        ['item' => 'Frais de déplacement', 'type' => 'frais_divers'],
        ['item' => 'Frais de documentation', 'type' => 'frais_divers'],
        
        // Phase Suivis items
        ['item' => 'Phase 1: Initial Review', 'type' => 'phase_suivis'],
        ['item' => 'Phase 2: Design Approval', 'type' => 'phase_suivis'],
    ]);
    }
}
