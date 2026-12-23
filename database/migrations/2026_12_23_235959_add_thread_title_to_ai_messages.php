<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ai_messages', fn (Blueprint $table) => $table->string('thread_title', 80)->nullable());
    }

    public function down(): void
    {
        Schema::table('ai_messages', fn (Blueprint $table) => $table->dropColumn('thread_title'));
    }
};
