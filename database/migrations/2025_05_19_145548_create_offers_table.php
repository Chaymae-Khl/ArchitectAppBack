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
            $table->string('prestation_type');
            $table->string('statut_juridique'); // Changed to string
            $table->string('maitre_ouvrage'); // Changed to string
            $table->string('denomination')->nullable();
            $table->string('nom')->nullable();
            $table->string('prenom')->nullable();
            $table->string('cin')->nullable();
            $table->string('tel');
            $table->string('addresse');
            $table->string('email')->nullable();
            $table->string('rc')->nullable();
            $table->string('ice')->nullable();
            $table->string('statut_fancier');
            $table->string('g_numero')->nullable();
            $table->string('ni_numero')->nullable();
            $table->string('num_cahier')->nullable();
            $table->string('num_journal')->nullable();
            $table->string('indice')->nullable();
            $table->string('region');
            $table->string('perfecture_province');
            $table->string('commune');
            $table->string('adresse');
            $table->decimal('x', 10, 6);
            $table->decimal('y', 10, 6);
            $table->decimal('distance', 10, 2);
            $table->decimal('surface', 10, 2);
            $table->string('project_title_prov');
            $table->decimal('surface_prov', 10, 2);
            $table->decimal('estimation_prov', 10, 2);
            $table->decimal('honoraires_surface', 10, 2);
            $table->decimal('taux_honoraires', 5, 2);
            $table->string('base_calcule');
            $table->integer('delai_devis');
            $table->integer('delai_prestation');
            $table->string('filename');
            $table->string('filepath');
            $table->decimal('totale_devis', 10, 2)->nullable();
            $table->timestamps();
        });
         Schema::create('offer_designations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offer_id');
            $table->string('label');
            $table->decimal('taux', 5, 2);
            $table->decimal('cout', 10, 2);
            $table->timestamps();
            
            $table->foreign('offer_id')->references('id')->on('offers')->onDelete('cascade');
        });
        Schema::create('offer_phase_suivis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offer_id');
            $table->string('label');
            $table->integer('sortie');
            $table->decimal('cout', 10, 2);
            $table->decimal('total', 10, 2);
            $table->timestamps();
            
            $table->foreign('offer_id')->references('id')->on('offers')->onDelete('cascade');
        });
        
        Schema::create('offer_divers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offer_id');
            $table->string('label');
            $table->decimal('value', 10, 2);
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
        Schema::dropIfExists('offers');
    }
};
