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
        // Add columns to foncier_sections table
        Schema::table('foncier_sections', function (Blueprint $table) {
            $table->decimal('x')->nullable();       // X
            $table->decimal('y')->nullable();       // Y
            $table->decimal('distance', 20, 2)->nullable();
            $table->decimal('surface', 20, 2)->nullable(); // Surface
        });

        // Remove columns from offers table
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn(['x', 'y', 'distance', 'surface']);
        });

          Schema::table('offices', function (Blueprint $table) {
           $table->decimal('x')->nullable(); 
            $table->decimal('y')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add columns back to offers table (reverse)
        Schema::table('offers', function (Blueprint $table) {
            $table->decimal('x')->nullable();
            $table->decimal('y')->nullable();
            $table->decimal('distance', 20, 2)->nullable();
            $table->decimal('surface', 20, 2)->nullable();
        });

        // Remove columns from foncier_sections table (reverse)
        Schema::table('foncier_sections', function (Blueprint $table) {
            $table->dropColumn(['x', 'y', 'distance', 'surface']);
        });
    }
};
