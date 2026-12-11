<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('monitoring_stations', function (Blueprint $table) {
            $table->decimal('alert_threshold_m', 8, 3)->nullable();
            $table->decimal('alarm_threshold_m', 8, 3)->nullable();
            $table->decimal('critical_threshold_m', 8, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('monitoring_stations', function (Blueprint $table) {
            $table->dropColumn([
                'alert_threshold_m',
                'alarm_threshold_m',
                'critical_threshold_m',
            ]);
        });
    }
};