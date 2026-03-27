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
        Schema::table('projectphase_etudes', function (Blueprint $table) {
          $table->decimal('evaluation', 4, 2)->nullable(); 
          $table->text('commentaire')->nullable();
        });
         Schema::table('projectphase_etude_subphases', function (Blueprint $table) {
           $table->json('checkList')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projectphase_etudes', function (Blueprint $table) {
            //
        });
    }
};
