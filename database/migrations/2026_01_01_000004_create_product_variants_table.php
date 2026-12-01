<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('size', 20)->index();
            $table->string('color_name', 50)->index();
            $table->string('color_hex', 20)->default('#302621');
            $table->string('sku', 80)->unique();
            $table->unsignedInteger('stock')->default(0);
            $table->decimal('price_adjustment', 10, 2)->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['product_id', 'size', 'color_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
