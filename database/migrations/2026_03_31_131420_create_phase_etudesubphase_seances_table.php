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
        Schema::create('phase_etudesubphase_seances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subphaseid')->nullable()->constrained('projectphase_etude_subphases')->onDelete('cascade');
            $table->string('objet')->nullable();
            $table->string('duree')->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->json('agents')->nullable();
            $table->json('documents')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phase_etudesubphase_seances');
    }
};
