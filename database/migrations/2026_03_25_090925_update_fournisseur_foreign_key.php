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
         Schema::table('_fournisseur', function (Blueprint $table) {
        // Drop existing foreign key
        $table->dropForeign(['plan_comptable_id']);

        // Recreate it with nullOnDelete
        $table->foreign('plan_comptable_id')
              ->references('id')
              ->on('plan_comptables')
              ->nullOnDelete();
    });  Schema::table('maitre_ouvrage_sections', function (Blueprint $table) {
        // Drop existing foreign key
        $table->dropForeign(['plan_comptable_id']);

        // Recreate it with nullOnDelete
        $table->foreign('plan_comptable_id')
              ->references('id')
              ->on('plan_comptables')
              ->nullOnDelete();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('_fournisseur', function (Blueprint $table) {
        $table->dropForeign(['plan_comptable_id']);

        $table->foreign('plan_comptable_id')
              ->references('id')
              ->on('plan_comptables')
              ->cascadeOnDelete();
    });   Schema::table('maitre_ouvrage_sections', function (Blueprint $table) {
        $table->dropForeign(['plan_comptable_id']);

        $table->foreign('plan_comptable_id')
              ->references('id')
              ->on('plan_comptables')
              ->cascadeOnDelete();
    });
    }
};
