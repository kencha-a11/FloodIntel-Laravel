<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('field_report_updates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('field_report_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('update_type');
            // status_change, situation_update, measurement_update

            $table->string('previous_status')->nullable();
            $table->string('new_status')->nullable();

            $table->text('remarks')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['field_report_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_report_updates');
    }
};