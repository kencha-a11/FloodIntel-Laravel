<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bdrrmo_sitrep_field_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bdrrmo_sitrep_id')
                ->constrained('bdrrmo_sitreps')
                ->cascadeOnDelete();

            $table->foreignId('field_report_id')
                ->constrained()
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique([
                'bdrrmo_sitrep_id',
                'field_report_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bdrrmo_sitrep_field_reports');
    }
};
