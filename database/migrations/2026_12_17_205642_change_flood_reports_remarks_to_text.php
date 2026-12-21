<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement(
            'ALTER TABLE flood_reports ALTER COLUMN remarks TYPE TEXT'
        );
    }

    public function down(): void
    {
        // Keep the TEXT column to avoid truncating existing SitRep data.
    }
};