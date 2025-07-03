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
            $table->bigInteger('surface_batie')->nullable(); 
            $table->bigInteger('surface_plancher')->nullable();
            $table->bigInteger('estimation_Project')->nullable();
            $table->decimal('cos')->nullable();
            $table->decimal('cus')->nullable(); 
            $table->json('coordinates'); // stores x, y pairs like [{"x": 1, "y": 2}, {"x": 3, "y": 4}]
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
