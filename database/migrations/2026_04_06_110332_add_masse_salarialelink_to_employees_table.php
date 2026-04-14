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

        // 1. Drop FK safely (only if exists in DB)
        try {
            $table->dropForeign(['masseSalarialeId']);
        } catch (\Exception $e) {}

        // 2. Modify column instead of dropping it
        $table->unsignedBigInteger('masseSalarialeId')->nullable()->change();

        // 3. Re-add FK correctly
        $table->foreign('masseSalarialeId')
              ->references('id')
              ->on('masse_salariales')
              ->onDelete('cascade');

        $table->string('RIB')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            //
        });
    }
};
