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
        Schema::create('serial_numbers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->onDelete('cascade');
            $table->foreignId('sale_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('restrict');
            $table->string('serial_number')->unique();
            $table->text('warranty_details')->nullable();
            $table->date('warranty_expiry')->nullable();
            $table->enum('status', ['active', 'expired', 'void'])->default('active');
            $table->timestamps();
            
            $table->index(['serial_number']);
            $table->index(['product_id', 'status']);
            $table->index(['warranty_expiry', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serial_numbers');
    }
};
