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
                $table->dropForeign(['masseSalarialeId']);
                $table->dropColumn('masseSalarialeId');
                $table->foreignId('masseSalarialeId')->nullable()->constrained('masse_salariales')->onDelete('cascade');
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
