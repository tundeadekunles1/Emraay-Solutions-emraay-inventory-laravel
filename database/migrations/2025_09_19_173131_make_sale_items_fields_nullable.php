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
        Schema::table('sale_items', function (Blueprint $table) {
            // Make these fields nullable to fix POS system compatibility
            $table->string('product_name')->nullable()->change();
            $table->string('product_sku')->nullable()->change();
            $table->decimal('subtotal', 10, 2)->nullable()->change();
            $table->decimal('total_amount', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            // Revert back to non-nullable (only if you want to rollback)
            $table->string('product_name')->nullable(false)->change();
            $table->string('product_sku')->nullable(false)->change();
            $table->decimal('subtotal', 10, 2)->nullable(false)->change();
            $table->decimal('total_amount', 10, 2)->nullable(false)->change();
        });
    }
};