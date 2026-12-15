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
        Schema::create('follows', function (Blueprint $table) {
            $table->foreignId('follower_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('following_id')->constrained('users')->cascadeOnDelete();

            $table->primary(['follower_id', 'following_id']);
            $table->index('following_id');
        });

        $this->addCheck('follows', 'follows_no_self_follow', 'follower_id <> following_id');
    }

    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
