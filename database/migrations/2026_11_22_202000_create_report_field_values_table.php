<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('report_field_values', function (Blueprint $table) {
            $table->id();

            $table->foreignId('field_report_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('report_field_id')
                ->constrained()
                ->restrictOnDelete();

            $table->json('value')->nullable();

            $table->timestamps();

            $table->unique(
                ['field_report_id', 'report_field_id'],
                'report_field_values_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_field_values');
    }
};