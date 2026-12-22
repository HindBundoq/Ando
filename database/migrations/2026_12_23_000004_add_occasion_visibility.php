<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('user_occasions', function (Blueprint $table) {
            $table->string('visibility', 12)->default('public');
        });
    }

    public function down(): void
    {
        Schema::table('user_occasions', fn (Blueprint $table) => $table->dropColumn('visibility'));
    }
};
