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
        Schema::create('demande_docs', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('autre_type')->nullable();
            $table->string('raison')->nullable();
            $table->string('status')->nullable();
            $table->string('Document')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_docs');
    }
};
