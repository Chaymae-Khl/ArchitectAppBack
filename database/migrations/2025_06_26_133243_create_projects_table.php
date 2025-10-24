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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('offer_id')->constrained()->onDelete('cascade');
            $table->decimal('surface_batie', 20, 3)->nullable(); 
            $table->decimal('surface_plancher', 20, 3)->nullable();
            $table->decimal('estimation_Project', 20, 3)->nullable();
            $table->decimal('cos')->nullable();
            $table->decimal('cus')->nullable(); 
            $table->json('coordinates'); // stores x, y pairs like [{"x": 1, "y": 2}, {"x": 3, "y": 4}]
             $table->string('delai_estimatif_projet')->nullable();
             $table->string('delai_phase_etude')->nullable();
            $table->string('Hauteur_Constru', 20, 3)->nullable();
            $table->decimal('surface_Utile', 20, 3)->nullable();
            $table->decimal('prix_Surface_Utile', 20, 3)->nullable();
            $table->decimal('Totale_Prix_Utile', 20, 3)->nullable();
            $table->decimal('Taux_Intere_moratoire', 5, 2)->nullable();
            $table->decimal('Taux_Indemnite', 5, 2)->nullable();
            $table->decimal('Taux_Indemnite_Resiliation', 5, 2)->nullable();
            $table->string('Architectcontractfilepath')->nullable();
            $table->string('contratSigne')->nullable();
            $table->date('dateSignatureContrat')->nullable();
            $table->boolean('IsContractSigned')->nullable();

            $table->foreignId('agent_Resp')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('agentBatiment')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('agentChentiers')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
