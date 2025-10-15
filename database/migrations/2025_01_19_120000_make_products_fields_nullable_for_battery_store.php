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
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku')->nullable()->change();
            $table->string('unit')->nullable()->change();
            $table->decimal('wholesale_price', 10, 2)->nullable()->change();
            $table->foreignId('category_id')->nullable()->change();
            // Note: selling_price was already renamed to suggested_price in a previous migration
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku')->nullable(false)->change();
            $table->string('unit')->nullable(false)->change();
            $table->decimal('wholesale_price', 10, 2)->nullable(false)->change();
            $table->foreignId('category_id')->nullable(false)->change();
            // Note: selling_price was already renamed to suggested_price in a previous migration
        });
    }
};
