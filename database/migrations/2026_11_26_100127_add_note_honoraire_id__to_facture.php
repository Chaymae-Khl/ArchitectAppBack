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
        Schema::table('factures', function (Blueprint $table) {
             $table->foreignId('note_honoraire_id')
                ->nullable()
                ->after('OfferPublic_id')
                ->unique()                         // one invoice per note
                ->constrained('note_honoraires__public__project')
                ->restrictOnDelete();              // an invoiced note cannot be deleted
        });
    }

    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->dropConstrainedForeignId('note_honoraire_id');
        });
    }
};
