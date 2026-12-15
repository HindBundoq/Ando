<?php

use Database\Migrations\Concerns\AddsCheckConstraints;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    use AddsCheckConstraints;

    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('slug', 150)->unique();
            $table->text('description');
            $table->decimal('price', 10, 3);
            $table->unsignedInteger('stock')->default(0);
            $table->string('image_path');
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active')->index();
            $table->timestamps();
        });

        $this->addCheck('products', 'products_price_positive', 'price > 0');
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
