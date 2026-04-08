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
        Schema::create('ir_salaires', function (Blueprint $table) {
            $table->id();
            $table->string('Tranche_Revenu_mensuel_Net')->nullable();
            $table->decimal('debut_tranche' )->nullable();
            $table->decimal('fin_tranche' )->nullable();
            $table->decimal('Taux', 5, 2)->nullable();
            $table->decimal('Somme_deduire', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ir_salaires');
    }
};
