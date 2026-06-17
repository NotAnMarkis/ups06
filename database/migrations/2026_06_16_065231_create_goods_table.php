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
        Schema::create('goods', function (Blueprint $table) {
            $table->id('goodID');
            $table->string('name', 100);
            $table->foreignId('manufactureID')->nullable()->constrained('manufactures', 'manufactureID')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('categoryID')->nullable()->constrained('categories', 'categoryID')->onDelete('set null')->onUpdate('cascade');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->enum('onSale', ['true', 'false'])->default('false');
            $table->string('mainImage', 100);
            $table->string('secImage', 100)->nullable();
            $table->string('thirdImage', 100)->nullable();
            $table->timestamp('createdAt')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updatedAt')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goods');
    }
};
