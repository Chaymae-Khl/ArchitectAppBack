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
        Schema::table('offices', function (Blueprint $table) {
            $table->dropColumn('ras_PersoPhysiq');
            $table->dropColumn('Rtva_PersoPhysiq')->nullable();
            $table->dropColumn('ras_PersoMorale')->nullable();
            $table->dropColumn('Rtva_PersoMorale')->nullable();
            $table->string('StatutJuridq')->nullable();
            $table->string('RasTva')->nullable();
            $table->string('RasIr')->nullable();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offices', function (Blueprint $table) {
            //
        });
    }
};
