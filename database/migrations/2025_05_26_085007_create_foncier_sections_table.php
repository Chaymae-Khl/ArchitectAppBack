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
        Schema::create('foncier_sections', function (Blueprint $table) {
            $table->id();
    $table->foreignId('offer_id')->constrained()->onDelete('cascade');
    $table->string('statut_fancier')->nullable();
    $table->string('RegimeFancier')->nullable();
    $table->string('Num_ordre')->nullable();
    $table->string('g_numero')->nullable();
    $table->string('indice')->nullable();
    $table->string('num_cahier')->nullable();
    $table->string('num_journal')->nullable();
    $table->string('ni_numero')->nullable();
    $table->string('region')->nullable();
    $table->string('perfecture_province')->nullable();
    $table->string('commune')->nullable();
    $table->string('adresse')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foncier_sections');
    }
};
