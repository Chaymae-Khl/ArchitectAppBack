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
        $table->timestamp('scheduled_checkout')->nullable();
        $table->timestamp('check_out_at')->nullable();
        $table->integer('extra_minutes')->nullable();
        $table->string('status_checkout')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('scheduled_checkout');
            $table->dropColumn('check_out_at');
            $table->dropColumn('extra_minutes');
            $table->dropColumn('status_checkout');
        });
    }
};
