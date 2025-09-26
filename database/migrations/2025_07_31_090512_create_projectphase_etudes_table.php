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
        Schema::create('projectphase_etudes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade')->nullable();
            $table->string('Agent_Projet')->nullable();
            $table->string('Dessin_Tech')->nullable();
            $table->string('Agent_Verification')->nullable();
            $table->date('Date_Debut_phase')->nullable();
            $table->date('Date_Fin_phase')->nullable();
            $table->json('Agents_externes')->nullable();
            $table->string('Montant_Marche')->nullable();
            $table->string('Numero_Marche')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projectphase_etudes');
    }
};
