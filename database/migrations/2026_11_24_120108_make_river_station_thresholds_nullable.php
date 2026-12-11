<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('river_stations', function (Blueprint $table) {
            $table->decimal('alert_level', 5, 2)->nullable()->change();
            $table->decimal('alarm_level', 5, 2)->nullable()->change();
            $table->decimal('critical_level', 5, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('river_stations', function (Blueprint $table) {
            $table->decimal('alert_level', 5, 2)->nullable(false)->change();
            $table->decimal('alarm_level', 5, 2)->nullable(false)->change();
            $table->decimal('critical_level', 5, 2)->nullable(false)->change();
        });
    }
};
