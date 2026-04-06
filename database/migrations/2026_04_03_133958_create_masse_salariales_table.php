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
        Schema::create('masse_salariales', function (Blueprint $table) {
            $table->id();
            $table->string('Rubrique')->nullable();
            $table->string('Salaire')->nullable();   
            $table->string('Avantage')->nullable();
            $table->string('ChargeSociale')->nullable();
            $table->string('Total')->nullable();
            $table->integer('month')->nullable(); 
            $table->integer('year')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masse_salariales');
    }
};
