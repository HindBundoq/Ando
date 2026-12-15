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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->foreignId('group_gift_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->foreignId('recipient_id')->index()->constrained('users')->restrictOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->foreignId('wishlist_item_id')->nullable()->constrained()->restrictOnDelete();
            $table->decimal('product_price', 10, 3);
            $table->decimal('delivery_fee', 10, 3);
            $table->string('gift_message', 500)->nullable();
            $table->string('delivery_phone', 20);
            $table->string('delivery_governorate', 30);
            $table->string('delivery_address');
            $table->enum('status', [
                'pending_payment', 'paid', 'preparing', 'ready',
                'out_for_delivery', 'delivered', 'cancelled', 'refunded',
            ])->default('pending_payment')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

        // Exactly one of: individual sender, or group gift.
        $this->addCheck('orders', 'orders_one_source', '(sender_id IS NULL) <> (group_gift_id IS NULL)');
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
