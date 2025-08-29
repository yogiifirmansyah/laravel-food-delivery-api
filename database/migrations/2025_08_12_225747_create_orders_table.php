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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers', 'id')->onDelete('cascade');
            $table->string('order_number', 20)->unique();
            $table->enum('status', ['pending', 'preparing', 'on_delivery', 'delivered', 'cancelled'])->default('pending');
            $table->decimal('subtotal', 8, 2);
            $table->decimal('delivery_fee', 5, 2)->default(0.00);
            $table->decimal('tax_amount', 6, 2)->default(0.00);
            $table->decimal('total_amount', 8, 2);
            $table->text('delivery_address');
            $table->string('delivery_city', 50);
            $table->string('delivery_postal_code', 10);
            $table->text('special_instructions')->nullable();
            $table->timestamp('estimated_delivery_time')->nullable();
            $table->timestamp('actual_delivery_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
