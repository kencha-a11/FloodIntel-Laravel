<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('field_report_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('field_report_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('reviewer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('decision');
            // verified, rejected

            $table->text('remarks')->nullable();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index(['field_report_id', 'decision']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_report_reviews');
    }
};