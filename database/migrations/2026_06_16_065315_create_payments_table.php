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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orderID')->nullable()->constrained('orders', 'orderID')->onDelete('set null')->onUpdate('cascade');;
            $table->string('yookassaPaymentID', 255);
            $table->enum('status', ['pending', 'processing', 'completed'])->default('pending');
            $table->decimal('amount', 20, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
