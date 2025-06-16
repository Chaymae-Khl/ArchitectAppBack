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
        Schema::create('_sous__catego__projet', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('catego_projet_id');
            $table->string('Sous_catego_title')->nullable();
            $table->string('Description')->nullable();
            $table->bigInteger('Cost_Sous_Catego')->nullable(); // Total_honoraire_suivis

            $table->timestamps();
            $table->foreign('catego_projet_id')
          ->references('id')
          ->on('_catego__projet')
          ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_sous__catego__projet');
    }
};
