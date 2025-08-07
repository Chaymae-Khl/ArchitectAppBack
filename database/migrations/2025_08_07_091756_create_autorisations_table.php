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
        Schema::create('autorisations', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('project_id')->constrained()->onDelete('cascade')->nullable();
            $table->date('Date_Depot_Autorisation')->nullable();
            $table->date('Date_Avis_Favorable')->nullable();
            $table->date('Date_Recuperation_Autorisation')->nullable();
            $table->string('Num_Autorisation')->nullable();
            $table->string('Doc_Autorisation')->nullable();
            $table->string('Doc_ODP')->nullable();
            $table->json('Docs_Depose')->nullable();
            $table->json('Docs_supplementaire')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autorisations');
    }
};
