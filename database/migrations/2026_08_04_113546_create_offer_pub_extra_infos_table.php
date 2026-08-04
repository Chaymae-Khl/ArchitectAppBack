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
        Schema::create('offer_pub_extra_infos', function (Blueprint $table) {
            $table->id();
            $table->string('Honoraires')->nullable();
            $table->decimal('Montant_Honoraire_HT', 15, 2)->nullable();
            $table->decimal('TVA_Honoraire', 15, 2)->nullable();
            $table->decimal('Montant_Honoraire_TTC', 15, 2)->nullable();
            $table->decimal('Montant_Adjudication_marche_TTC', 15, 2)->nullable();
            $table->decimal('montant_Honoraires_Apres_AdjudicationTTC', 15, 2)->nullable();
            $table->json('Travaux_DP')->nullable();
            $table->timestamps();
        });
         // Remove columns from offers table
        Schema::table('projects', function (Blueprint $table) {
                    $table->foreignId('offerPub_id')->nullable()->constrained('offer_publics')->onDelete('cascade');

             $table->foreignId('OfferPubExtraInfos_id')->nullable()->constrained('offer_pub_extra_infos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offer_pub_extra_infos');
    }
};
