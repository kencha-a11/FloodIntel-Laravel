<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sitreps', function (Blueprint $table) {
            $table->string('flood_source')->nullable();
            $table->string('station_source')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sitreps', function (Blueprint $table) {
            $table->dropColumn([
                'flood_source',
                'station_source',
            ]);
        });
    }
};
