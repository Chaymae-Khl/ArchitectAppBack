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
        Schema::create('sous__articles', function (Blueprint $table) {
            $table->id();
             $table->string('SousArticleTitle');
            $table->text('SousArticleDescription')->nullable();
             $table->foreignId('article_id')->nullable()->constrained('articles')->onDelete('cascade');;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sous__articles');
    }
};
