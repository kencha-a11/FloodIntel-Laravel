<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement(
            'ALTER TABLE assistances ALTER COLUMN remarks TYPE TEXT'
        );
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $hasLongRemarks = DB::table('assistances')
            ->whereRaw('CHAR_LENGTH(remarks) > 255')
            ->exists();

        if ($hasLongRemarks) {
            throw new \RuntimeException(
                'Cannot revert remarks to VARCHAR(255): existing assistance records exceed 255 characters.'
            );
        }

        DB::statement(
            'ALTER TABLE assistances ALTER COLUMN remarks TYPE VARCHAR(255)'
        );
    }
};

