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
        Schema::create('prestation_speciales', function (Blueprint $table) {
            $table->id();
             $table->foreignId('MO_id')->nullable()->constrained('maitre_ouvrage_sections')->onDelete('cascade');
            $table->string('Adresse_Intervention')->nullable();  
            $table->string('Nature_Intervention')->nullable();  
            $table->string('Decriptive')->nullable();  
            $table->string('FileAttachement')->nullable();  
            $table->string('PaymentMethod')->nullable();  
            $table->string('Montant_Prestation')->nullable();  //this total is for the choice fofait and also for the total of the prestation details
            $table->date('Date_Debut_Intervention')->nullable();
            $table->date('Date_Fin_Intervention')->nullable();
            $table->json('Prestation_Detaille_list')->nullable(); 
            $table->string('Prestaion_Speciale_PDF')->nullable();  

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestation_speciales');
    }
};
