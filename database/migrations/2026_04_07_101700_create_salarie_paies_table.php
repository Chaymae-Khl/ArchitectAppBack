<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salarie_paies', function (Blueprint $table) {
    $table->id();
    $table->foreignId('employe_id')->nullable()->constrained('employees')->onDelete('cascade');
    $table->integer('month');
    $table->integer('year');
    // Données de base
    $table->decimal('salaire_base', 10, 2);

    // Gains
    $table->decimal('avantages', 10, 2)->default(0);
    $table->decimal('primes', 10, 2)->default(0);
    $table->decimal('heures_sup', 10, 2)->default(0);
    $table->decimal('montant_heures_sup', 10, 2)->default(0);
    $table->decimal('total_montant_heures_sup', 10, 2)->default(0);

    // Retenues
    $table->decimal('absences', 10, 2)->default(0);
    $table->decimal('montant_par_absence', 10, 2)->default(0);
    $table->decimal('total_montant_absences', 10, 2)->default(0);

    // Calculs
    $table->decimal('salaire_brut', 10, 2);
    $table->decimal('charges_sociales', 10, 2);
    $table->decimal('taux_ir', 10, 2);

    $table->decimal('ir', 10, 2);

    $table->decimal('salaire_net', 10, 2);
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salarie_paies');
    }
};
