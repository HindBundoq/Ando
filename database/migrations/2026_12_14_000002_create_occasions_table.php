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
        Schema::create('occasions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->string('slug', 80)->unique();
            $table->string('image_path')->nullable();
            $table->boolean('is_personal');
            $table->boolean('is_recurring')->default(true);
            $table->date('date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // A public occasion must have a calendar date.
        $this->addCheck('occasions', 'occasions_public_has_date', 'is_personal = 1 OR date IS NOT NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('occasions');
    }
};
