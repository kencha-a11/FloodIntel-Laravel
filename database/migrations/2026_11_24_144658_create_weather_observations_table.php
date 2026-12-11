<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('weather_observations', function (Blueprint $table) {
            $table->id();

            $table->dateTime('observed_at');

            $table->decimal('rainfall_mm', 8, 2)->nullable();
            $table->decimal('relative_humidity_percent', 5, 2)->nullable();
            $table->decimal('temperature_celsius', 6, 2)->nullable();

            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            $table->string('source', 50)->default('open-meteo');

            $table->timestamps();

            $table->unique(
                ['source', 'latitude', 'longitude', 'observed_at'],
                'weather_observations_source_location_time_unique'
            );

            $table->index('observed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weather_observations');
    }
};
