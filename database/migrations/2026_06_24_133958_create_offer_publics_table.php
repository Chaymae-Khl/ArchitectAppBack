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
        Schema::create('offer_publics', function (Blueprint $table) {
            $table->id();
             $table->string('mode_passation')->nullable();
            $table->string('prestation_type')->nullable();

            $table->string('ProjectCategory')->nullable();
            $table->string('ProjectSubCategory')->nullable();

            $table->decimal('x', 12, 8)->nullable();
            $table->decimal('y', 12, 8)->nullable();

            $table->decimal('distance', 10, 2)->nullable();
            $table->decimal('surface', 10, 2)->nullable();

            $table->string('project_title_prov')->nullable();
            $table->text('description_projet')->nullable();

            $table->decimal('surface_prov', 10, 2)->nullable();

            $table->decimal('budget', 15, 2)->nullable();
            $table->decimal('budget_TVA', 15, 2)->nullable();
            $table->decimal('budget_TTC', 15, 2)->nullable();

            // Prestation d'architecte
            $table->decimal('estimation_Architecte_HT', 15, 2)->nullable();
            $table->decimal('estimation_Architecte_TVA', 15, 2)->nullable();
            $table->decimal('estimation_Architecte_TTC', 15, 2)->nullable();

            // Concours
            $table->string('resultat_concours')->nullable();
            $table->integer('classement')->nullable();

            $table->decimal('montant_prime', 15, 2)->nullable();
            $table->decimal('honoraires_proposes', 15, 2)->nullable();

            $table->string('RIB')->nullable();

            $table->json('documents')->nullable();

            $table->string('statutOffer')->nullable();

            $table->timestamps();
        });
 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offer_publics');
    }
};
