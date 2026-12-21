<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('incidents', 'field_report_id')) {
            Schema::table('incidents', function (Blueprint $table) {
                $table->foreignId('field_report_id')
                    ->nullable()
                    ->after('sitrep_id')
                    ->constrained('field_reports')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('incidents', 'field_report_id')) {
            Schema::table('incidents', function (Blueprint $table) {
                $table->dropConstrainedForeignId('field_report_id');
            });
        }
    }
};
