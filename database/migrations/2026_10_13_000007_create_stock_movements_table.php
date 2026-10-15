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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->restrictOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('movement_type', 30);
            $table->decimal('quantity', 16, 4);
            $table->string('unit_name_snapshot', 100);
            $table->decimal('base_quantity', 16, 4);
            $table->date('movement_date');
            $table->string('reference_type', 50)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_label', 100)->nullable();
            $table->text('remark')->nullable();
            $table->timestamps();

            $table->index(['shop_id', 'product_id']);
            $table->index(['shop_id', 'movement_date']);
            $table->index(['product_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
