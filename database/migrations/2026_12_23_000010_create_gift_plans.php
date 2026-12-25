<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gift_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_occasion_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient', 100);
            $table->date('gift_date');
            $table->decimal('budget', 10, 3);
            $table->decimal('cost', 10, 3)->default(0);
            $table->string('status', 20)->default('planned');
            $table->timestamps();
            $table->index(['user_id', 'gift_date']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('gift_plans');
    }
};
