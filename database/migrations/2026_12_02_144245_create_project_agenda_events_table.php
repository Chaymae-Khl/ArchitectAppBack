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
        Schema::create('project_agenda_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')
            ->constrained('projects')
            ->cascadeOnDelete();

        $table->string('title');
        $table->text('description')->nullable();

        $table->date('event_date');
        $table->time('start_time');
        $table->time('end_time')->nullable();

        $table->timestamps();

        $table->index(['project_id', 'event_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_agenda_events');
    }
};
