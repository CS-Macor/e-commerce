<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Customer who placed the order
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Unique order reference
            $table->string('order_number', 30)->unique();

            // Order amounts
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total', 12, 2);

            // USD or KHR
            $table->char('currency', 3)->default('USD');

            // Exchange rate used when converting USD to KHR
            $table->decimal('exchange_rate', 12, 2)->nullable();

            // Order status
            $table->string('status', 30)->default('pending');

            // Payment status
            $table->string('payment_status', 30)->default('unpaid');

            // Customer contact and delivery information
            $table->string('customer_name', 150);
            $table->string('customer_email', 150)->nullable();
            $table->string('customer_phone', 30);
            $table->text('shipping_address')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
