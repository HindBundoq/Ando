<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('user_occasions', fn (Blueprint $table) => $table->unsignedTinyInteger('reminder_days')->default(3));
    }

    public function down(): void
    {
        Schema::table('user_occasions', fn (Blueprint $table) => $table->dropColumn('reminder_days'));
    }
};
