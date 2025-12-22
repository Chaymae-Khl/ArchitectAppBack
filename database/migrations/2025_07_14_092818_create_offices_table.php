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
        Schema::create('offices', function (Blueprint $table) {
            $table->id();
            $table->string('OfficeName')->nullable();
            $table->string('description')->nullable();
            $table->string('ArchitecteName')->nullable();
            $table->string('Adress')->nullable();
            $table->string('logo')->nullable();
            $table->string('ContractArchitecte')->nullable();
            $table->string('numAutorisation')->nullable();
            $table->date('DATEautorisation')->nullable();
            $table->string('Conseil_Regional')->nullable();
            $table->string('Patente_Num')->nullable();
            $table->string('TVA_Num')->nullable();
            $table->string('CnssNum')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('phone')->nullable();
            $table->json('BankAccounts')->nullable();

            $table->string('ras_PersoPhysiq')->nullable();
            $table->string('Rtva_PersoPhysiq')->nullable();
            $table->string('ras_PersoMorale')->nullable();
            $table->string('Rtva_PersoMorale')->nullable();
 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offices');
    }
};
