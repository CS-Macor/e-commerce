<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relationship with categories table
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Product information
            $table->string('name', 150);
            $table->string('sku', 50)->unique();
            $table->text('description')->nullable();

            // Product image
            $table->string('image')->nullable();

            // Product price in USD
            $table->decimal('price_usd', 12, 2);

            // Inventory
            $table->unsignedInteger('stock_quantity')->default(0);

            // Product status
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
