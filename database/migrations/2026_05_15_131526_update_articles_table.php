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
       Schema::table('articles', function (Blueprint $table) {

if (Schema::hasColumn('articles', 'articleCahierCharge_id')) {

    try {

        $table->dropForeign(['articleCahierCharge_id']);

    } catch (\Exception $e) {

        // ignore if foreign key doesn't exist
    }

}
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
