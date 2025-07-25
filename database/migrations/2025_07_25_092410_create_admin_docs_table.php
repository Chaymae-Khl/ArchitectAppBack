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
        Schema::create('admin_docs', function (Blueprint $table) {
            $table->id();
    $table->foreignId('project_id')->nullable()->constrained('projects');
    $table->foreignId('doc_type_id')->nullable()->constrained('doc_types');
    $table->string('doc')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_docs');
    }
};
