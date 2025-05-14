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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('PrestationType');
            $table->string('StatutJuridique');
            $table->string('MaitreOuvrage');
            //maitre douvrage details
            $table->string('Nom');
            $table->string('Prenom');
            $table->string('CIN');
            $table->string('Tel');
            $table->string('Addresse');
            $table->string('Email');
             // P.M.D.provee
            $table->string('RC');
            $table->string('ICE');

            //Foncier details
            $table->string('StatutFancier');
            $table->string('G_Numero'); //for the statust Immatricule and Requisition
            $table->string('NI_Numero'); //for the status Non immatricule
            $table->string('Num_cahier');
            $table->string('Num_Journal');
            $table->string('Indice');
            $table->string('Region');
            $table->string('Perfecture_Province');
            $table->string('Commune');
            $table->string('Adresse');
            $table->string('X');
            $table->string('Y');
            $table->string('Surface');
            //Project details
            $table->string('Project_Title_prov');
            $table->string('surface_prov');

            $table->string('Delai_devis');
            $table->string('Delai_Prestation');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offer');
    }
};
