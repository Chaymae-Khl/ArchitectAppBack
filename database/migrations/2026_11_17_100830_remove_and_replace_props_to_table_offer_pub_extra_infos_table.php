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
    Schema::table('offer_pub_extra_infos', function (Blueprint $table) {

        $columnsToDrop = [
            'Montant_Adjudication_marche_TTC',
            'montant_Honoraires_Apres_AdjudicationTTC',
            'Travaux_DP',
        ];

        foreach ($columnsToDrop as $column) {
            if (Schema::hasColumn('offer_pub_extra_infos', $column)) {
                $table->dropColumn($column);
            }
        }

        $table->decimal('Montant_Adjudication_marche_HT', 15, 2)->nullable();
        $table->decimal('TVA_Adjudication_marche', 15, 2)->nullable();
        $table->decimal('Montant_Honoraire_Adjudication_marche', 15, 2)->nullable();
        $table->decimal('Montant_Honoraire_Adjudication_marche_TTC', 15, 2)->nullable();

        $table->json('DecompteProvisoire')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offer_pub_extra_infos', function (Blueprint $table) {
            //
        });
    }
};
