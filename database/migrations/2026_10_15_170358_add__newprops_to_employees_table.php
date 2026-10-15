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
        Schema::table('employees', function (Blueprint $table) {
            $table->string('Document_CV')->nullable();    
            $table->text('formation')->nullable();    
            $table->text('experience')->nullable();    
            $table->text('competence')->nullable();    
            $table->string('Num_police')->nullable();    
            $table->date('dateDebut')->nullable();
            $table->date('dateFin')->nullable();
            $table->string('Assurance_Doc')->nullable();    
 

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->drop('Document_CV')->nullable();    
            $table->drop('formation')->nullable();    
            $table->drop('experience')->nullable();    
            $table->drop('competence')->nullable();    
            $table->drop('Num_police')->nullable();    
            $table->drop('dateDebut')->nullable();
            $table->drop('dateFin')->nullable();
            $table->drop('Assurance_Doc')->nullable();   
        });
    }
};
