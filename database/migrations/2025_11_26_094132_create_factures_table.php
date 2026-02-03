<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('numero_facture')->unique();
            $table->foreignId('Offer_id')->nullable()->constrained('offers')->onDelete('cascade');
            $table->foreignId('MO_id')->nullable()->constrained('maitre_ouvrage_sections')->onDelete('cascade');
            $table->string('type_facture')->nullable(); // 'Facture de project', 'Facture generale'
            $table->decimal('montant_ht', 15, 2)->nullable();
            $table->decimal('taux_tva', 5, 2)->nullable();
            $table->decimal('montant_tva', 15, 2)->nullable();
            $table->decimal('montant_ttc', 15, 2)->nullable();
            $table->decimal('reste_a_facturer', 15, 2)->nullable();
            $table->date('date_facturation')->nullable();
            $table->string('statut')->default('En attente')->nullable();  
            $table->json('phases_selectionnees')->nullable(); // Store selected phases as JSON
            $table->json('articles_selectionnees')->nullable(); // Store selected phases as JSON
            $table->string('chemin_pdf')->nullable();
            //its for Appliying the RAS,RTVA 
            $table->string('StatusArchitecte')->nullable();  
            $table->string('Mode_Paiement')->nullable();  
           
            $table->string('UploadedFile')->nullable();  
            $table->string('Remarque')->nullable();  

             
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
