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
        Schema::create('_catego__projet', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('prestation_id'); // Foreign key to prestation
            $table->string('Catego_title')->nullable(); // Name of the project category
            $table->timestamps();
             $table->foreign('prestation_id')
          ->references('id')
          ->on('prestations')
          ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_catego__projet');
    }
};
