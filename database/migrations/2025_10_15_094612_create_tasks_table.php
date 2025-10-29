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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('Task')->nullable();
            $table->text('Description')->nullable();
            $table->string('Doc_Attache')->nullable();
            $table->string('Audio_Attache')->nullable();
            $table->string('status')->nullable();
            $table->string('priorite')->nullable();
            $table->foreignId('userTask')->constrained('users')->onDelete('cascade');
            $table->foreignId('Created_by_user')->constrained('users')->onDelete('cascade');
            $table->foreignId('project_id')->nullable()->constrained('projects')->onDelete('cascade');
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
