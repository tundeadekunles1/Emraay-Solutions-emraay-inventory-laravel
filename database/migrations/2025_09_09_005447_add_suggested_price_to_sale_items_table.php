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
            $table->decimal('suggested_price', 10, 2)->nullable()->after('unit_price');
            $table->decimal('cost_price', 10, 2)->nullable()->after('suggested_price');
            $table->decimal('profit_amount', 10, 2)->nullable()->after('cost_price');
            $table->decimal('profit_margin', 5, 2)->nullable()->after('profit_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropColumn(['suggested_price', 'cost_price', 'profit_amount', 'profit_margin']);
        });
    }
};
