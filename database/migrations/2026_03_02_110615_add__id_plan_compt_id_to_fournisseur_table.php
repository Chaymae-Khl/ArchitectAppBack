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
        $table->foreignId('plan_comptable_id')->nullable()->constrained('plan_comptables')->onDelete('cascade');
            $table->string('ICE')->nullable();
            $table->string('IF')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('_fournisseur', function (Blueprint $table) {
            //
        });
    }
};
