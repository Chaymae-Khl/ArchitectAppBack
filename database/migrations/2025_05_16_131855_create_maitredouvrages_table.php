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
        Schema::create('maitredouvrages', function (Blueprint $table) {
            $table->id();
            $table->string('MaitreOuvrageName'); // example field
            $table->foreignId('statutjuridique_id')->constrained('statut_juris')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maitredouvrages');
    }
};
