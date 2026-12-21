<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('river_stations', function (Blueprint $table) {
            $table->string('alert_level')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Do not convert alert labels back to numeric automatically.
        // Values such as "Level 3 Red Alert" cannot safely be cast to numeric.
    }
};