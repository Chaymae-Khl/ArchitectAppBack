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
        Schema::create('prime_salaires', function (Blueprint $table) {
            $table->id();
            $table->string('Type_prime');
            $table->string('Nature');
            $table->string('Formule_calcul');
            $table->string('quand');
            $table->string('obligation');
            $table->timestamps();
        });
      
         Schema::table('salarie_paies', function (Blueprint $table) {
                 $table->decimal('AMO', 10, 2)->default(0);
            $table->decimal('CNSS', 10, 2)->default(0);    
         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prime_salaires');
    }
};
