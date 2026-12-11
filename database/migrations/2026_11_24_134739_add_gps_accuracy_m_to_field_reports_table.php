<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('field_reports', function (Blueprint $table) {
            $table->decimal('gps_accuracy_m', 10, 2)
                ->nullable()
                ->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('field_reports', function (Blueprint $table) {
            $table->dropColumn('gps_accuracy_m');
        });
    }
};
