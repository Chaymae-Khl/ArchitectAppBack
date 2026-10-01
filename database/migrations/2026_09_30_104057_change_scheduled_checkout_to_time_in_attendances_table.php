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
        Schema::table('attendances', function (Blueprint $table) {
             $table->time('scheduled_checkout')
                ->nullable()
                ->change();
             $table->time('late_hours')->default(0);
             $table->time('extra_hours')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dateTime('scheduled_checkout')
                ->nullable()
                ->change();
        });
    }
};
