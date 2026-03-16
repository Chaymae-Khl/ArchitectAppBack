<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\journals;

class JournalsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        journals::firstOrCreate(['name' => 'Achat']);
        journals::firstOrCreate(['name' => 'Vente']);
        journals::firstOrCreate(['name' => 'Banque']);
        journals::firstOrCreate(['name' => 'Caisse']);
        journals::firstOrCreate(['name' => 'Salaire']);

        journals::firstOrCreate(['name' => 'Operations Diverses']);
     }
}
