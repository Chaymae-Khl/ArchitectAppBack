<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('prestation_type')->nullable(); // PrestationType
            $table->string('ProjectCategory')->nullable(); // ProjectCategory
            $table->string('ProjectSubCategory')->nullable(); // ProjectSubCategory

            // $table->unsignedBigInteger('prestation_id')->nullable()->after('id');
            $table->bigInteger('x')->nullable();       // X
            $table->bigInteger('y')->nullable();       // Y
            $table->decimal('distance', 10, 2)->nullable();
            $table->bigInteger('surface')->nullable(); // Surface
            $table->string('project_title_prov')->nullable(); // Project_Title_prov
            $table->string('description_projet')->nullable();

            $table->decimal('surface_prov', 10, 2)->nullable();
            $table->bigInteger('construction_cost_per_m2')->nullable(); // new field
            $table->bigInteger('estimation_prov')->nullable(); // Estimation_PROV

            // Phase Étude
            $table->string('base_calcule_etude')->nullable(); // baseCalculeEtude
            $table->decimal('honoraires_etude', 10, 2)->nullable(); // Honoraires_etude
            $table->decimal('taux_honoraires_etude', 5, 2)->nullable(); // Taux_honoraires_etude
            $table->bigInteger('totale_prov_etude')->nullable(); // Totale_prov_etude
            $table->bigInteger('total_honoraire_etude')->nullable(); // Total_honoraire_etude

            // Phase Suivi
            $table->string('base_calcule_suivi')->nullable(); // baseCalculeSuivi
            $table->decimal('honoraires_suivis', 10, 2)->nullable(); // Honoraires_suivis
            $table->decimal('taux_honoraires_suivis', 5, 2)->nullable(); // Taux_honoraires_suivis
            $table->bigInteger('totale_prov_suivis')->nullable(); // Totale_prov_suivis
            $table->bigInteger('total_honoraire_suivis')->nullable(); // Total_honoraire_suivis

            // Frais divers
            $table->bigInteger('total_frais_divers')->nullable(); // Total_Frais_divers
            $table->boolean('rabais')->nullable(); // Rabais    
            $table->decimal('taux_rabais', 5, 2)->nullable(); // Taux_Rabais
            $table->bigInteger('total_rabais')->nullable(); // Taux_Rabais
           


            $table->integer('delai_devis')->nullable(); // Delai_devis
            $table->integer('delai_prestation')->nullable(); // Delai_Prestation
            $table->string('filename')->nullable();
            $table->string('filepath')->nullable();
            $table->string('offrelegalisee')->nullable();
            $table->bigInteger('totale_devis')->nullable();
            $table->bigInteger('TVA')->nullable();
            $table->bigInteger('totaleDevisTTC')->nullable();
            $table->boolean('FraisDiverDisplayInDevis')->nullable();

            $table->timestamps();
        //     $table->foreign('prestation_id')
        //   ->references('id')
        //   ->on('prestations')
        //   ->onDelete('set null');
        });
        Schema::create('offer_designations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offer_id')->nullable();
            $table->string('label')->nullable();
            $table->decimal('taux')->nullable();
            $table->decimal('cout')->nullable();
            $table->timestamps();

            $table->foreign('offer_id')->references('id')->on('offers')->onDelete('cascade');
        });
        Schema::create('offer_phase_suivis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offer_id')->nullable();
            $table->string('label')->nullable()->nullable();
            $table->integer('sortie')->nullable()->nullable();
            $table->decimal('taux')->nullable();
            $table->decimal('cout')->nullable();
            $table->decimal('total')->nullable();
            $table->timestamps();

            $table->foreign('offer_id')->references('id')->on('offers')->onDelete('cascade');
        });

        Schema::create('offer_divers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offer_id')->nullable();
            $table->string('label')->nullable();
            $table->decimal('valuediv')->nullable();
            $table->timestamps();

            $table->foreign('offer_id')->references('id')->on('offers')->onDelete('cascade');
        });
        Schema::create('offer_conditions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offer_id')->nullable();
            $table->string('label')->nullable();
            $table->string('Description')->nullable();
            $table->timestamps();

            $table->foreign('offer_id')->references('id')->on('offers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::dropIfExists('offer_divers');
        Schema::dropIfExists('offer_phase_suivis');
        Schema::dropIfExists('offer_designations');
        Schema::dropIfExists('offer_conditions');
        Schema::dropIfExists('offers');
    }
};
