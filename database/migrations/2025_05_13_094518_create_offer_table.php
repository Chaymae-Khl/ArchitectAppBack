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
            $table->string('CIN')->nullable();
            $table->string('Tel');
            $table->string('Addresse');
            $table->string('Email')->nullable();
             // P.M.D.provee
            $table->string('RC')->nullable();
            $table->string('ICE')->nullable();

            //Foncier details
            $table->string('StatutFancier');
            $table->string('G_Numero')->nullable(); //for the statust Immatricule and Requisition
            $table->string('NI_Numero')->nullable();//for the status Non immatricule
            $table->string('Num_cahier')->nullable();
            $table->string('Num_Journal')->nullable();
            $table->string('Indice')->nullable();
            $table->string('Region');
            $table->string('Perfecture_Province');
            $table->string('Commune');
            $table->string('Adresse');
            $table->decimal('X', 15, 2);
            $table->decimal('Y', 15, 2);
            $table->decimal('Surface');
            //Project details
            $table->string('Project_Title_prov');
            $table->decimal('surface_prov', 15, 2);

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
