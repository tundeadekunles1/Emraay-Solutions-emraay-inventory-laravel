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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->string('name');
            $table->string('sku')->unique();
            $table->text('description')->nullable();
            $table->decimal('cost_price', 10, 2); // Purchase cost
            $table->decimal('selling_price', 10, 2); // Retail price
            $table->decimal('wholesale_price', 10, 2)->nullable(); // Bulk price
            $table->integer('stock_quantity')->default(0);
            $table->integer('min_stock_level')->default(5); // Low stock alert threshold
            $table->string('unit')->default('piece'); // piece, kg, liter, etc.
            $table->string('barcode')->nullable();
            $table->string('image')->nullable(); // Product image path
            $table->boolean('requires_serial')->default(false); // For batteries/warranty items
            $table->boolean('is_active')->default(true);
            $table->json('specifications')->nullable(); // Additional product details
            $table->timestamps();
            
            $table->index(['category_id', 'is_active']);
            $table->index(['sku', 'is_active']);
            $table->index(['stock_quantity', 'min_stock_level']); // For low stock alerts
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
