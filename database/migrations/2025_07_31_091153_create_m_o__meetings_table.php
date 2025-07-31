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
        Schema::create('m_o__meetings', function (Blueprint $table) {
            $table->id();
           $table->foreignId('project_phase_etude_id')->constrained('projectphase_etudes')->onDelete('cascade')->nullable();
            $table->date('Date_Reunion')->nullable();
            $table->string('Lieu_Reunion')->nullable();
            $table->string('Doc')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_o__meetings');
    }
};
