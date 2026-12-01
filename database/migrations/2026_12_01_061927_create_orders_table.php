<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_address');
            $table->text('items_summary')->nullable();
            $table->integer('items_count')->default(1);
            $table->decimal('total', 10, 2)->default(0);
            $table->string('status')->default('Processing'); // Pending, Processing, Shipped, Delivered
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};