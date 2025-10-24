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
        Schema::create('timing_chantiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chantier_id')->constrained()->onDelete('cascade')->nullable();
            $table->date('DateOuverture')->nullable();
            $table->date('DateFinTravaux')->nullable();
            $table->date('dateClotureProjet')->nullable();
            $table->boolean('IsProjectClotured')->nullable();

            $table->date('Date_Recuperation_provisoire')->nullable();
            $table->string('PV_provisoire')->nullable();
            $table->date('Date_Recuperation_definitive')->nullable();
            $table->string('PV_definitive')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timing_chantiers');
    }
};
