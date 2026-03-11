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
        Schema::table('facture_fournisseurs', function (Blueprint $table) {
                    $table->string('Mode_Paiement')->nullable();
                    $table->string('Montant_HT')->nullable();
                    $table->string('BanqueName')->nullable();
                    $table->string('CaisseAccount')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facture_fournisseurs', function (Blueprint $table) {
            //
        });
    }
};
