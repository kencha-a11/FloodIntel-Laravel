<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('field_reports', function (Blueprint $table) {
            $table->string('reporter_barangay')
                ->nullable()
                ->after('reporter_id');

            $table->index('reporter_barangay');
        });
    }

    public function down(): void
    {
        Schema::table('field_reports', function (Blueprint $table) {
            $table->dropIndex(['reporter_barangay']);
            $table->dropColumn('reporter_barangay');
        });
    }
};
