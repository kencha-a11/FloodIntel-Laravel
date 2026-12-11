<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('water_level_observations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('monitoring_station_id')
                ->constrained('monitoring_stations')
                ->cascadeOnDelete();

            $table->dateTime('observed_at');

            // Actual measured water level in meters.
            $table->decimal('water_level_m', 10, 3);

            // Examples: manual, PAGASA, DPWH.
            $table->string('source')->default('manual');

            // Identifies a source record when available.
            $table->string('source_record_id')->nullable();

            // Examples: unreviewed, accepted, rejected.
            $table->string('quality_status')->default('unreviewed');

            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();

            // Prevent duplicate readings from the same source
            // for the same station and observation timestamp.
            $table->unique(
                ['monitoring_station_id', 'observed_at', 'source'],
                'water_level_station_time_source_unique'
            );

            $table->index('observed_at');
            $table->index(['source', 'quality_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('water_level_observations');
    }
};
