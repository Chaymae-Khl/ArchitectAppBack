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
    $table->foreignId('offer_id')->nullable()->constrained()->onDelete('cascade');
    $table->string('statut_juridique')->nullable();
    $table->string('maitre_ouvrage')->nullable();
    $table->string('denomination')->nullable();
    $table->string('nom')->nullable();
    $table->string('prenom')->nullable();
    $table->string('cin')->nullable();
    $table->string('nationalite')->nullable();
    $table->string('tel')->nullable();
    $table->string('Watsp')->nullable();
    $table->string('addresse')->nullable();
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
