<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sitrep_field_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sitrep_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('field_report_id')
                ->constrained()
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(['sitrep_id', 'field_report_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sitrep_field_reports');
    }
};
