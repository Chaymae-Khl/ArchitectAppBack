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
        Schema::create('arret_chantiers', function (Blueprint $table) {
            $table->id();
             $table->foreignId('timing_chantier_id')->constrained()->onDelete('cascade')->nullable();
            $table->date('DateArret')->nullable();
            $table->date('DateReprise')->nullable();
            $table->string('Motif')->nullable();
            $table->integer('Nbr_jours_arret')->nullable();
            $table->string('PV')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arret_chantiers');
    }
};
