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
        Schema::table('offer_publics', function (Blueprint $table) {
           
        $table->string('Num_appel_offre')->nullable();
        $table->string('Objet_appel_offre')->nullable();
        $table->date('Date_lancement')->nullable();
        $table->date('Date_ouverture_plis')->nullable();
        $table->string('Docs_appel_offre_zip')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offer_publics', function (Blueprint $table) {
            //
        });
    }
};
