<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('field_reports', function (Blueprint $table) {
            $table->id();

            // Supports offline submissions and retry protection.
            $table->uuid('client_uuid')->unique();

            $table->foreignId('report_type_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('reporter_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Field location
            $table->string('barangay');
            $table->string('location_name')->nullable();
            $table->text('location_description')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Main flood observation data
            $table->decimal('water_depth_m', 8, 3)->nullable();

            $table->unsignedTinyInteger('alert_level')->nullable();

            $table->unsignedInteger('affected_families')
                ->default(0);

            $table->unsignedInteger('affected_individuals')
                ->default(0);

            $table->string('water_condition')->nullable();

            $table->text('remarks')->nullable();

            // Report lifecycle
            $table->string('status')->default('pending');
            // pending, verified, rejected

            $table->timestamp('observed_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->boolean('is_offline_submission')
                ->default(false);

            $table->timestamps();

            $table->index(['barangay', 'status']);
            $table->index(['report_type_id', 'status']);
            $table->index(['observed_at']);
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_reports');
    }
};