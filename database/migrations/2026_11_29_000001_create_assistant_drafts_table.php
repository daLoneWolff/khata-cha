<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assistant_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('purchase');
            $table->string('status')->default('extracting');
            $table->string('source_filename')->nullable();
            $table->json('source_paths')->nullable();
            $table->json('extracted')->nullable();
            $table->decimal('confidence', 5, 4)->nullable();
            $table->text('error_message')->nullable();
            $table->string('linked_type')->nullable();
            $table->unsignedBigInteger('linked_id')->nullable();
            $table->timestamps();

            $table->index(['shop_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assistant_drafts');
    }
};
