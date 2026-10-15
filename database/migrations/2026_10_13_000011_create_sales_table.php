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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('reference', 50);
            $table->date('sale_date');
            $table->decimal('subtotal', 14, 2);
            $table->decimal('total', 14, 2);
            $table->decimal('paid_amount', 14, 2);
            $table->decimal('outstanding_amount', 14, 2);
            $table->string('status', 30);
            $table->date('due_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['shop_id', 'reference']);
            $table->index(['shop_id', 'sale_date']);
            $table->index(['shop_id', 'customer_id']);
            $table->index(['shop_id', 'status']);
            $table->index(['shop_id', 'due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
