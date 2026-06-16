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
        Schema::create('bin', function (Blueprint $table) {
            $table->foreignId('goodID')->constrained('goods', 'goodID')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('userID')->constrained('user', 'userID')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bin');
    }
};
