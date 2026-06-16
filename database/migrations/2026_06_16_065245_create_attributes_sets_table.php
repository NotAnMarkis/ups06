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
        Schema::create('attributesSets', function (Blueprint $table) {
            $table->foreignId('attributeID')->constrained('allAttributes', 'attributeId')->onDelete('cascade')->onUpdate('cascade');;
            $table->foreignId('categoryID')->constrained('categories', 'categoryID')->onDelete('cascade')->onUpdate('cascade');;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attributesSets');
    }
};
