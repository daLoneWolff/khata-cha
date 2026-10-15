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
        Schema::create('sale_refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->restrictOnDelete();
            $table->foreignId('sale_return_id')->unique()->constrained()->restrictOnDelete();
            $table->string('reference', 50);
            $table->foreignId('payment_method_id')->constrained()->restrictOnDelete();
            $table->string('payment_method_name_snapshot', 100);
            $table->decimal('amount', 14, 2);
            $table->date('refund_date');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['shop_id', 'reference']);
        });

        Schema::create('purchase_refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->restrictOnDelete();
            $table->foreignId('purchase_return_id')->unique()->constrained()->restrictOnDelete();
            $table->string('reference', 50);
            $table->foreignId('payment_method_id')->constrained()->restrictOnDelete();
            $table->string('payment_method_name_snapshot', 100);
            $table->decimal('amount', 14, 2);
            $table->date('refund_date');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['shop_id', 'reference']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_refunds');
        Schema::dropIfExists('sale_refunds');
    }
};
