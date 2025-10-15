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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->default('Nigeria');
            $table->string('customer_type')->default('retail'); // retail, wholesale, corporate
            $table->decimal('credit_limit', 10, 2)->default(0.00);
            $table->decimal('balance', 10, 2)->default(0.00); // Outstanding balance
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable(); // Internal notes
            $table->timestamps();
            
            $table->index(['customer_type', 'is_active']);
            $table->index(['email', 'is_active']);
            $table->index(['phone', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
