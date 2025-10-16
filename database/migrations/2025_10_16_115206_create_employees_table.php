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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
    $table->foreignId('poste_id')->nullable()->constrained('postes')->onDelete('set null');
    $table->foreignId('manager_id')->nullable()->constrained('employees')->onDelete('set null');
    
    $table->string('CIN')->nullable();
    $table->date('Date_Naissance')->nullable();
    $table->string('Adresse')->nullable();
    $table->string('Telephone')->nullable();
    $table->string('Situation_Familiale')->nullable();
    $table->date('Date_Embauche')->nullable();
    $table->string('Fonction')->nullable();
    $table->string('N_cnss')->nullable();
    $table->string('Type_contract')->nullable();
    $table->decimal('Salaire', 10, 2)->nullable();
    $table->string('Photo')->nullable();
    $table->date('Date_Obtention')->nullable();
    $table->string('etablissement')->nullable();
    $table->string('ville')->nullable();
    $table->string('Document_Diplome')->nullable();
    $table->string('Document_CIN')->nullable();
    $table->string('Document_CNSS')->nullable();
    $table->string('Document_Contract')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
