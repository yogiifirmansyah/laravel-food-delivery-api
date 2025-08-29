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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders', 'id')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('menu_items', 'id')->onDelete('restrict');
            $table->string('item_name', 100)->comment('Snapshot of item name at time of order');
            $table->decimal('item_price', 8, 2)->comment('Snapshot of item price at time of order');
            $table->integer('quantity')->default(1);
            $table->decimal('line_total', 8, 2);
            $table->text('special_instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
