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
        Schema::create('intervenant_project', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intervenant_id')->constrained('_intervenants')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
             $table->string('TypePersone')->nullable(); //Personne physique , Personne morale
          $table->string('Denomination')->nullable();
          $table->string('RC')->nullable();
          $table->string('CIN')->nullable();
          $table->string('Contact')->nullable();
          $table->string('LettreAffectation')->nullable();
          $table->string('Agrement')->nullable();
          $table->string('Convention_Mo')->nullable();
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
        Schema::dropIfExists('intervenant_project');
    }
};
