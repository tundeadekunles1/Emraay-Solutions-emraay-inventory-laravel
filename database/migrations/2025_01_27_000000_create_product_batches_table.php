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
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('batch_number')->nullable(); // Optional batch number
            $table->decimal('cost_price', 10, 2); // Cost price for this batch
            $table->integer('quantity_received'); // Quantity received in this batch
            $table->integer('quantity_remaining')->default(0); // Quantity remaining from this batch
            $table->date('received_date'); // When this batch was received
            $table->date('expiry_date')->nullable(); // Optional expiry date
            $table->string('supplier')->nullable(); // Supplier information
            $table->string('invoice_number')->nullable(); // Supplier invoice number
            $table->text('notes')->nullable(); // Additional notes
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['product_id', 'is_active']);
            $table->index(['received_date']);
            $table->index(['batch_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};

