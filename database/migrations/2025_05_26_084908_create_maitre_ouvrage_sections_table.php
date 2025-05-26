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
        Schema::create('maitre_ouvrage_sections', function (Blueprint $table) {
            $table->id();
    $table->foreignId('offer_id')->constrained()->onDelete('cascade');
    $table->string('statut_juridique');
    $table->string('maitre_ouvrage');
    $table->string('denomination')->nullable();
    $table->string('nom')->nullable();
    $table->string('prenom')->nullable();
    $table->string('cin')->nullable();
    $table->string('tel');
    $table->string('addresse');
    $table->string('email')->nullable();
    $table->string('rc')->nullable();
    $table->string('ice')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maitre_ouvrage_sections');
    }
};
