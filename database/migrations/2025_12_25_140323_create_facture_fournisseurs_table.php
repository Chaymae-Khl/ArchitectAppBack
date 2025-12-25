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
        Schema::create('facture_fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('Fournisseur_id')->nullable()->constrained('_fournisseur')->onDelete('cascade');
            $table->string('Ref_Facture')->nullable();
            $table->string('Date_Facturation')->nullable();
            $table->string('Montants')->nullable();
            $table->string('Status_paiement')->nullable();
            $table->date('Date_paiement')->nullable();
            $table->string('AttachementFacture')->nullable();
            $table->string('Justif_paiement')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facture_fournisseurs');
    }
};
