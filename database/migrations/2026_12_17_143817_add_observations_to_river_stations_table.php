<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('river_stations', function (Blueprint $table) {
            $table->text('observations')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('river_stations', function (Blueprint $table) {
            $table->dropColumn('observations');
        });
    }
};
