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
          Schema::create('project_agenda_event_presences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_event_id')
                ->constrained('project_agenda_events')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('user_name');          // snapshot of the name at confirmation time
            $table->string('status', 10);         // 'oui' | 'non'
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->unique(['agenda_event_id', 'user_id']); // one answer per user per event
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
               Schema::dropIfExists('project_agenda_event_presences');

    }
};
