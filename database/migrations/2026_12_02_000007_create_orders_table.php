<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->string('status', 30)->default('pending')->index();
            $table->string('payment_method', 50)->index();
            $table->string('discount_code', 40)->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('shipping_fee', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->string('shipping_address', 255);
            $table->string('shipping_apt', 120)->nullable();
            $table->string('shipping_region', 120)->index();
            $table->string('shipping_city', 120);
            $table->string('shipping_postal_code', 20);
            $table->boolean('billing_same_as_shipping')->default(true);
            $table->string('billing_address', 255)->nullable();
            $table->string('billing_city', 120)->nullable();
            $table->string('billing_postal_code', 20)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('placed_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
