<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Link each generated flood row to its source field report.
        Schema::table('flood_reports', function (Blueprint $table) {
            $table->foreignId('field_report_id')
                ->nullable()
                ->after('sitrep_id')
                ->constrained('field_reports')
                ->restrictOnDelete();

            $table->unique(
                ['sitrep_id', 'field_report_id'],
                'flood_reports_sitrep_field_report_unique'
            );
        });

        // Link each generated water-level row to its source field report.
        Schema::table('river_stations', function (Blueprint $table) {
            $table->foreignId('field_report_id')
                ->nullable()
                ->after('sitrep_id')
                ->constrained('field_reports')
                ->restrictOnDelete();

            $table->unique(
                ['sitrep_id', 'field_report_id'],
                'river_stations_sitrep_field_report_unique'
            );
        });

        // Link each affected-population row to its source field report.
        Schema::table('affected_populations', function (Blueprint $table) {
            $table->foreignId('field_report_id')
                ->nullable()
                ->after('sitrep_id')
                ->constrained('field_reports')
                ->restrictOnDelete();

            $table->unique(
                ['sitrep_id', 'field_report_id'],
                'affected_populations_sitrep_field_report_unique'
            );

            // Additional values from the Affected Population report type.
            $table->unsignedInteger('children_count')->nullable();
            $table->unsignedInteger('senior_citizens_count')->nullable();
            $table->unsignedInteger('pwd_count')->nullable();
            $table->unsignedInteger('bedridden_count')->nullable();
            $table->text('remarks')->nullable();
        });

        // Link each generated incident row to its source field report.
        Schema::table('incidents', function (Blueprint $table) {
            $table->foreignId('field_report_id')
                ->nullable()
                ->after('sitrep_id')
                ->constrained('field_reports')
                ->restrictOnDelete();

            $table->unique(
                ['sitrep_id', 'field_report_id'],
                'incidents_sitrep_field_report_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropUnique(
                'incidents_sitrep_field_report_unique'
            );

            $table->dropConstrainedForeignId('field_report_id');
        });

        Schema::table('affected_populations', function (Blueprint $table) {
            $table->dropUnique(
                'affected_populations_sitrep_field_report_unique'
            );

            $table->dropConstrainedForeignId('field_report_id');

            $table->dropColumn([
                'children_count',
                'senior_citizens_count',
                'pwd_count',
                'bedridden_count',
                'remarks',
            ]);
        });

        Schema::table('river_stations', function (Blueprint $table) {
            $table->dropUnique(
                'river_stations_sitrep_field_report_unique'
            );

            $table->dropConstrainedForeignId('field_report_id');
        });

        Schema::table('flood_reports', function (Blueprint $table) {
            $table->dropUnique(
                'flood_reports_sitrep_field_report_unique'
            );

            $table->dropConstrainedForeignId('field_report_id');
        });
    }
};
