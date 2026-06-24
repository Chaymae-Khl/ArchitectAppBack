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
       Schema::create('public_offer_maitre_ouvrage_section', function (Blueprint $table) {
    $table->id();

    $table->unsignedBigInteger('offer_public_id');
    $table->unsignedBigInteger('maitre_ouvrage_section_id');

    $table->foreign('offer_public_id', 'offer_public_fk')
          ->references('id')
          ->on('offer_publics')
          ->onDelete('cascade');

    $table->foreign('maitre_ouvrage_section_id', 'mos_fk')
          ->references('id')
          ->on('maitre_ouvrage_sections')
          ->onDelete('cascade');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('public_offer_maitre_ouvrage_section');
    }
};
