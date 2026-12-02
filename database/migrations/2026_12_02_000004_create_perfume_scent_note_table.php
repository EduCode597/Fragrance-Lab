<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfume_scent_note', function (Blueprint $table) {
            $table->foreignId('perfume_id')->constrained('perfumes')->cascadeOnDelete();
            $table->foreignId('scent_note_id')->constrained('scent_notes')->cascadeOnDelete();
            $table->primary(['perfume_id', 'scent_note_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfume_scent_note');
    }
};
