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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->restrictOnDelete();
            $table->foreignId('expense_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('payment_method_id')->constrained()->restrictOnDelete();
            $table->string('expense_category_name_snapshot');
            $table->string('payment_method_name_snapshot', 100);
            $table->decimal('amount', 14, 2);
            $table->date('expense_date');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['shop_id', 'expense_date']);
            $table->index(['shop_id', 'expense_category_id']);
            $table->index(['shop_id', 'payment_method_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
