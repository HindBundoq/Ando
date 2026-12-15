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
        Schema::create('group_gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wishlist_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('creator_id')->constrained('users')->restrictOnDelete();
            $table->decimal('product_price', 10, 3);
            $table->decimal('delivery_fee', 10, 3);
            $table->enum('status', ['funding', 'completed', 'cancelled'])->default('funding');
            $table->enum('cancel_reason', ['expired', 'out_of_stock', 'creator', 'admin'])->nullable();
            $table->dateTime('deadline_at');
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'deadline_at']);
        });

        $this->addCheck('group_gifts', 'group_gifts_amounts', 'product_price > 0 AND delivery_fee >= 0');
    }

    public function down(): void
    {
        Schema::dropIfExists('group_gifts');
    }
};
