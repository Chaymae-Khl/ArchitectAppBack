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
        Schema::create('note_honoraires__public__project', function (Blueprint $table) {
            $table->id();
             $table->uuid('uuid')->unique();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();
    $table->unsignedInteger('numero_note');

    // Base de calcul
    $table->enum('base_calcul', ['estimation', 'adjudication']);
    $table->decimal('montant_base_ht', 15, 2)->default(0);   // estimation OR adjudication
    $table->decimal('taux_honoraire', 8, 2)->default(0);
    $table->decimal('montant_honoraire_base_ht', 15, 2)->default(0);
    $table->decimal('tva_base', 5, 2)->default(20);
    $table->decimal('montant_honoraire_base_ttc', 15, 2)->default(0);

    // RAS
    $table->boolean('appliquer_ras_ir')->default(false);
    $table->boolean('appliquer_ras_tva')->default(false);
    $table->decimal('taux_ir', 5, 2)->nullable();
    $table->decimal('taux_tva', 5, 2)->default(20);
    $table->decimal('taux_ras_tva', 5, 2)->nullable();

    // JSON blocks
    $table->json('decomptes_provisoires')->nullable();
    $table->json('tableau_honoraires')->nullable();

    // Résultats de la note
    $table->decimal('total_honoraires_ht', 15, 2)->default(0);
    $table->decimal('montant_ir', 15, 2)->default(0);
    $table->decimal('honoraires_apres_ir', 15, 2)->default(0);
    $table->decimal('montant_tva', 15, 2)->default(0);
    $table->decimal('montant_ras_tva', 15, 2)->default(0);
    $table->decimal('tva_nette_a_percevoir', 15, 2)->default(0);
    $table->decimal('deja_percu_ht', 15, 2)->default(0);
    $table->decimal('a_percevoir_ht', 15, 2)->default(0);
    $table->decimal('total_ttc', 15, 2)->default(0);

    $table->timestamps();
    $table->unique(['project_id', 'numero_note']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('note_honoraires__public__project');
    }
};
