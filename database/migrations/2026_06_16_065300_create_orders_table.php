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
            $table->id('orderID');
            $table->foreignId('userID')->nullable()->constrained('user', 'userID')->onDelete('set null')->onUpdate('cascade');;
            $table->enum('status', ['Canceled', 'WaitPay', 'Prepair', 'ReadyForTake', 'ReadyForDelivery', 'InDelivery', 'Completed'])->default('WaitPay');
            $table->enum('takeVariant', ['selfcarry', 'delivery']);
            $table->timestamp('createdAt')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updatedAt')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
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
