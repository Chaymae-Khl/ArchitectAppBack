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
        Schema::create('_fournisseur', function (Blueprint $table) {
            $table->id();
            $table->string('Nomcomplet')->nullable();
            $table->string('Adresse')->nullable();
            $table->string('Email')->nullable();
            $table->string('Tel')->nullable();
            $table->string('Num_Enrgist_TVA')->nullable();
            $table->string('Infos_Supp')->nullable();
            $table->foreignId('type_fournisseur_id')->nullable()->constrained('type_fournisseurs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_fournisseur');
    }
};
