<?php

namespace Database\Migrations\Concerns;

use Illuminate\Support\Facades\DB;

trait AddsCheckConstraints
{
    // Schema builder has no CHECK method; SQLite cannot add one after CREATE TABLE.
    protected function addCheck(string $table, string $name, string $expression): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` CHECK ({$expression})");
        }
    }
}
