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
        Schema::create('goodsInOrder', function (Blueprint $table) {
            $table->foreignId('orderID')->constrained('orders', 'orderID')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('goodID')->constrained('goods', 'goodID')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('amount');
            $table->decimal('orderPrice', 10, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goodsInOrder');
    }
};
