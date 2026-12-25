<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ai_messages', function (Blueprint $table) {
            $table->uuid('thread_key')->nullable();
            $table->index(['user_id', 'thread_key', 'id']);
        });
    }

    public function down(): void
    {
        Schema::table('ai_messages', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'thread_key', 'id']);
            $table->dropColumn('thread_key');
        });
    }
};
