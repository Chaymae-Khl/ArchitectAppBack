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
         
        Schema::table('collaborations', function (Blueprint $table) {
            $table->text('access_code')->nullable()->after('Collaboration_Docs');
            $table->timestamp('access_code_expires_at')->nullable()->after('access_code');
            $table->unsignedInteger('access_code_version')->default(0)->after('access_code_expires_at');
        });

        Schema::table('collaboration_comments', function (Blueprint $table) {
            $table->string('author_name', 100)->nullable()->after('user_id');
        });
         
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('collaborations', function (Blueprint $table) {
            $table->dropColumn(['access_code', 'access_code_expires_at', 'access_code_version']);
        });

        Schema::table('collaboration_comments', function (Blueprint $table) {
            $table->dropColumn('author_name');
        });
    }

};
