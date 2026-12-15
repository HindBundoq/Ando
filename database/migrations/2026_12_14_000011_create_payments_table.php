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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->enum('type', ['gift', 'contribution', 'subscription']);
            $table->foreignId('order_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('group_gift_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('store_id')->nullable()->constrained()->restrictOnDelete();
            $table->decimal('amount', 10, 3);
            $table->enum('status', ['pending', 'paid', 'expired', 'refunded'])->default('pending');
            $table->string('stripe_session_id')->unique();
            $table->string('stripe_payment_intent_id')->nullable()->unique();
            $table->dateTime('expires_at');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();

            $table->index(['group_gift_id', 'status']);
            $table->index(['status', 'expires_at']);
        });

        $this->addCheck('payments', 'payments_amount_positive', 'amount > 0');
        $this->addCheck('payments', 'payments_matching_target', "
            (type = 'gift' AND order_id IS NOT NULL AND group_gift_id IS NULL AND store_id IS NULL)
            OR (type = 'contribution' AND group_gift_id IS NOT NULL AND order_id IS NULL AND store_id IS NULL)
            OR (type = 'subscription' AND store_id IS NOT NULL AND order_id IS NULL AND group_gift_id IS NULL)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
