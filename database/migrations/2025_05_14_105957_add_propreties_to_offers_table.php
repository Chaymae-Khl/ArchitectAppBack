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
        Schema::table('offers', function (Blueprint $table) {
            $table->decimal('Estimation_PROV', 15, 2);
            $table->decimal('Honoraires_Surface', 15, 2)->nullable();
            $table->decimal('Taux_Honoraires', 15, 2)->nullable();
            $table->string('baseCalcule')->default(false);
            $table->decimal('totaleDevis', 15, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            //
        });
    }
};
