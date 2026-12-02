<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfume_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perfume_id')->constrained('perfumes')->cascadeOnDelete();
            $table->string('size_label', 20);
            $table->decimal('price', 10, 2);
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->unsignedInteger('stock_qty')->default(50);
            $table->string('sku', 60)->nullable()->unique();
            $table->timestamps();

            $table->unique(['perfume_id', 'size_label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfume_variants');
    }
};
