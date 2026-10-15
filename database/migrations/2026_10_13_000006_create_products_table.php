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
            $table->foreignId('shop_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('item_code', 100);
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_path', 500)->nullable();
            $table->foreignId('primary_unit_id')->constrained('units')->restrictOnDelete();
            $table->foreignId('secondary_unit_id')->nullable()->constrained('units')->restrictOnDelete();
            $table->decimal('conversion_rate', 16, 4)->nullable();
            $table->decimal('current_stock', 16, 4)->default(0);
            $table->decimal('default_selling_price', 14, 2);
            $table->decimal('default_purchase_price', 14, 2);
            $table->decimal('low_stock_threshold', 16, 4)->default(0);
            $table->timestamps();

            $table->unique(['shop_id', 'item_code']);
            $table->index(['shop_id', 'name']);
            $table->index(['shop_id', 'category_id']);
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
