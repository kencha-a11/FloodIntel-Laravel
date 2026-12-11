<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('field_report_photos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('field_report_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('disk')->default('public');
            $table->string('file_path');
            $table->string('original_filename')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamp('captured_at')->nullable();

            $table->boolean('is_primary')->default(false);

            $table->timestamps();

            $table->index(['field_report_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_report_photos');
    }
};