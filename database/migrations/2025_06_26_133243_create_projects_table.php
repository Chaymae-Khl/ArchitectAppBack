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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('offer_id')->constrained()->onDelete('cascade');
            $table->decimal('surface_batie', 20, 3)->nullable(); 
            $table->decimal('surface_plancher', 20, 3)->nullable();
            $table->decimal('estimation_Project', 20, 3)->nullable();
            $table->decimal('cos')->nullable();
            $table->decimal('cus')->nullable(); 
            $table->json('coordinates'); // stores x, y pairs like [{"x": 1, "y": 2}, {"x": 3, "y": 4}]
             $table->string('agent_Resp')->nullable();
             $table->string('agentBatiment')->nullable();
             $table->string('agentChentiers')->nullable();
             $table->string('delai_estimatif_projet')->nullable();
             $table->string('delai_phase_etude')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
