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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        // Dòng dưới đây là Khóa ngoại (quan trọng nhất):
        $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();

        // Các cột thông tin sản phẩm:
        $table->string('sku', 30)->unique();
        $table->string('name');
        $table->unsignedInteger('price');
        $table->unsignedInteger('qty')->default(0);
        $table->text('description')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
