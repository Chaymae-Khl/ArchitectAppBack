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
            $table->foreignId('Offer_id')->constrained()->onDelete('cascade');
            $table->string('type_facture'); // 'Facture de project', 'Facture generale'
            $table->decimal('montant_ht', 15, 2);
            $table->decimal('taux_tva', 5, 2);
            $table->decimal('montant_tva', 15, 2);
            $table->decimal('montant_ttc', 15, 2);
            $table->decimal('reste_a_facturer', 15, 2);
            $table->date('date_facturation');
            $table->string('statut')->default('En cours');  
            $table->json('phases_selectionnees'); // Store selected phases as JSON
            $table->text('chemin_pdf')->nullable();
            //its for Appliying the RAS,RTVA 
            $table->string('StatusArchitecte')->nullable();  
          
             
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
