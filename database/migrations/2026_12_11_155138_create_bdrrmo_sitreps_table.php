<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bdrrmo_sitreps', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();

            $table->string('barangay')->index();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedInteger('report_count')->default(0);
            $table->unsignedInteger('families')->default(0);
            $table->string('worst_level')->nullable();

            $table->boolean('evacuation_needed')->default(false);
            $table->string('evacuation_status')->nullable();

            $table->unsignedInteger('vulnerable_residents')->default(0);

            $table->text('narrative');

            $table->string('status')->default('submitted');
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bdrrmo_sitreps');
    }
};
