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
        Schema::table('factures', function (Blueprint $table) {
            $table->string('RecuRas')->nullable();  
            $table->string('RecuRTva')->nullable();  
            $table->string('FactureFile')->nullable(); 
            $table->boolean('ExonorationTVA')->nullable();
            $table->string('NumeroExonoration')->nullable();
            $table->string('ModalitePaiement')->nullable();
            $table->integer('nmbr_jours')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            //
        });
    }
};
