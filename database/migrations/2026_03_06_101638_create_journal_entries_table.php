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
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->string('jour')->nullable();
            $table->date('date')->nullable();
            $table->string('num_facture')->nullable();
            $table->foreignId('Account_Num')->nullable()->constrained('plan_comptables')->onDelete('cascade');

            $table->foreignId('tier_id')->nullable()->constrained('tiers')->onDelete('cascade');
            $table->foreignId('journal_id')->nullable()->constrained('journals')->onDelete('cascade');
            $table->string('libelle')->nullable();
            $table->date('date_echeance')->nullable();
            $table->string('debit')->nullable();
            $table->string('credit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};
