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
        Schema::create('allAttributes', function (Blueprint $table) {
            $table->id('attributeID');
            // Идентификатор для поиска/обозначения значения атрибута (не первичный ключ)
            $table->string('identifier', 50)->unique();
            // Отображаемое название атрибута
            $table->string('name', 50);
            // Тип атрибута: string, number, float, boolean или list:знач1,знач2,...
            $table->string('type', 255);
            $table->timestamp('createdAt')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updatedAt')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('allAttributes');
    }
};
