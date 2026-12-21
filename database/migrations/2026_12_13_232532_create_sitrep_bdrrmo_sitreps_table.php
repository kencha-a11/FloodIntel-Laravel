<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sitrep_bdrrmo_sitreps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sitrep_id')
                ->constrained('sitreps')
                ->cascadeOnDelete();

            $table->foreignId('bdrrmo_sitrep_id')
                ->constrained('bdrrmo_sitreps')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['sitrep_id', 'bdrrmo_sitrep_id'],
                'sitrep_bdrrmo_sitreps_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sitrep_bdrrmo_sitreps');
    }
};
