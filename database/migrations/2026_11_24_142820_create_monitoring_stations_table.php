<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('monitoring_stations', function (Blueprint $table) {
            $table->id();

            $table->string('station_code')->nullable()->unique();
            $table->string('name');
            $table->string('river_name')->nullable();

            $table->string('barangay')->nullable();
            $table->string('municipality')->nullable();
            $table->string('province')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Reference information for interpreting gauge readings.
            $table->decimal('gauge_zero_elevation_m', 10, 3)->nullable();
            $table->string('vertical_datum')->nullable();

            $table->boolean('is_active')->default(true);

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['municipality', 'province']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_stations');
    }
};
