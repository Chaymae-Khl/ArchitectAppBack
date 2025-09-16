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
        Schema::create('responsable_chantiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chantier_id')->constrained()->onDelete('cascade')->nullable();
            $table->string('TypePersone')->nullable(); //Personne physique , Personne morale
            $table->string('Denomination')->nullable();
            $table->string('Representant')->nullable();
            $table->string('RC')->nullable();
            $table->string('CIN')->nullable();
            $table->string('Contact')->nullable();
            $table->string('LettreAffectation')->nullable();
            $table->date('DebutAssurance')->nullable();
            $table->date('FinAssurance')->nullable();
            $table->string('NumPolice')->nullable();
            $table->string('Assurance')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responsable_chantiers');
    }
};
