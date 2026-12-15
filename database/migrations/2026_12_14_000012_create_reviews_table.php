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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->enum('moderation_status', ['pending', 'approved', 'flagged', 'rejected'])->default('pending');
            $table->string('ai_flag_reason')->nullable();
            $table->timestamps();

            $table->unique(['order_id', 'user_id']);
            $table->index(['product_id', 'moderation_status']);
        });

        $this->addCheck('reviews', 'reviews_rating_range', 'rating BETWEEN 1 AND 5');
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
