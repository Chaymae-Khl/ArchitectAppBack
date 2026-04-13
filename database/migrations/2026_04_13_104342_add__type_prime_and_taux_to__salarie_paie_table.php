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
        Schema::table('salarie_paies', function (Blueprint $table) {
             $table->string('TypePrime')->nullable();
            $table->string('taux_prime')->nullable();
            $table->string('fiche_paie')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salarie_paies', function (Blueprint $table) {
            //
        });
    }
};
