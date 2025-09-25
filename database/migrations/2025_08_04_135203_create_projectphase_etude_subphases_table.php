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
        Schema::create('projectphase_etude_subphases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projectphase_etude_id')->constrained()->onDelete('cascade');
           // Enum to restrict to predefined names
            $table->enum('name', ['APS', 'APD', 'DCE', 'PE']);
            $table->date('date_debut')->nullable();
            $table->string('Montant_Marche');
            $table->string('Numero_Marche');
             $table->date('date_fin')->nullable();
             $table->json('agents')->nullable();
             $table->json('documents')->nullable();
             $table->timestamps();
             $table->unique(['projectphase_etude_id', 'name']); // prevent duplicate subphases

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projectphase_etude_subphases');
    }
};
